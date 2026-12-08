"""Reconcile the deployable Git delta over explicit FTPS."""

import argparse
from concurrent.futures import ThreadPoolExecutor
from ftplib import FTP, FTP_TLS, error_perm
from hashlib import sha256
import io
import json
import os
from pathlib import Path, PurePosixPath
import re
import ssl
import subprocess
import tarfile
import tempfile
from urllib.request import Request, urlopen


ROOT_FILES = {
    ".htaccess", "artisan", "composer.json", "composer.lock", "favicon.ico",
    "index.php", "robots.txt", "sitemap-articles.xml", "sitemap.xml",
}
ROOT_DIRS = {
    "api", "assets", "bootstrap", "config", "data", "database", "images",
    "includes", "migrations", "public", "scripts", "src", "templates",
}
MANIFESTS = {"composer.json", "composer.lock"}
STATE_PATH = "bootstrap/cache/.cpanel-deploy.json"
HOME_FILES = {
    "api/routes.php", "assets/css/public-dock.css", "assets/css/public-header.css",
    "config/alvino.php", "data/alwin-knowledge.json", "includes/web.php",
    "src/Controllers/Api/AlvinoController.php", "src/Controllers/Web/HomeController.php",
    "src/Controllers/Web/SearchController.php", "src/Middleware/SetPublicLanguage.php",
    "src/Support/PublicLanguage.php", "templates/pages/home-avatar.blade.php",
    "templates/pages/home.blade.php", "templates/pages/search.blade.php",
    "templates/partials/public-dock.blade.php", "templates/partials/public-header.blade.php",
}


def git(*args):
    return subprocess.check_output(["git", *args])


def commit_sha(value):
    if not isinstance(value, str) or not re.fullmatch(r"[0-9a-f]{40}", value):
        raise ValueError("Invalid deployment commit SHA")
    return value


def download_commit(sha):
    check = subprocess.run(["git", "cat-file", "-e", sha + "^{commit}"], stderr=subprocess.DEVNULL)
    if check.returncode:
        subprocess.run(["git", "fetch", "--no-tags", "origin", sha], check=True)


def changed_paths(base, target):
    output = git("diff", "--name-only", "--no-renames", "-z", base, target, "--")
    return {os.fsdecode(path) for path in output.split(b"\0") if path}


def managed(path):
    root = path.split("/", 1)[0]
    return path in ROOT_FILES or (
        "/" in path and root in ROOT_DIRS and not path.startswith("bootstrap/cache/")
    )


def in_scope(path, scope):
    if scope == "all":
        return True
    if path in HOME_FILES or path.startswith("assets/homepage/"):
        return True
    return scope == "navigation" and path.startswith((
        "assets/css/", "assets/js/", "templates/articles/", "templates/components/layouts/",
        "templates/layouts/", "templates/pages/", "templates/partials/",
        "templates/products/", "templates/projects/",
    ))


def export_revision(revision, paths, destination):
    if not paths:
        return
    with tempfile.TemporaryFile() as archive:
        subprocess.run(["git", "--literal-pathspecs", "archive", revision, "--", *sorted(paths)],
                       stdout=archive, check=True)
        archive.seek(0)
        with tarfile.open(fileobj=archive) as tree:
            if any(not (item.isfile() or item.isdir()) for item in tree.getmembers()):
                raise ValueError("Deployment archive contains a symlink or special file")
            tree.extractall(destination, filter="data")


def existing_paths(revision, paths):
    if not paths:
        return set()
    tree = git("--literal-pathspecs", "ls-tree", "-r", "-z", revision, "--", *sorted(paths))
    return {os.fsdecode(entry.split(b"\t", 1)[1]) for entry in tree.split(b"\0") if entry} & paths


def vendor_tree(revision, directory, installed=None):
    directory.mkdir()
    export_revision(revision, existing_paths(revision, MANIFESTS) | {"database", "includes", "src"}, directory)
    flags = []
    if installed is not None:
        # Recreate the packages actually on the host when it predates the Git checkpoint.
        lock_path = directory / "composer.lock"
        lock = json.loads(lock_path.read_text())
        lock["packages"] = installed
        lock["packages-dev"] = []
        lock_path.write_text(json.dumps(lock))
        manifest_path = directory / "composer.json"
        manifest = json.loads(manifest_path.read_text())
        manifest["require"] = {}
        manifest.pop("require-dev", None)
        manifest_path.write_text(json.dumps(manifest))
        flags.append("--ignore-platform-reqs")
    subprocess.run(["composer", "install", "--no-dev", "--prefer-dist", "--no-progress",
                    "--no-scripts", "--optimize-autoloader", *flags], cwd=directory, check=True)
    return {file.relative_to(directory).as_posix(): file
            for file in (directory / "vendor").rglob("*") if file.is_file() and not file.is_symlink()}


def package_versions(packages):
    return {
        item["name"]: (item["version"], (item.get("source") or {}).get("reference"),
                       (item.get("dist") or {}).get("reference"))
        for item in packages
    }


def file_hashes(files):
    return {path: sha256(file.read_bytes()).digest() for path, file in files.items()}


def vendor_delta(base, target, pending, work, installed=None):
    # Build snapshots only when one of the Composer manifests actually changed.
    snapshots = {}

    def snapshot(revision):
        key = tuple(git("rev-parse", revision + ":" + name) for name in sorted(MANIFESTS))
        if key not in snapshots:
            files = vendor_tree(revision, work / ("composer-" + str(len(snapshots))))
            snapshots[key] = files, file_hashes(files)
        return snapshots[key]

    _, before = snapshot(base)
    files, desired = snapshot(target)
    affected = set()
    for after in [desired, *(snapshot(revision)[1] for revision in pending)]:
        affected.update(path for path in before.keys() | after.keys() if before.get(path) != after.get(path))

    if installed is not None:
        base_packages = json.loads(git("show", base + ":composer.lock"))["packages"]
        desired_packages = json.loads(git("show", target + ":composer.lock"))["packages"]
        actual = package_versions(installed)
        wanted = package_versions(desired_packages)
        if actual != package_versions(base_packages) and actual != wanted:
            mismatches = {name for name in actual.keys() | wanted.keys() if actual.get(name) != wanted.get(name)}
            print(f"Reconciling {len(mismatches)} dependency versions from the host", flush=True)
            if mismatches:
                host_files = vendor_tree(base, work / "composer-host", installed)
                host_hashes = file_hashes(host_files)
                metadata = "vendor/composer/"
                for name in mismatches:
                    prefix = f"vendor/{name}/"
                    affected.update(path for path in host_hashes.keys() | desired.keys()
                                    if path.startswith(prefix) and host_hashes.get(path) != desired.get(path))
                affected.update(path for path in desired.keys() if path.startswith(metadata))

    if "vendor/composer/autoload_static.php" in affected:
        # A restored or manually installed vendor tree can use a different generated suffix.
        affected.add("vendor/autoload.php")
        affected.update(path for path in desired if path.startswith("vendor/composer/") and (
            PurePosixPath(path).name.startswith("autoload_") or PurePosixPath(path).name in {
                "ClassLoader.php", "InstalledVersions.php", "installed.php", "installed.json", "platform_check.php",
            }
        ))
    return {path: files[path] for path in affected & desired.keys()}, affected - desired.keys()


class CPanelFTPS(FTP_TLS):
    # Reuse the verified control session for servers that enforce TLS session reuse.
    def ntransfercmd(self, command, rest=None):
        channel, size = FTP.ntransfercmd(self, command, rest)
        try:
            return self.context.wrap_socket(channel, server_hostname=self.host, session=self.sock.session), size
        except Exception:
            channel.close()
            raise


class Host:
    def __init__(self):
        self.ftp = CPanelFTPS(context=ssl.create_default_context(), timeout=30)
        self.directories = {PurePosixPath(".")}

    def __enter__(self):
        server, username, password = (os.environ[name] for name in ("FTP_HOST", "FTP_USER", "FTP_PASSWORD"))
        if not server or not username or not password:
            raise ValueError("Set CPANEL_FTP_HOST, CPANEL_FTP_USERNAME, and CPANEL_FTP_PASSWORD in Actions secrets")
        try:
            self.ftp.connect(server, int(os.environ.get("FTP_PORT", 21)))
            self.ftp.login(username, password)
            self.ftp.prot_p()
            self.root = self.ftp.pwd()
            self.ftp.voidcmd("TYPE I")
            if self.ftp.size("index.php") is None:
                raise RuntimeError("index.php was not found in the FTPS account root")
            return self
        except Exception:
            self.ftp.close()
            raise

    def __exit__(self, *_):
        self.ftp.close()

    def kind(self, path):
        """Look up one entry, only when FTPS reports an ambiguous failure."""
        try:
            details = self.ftp.sendcmd(f"MLST {path}")
        except error_perm:
            pass
        else:
            match = re.search(r"(?:^\s*|;)type=([^;]+);", details, re.IGNORECASE | re.MULTILINE)
            if match:
                return match.group(1).lower()

        parent = PurePosixPath(path).parent
        try:
            return next((facts["type"] for name, facts in self.ftp.mlsd(str(parent), facts=["type"])
                         if name == PurePosixPath(path).name), None)
        except error_perm:
            if parent != PurePosixPath(".") and self.kind(str(parent)) != "dir":
                return None
            raise

    def ensure_dir(self, directory):
        if directory in self.directories:
            return
        try:
            self.ftp.cwd(str(directory))
        except error_perm:
            self.ensure_dir(directory.parent)
            self.ftp.mkd(str(directory))
        else:
            self.ftp.cwd(self.root)
        self.directories.add(directory)

    def read_optional(self, path):
        contents = io.BytesIO()
        try:
            self.ftp.retrbinary(f"RETR {path}", contents.write)
        except error_perm:
            if self.kind(path) is None:
                return None
            raise
        return contents.getvalue()

    def installed_packages(self):
        data = self.read_optional("vendor/composer/installed.json")
        if data is None:
            return None
        manifest = json.loads(data)
        if isinstance(manifest, list):
            return manifest
        dev = set(manifest.get("dev-package-names", []))
        return [package for package in manifest["packages"] if package["name"] not in dev]

    def report_boot_error(self):
        path = "storage/logs/laravel.log"
        try:
            self.ftp.voidcmd("TYPE I")
            size = self.ftp.size(path)
            contents = io.BytesIO()
            self.ftp.retrbinary(f"RETR {path}", contents.write, rest=max(0, size - 150_000))
        except (OSError, TypeError, error_perm):
            return
        lines = contents.getvalue().decode(errors="replace").splitlines()
        errors = [line for line in lines if ".ERROR:" in line][-10:]
        symbols = []
        for line in errors:
            issue = re.search(
                r"""(?:Class|Interface|Trait|Target class) ["'\[]?([\w\\]+)["'\]]? (?:not found|does not exist)"""
                r"|Call to undefined method ([\w\\]+::\w+)|\[object\] \(([\w\\]+)\(",
                line,
            )
            if issue:
                symbols.append(next(group for group in issue.groups() if group))
        if symbols:
            print("Recent application error types or symbols:", ", ".join(dict.fromkeys(symbols)), flush=True)

    def load_state(self):
        data = self.read_optional(STATE_PATH)
        if data is None:
            return None
        state = json.loads(data)
        return {
            "deployed": commit_sha(state["deployed"]),
            "pending": [commit_sha(sha) for sha in state["pending"]],
        }

    def store(self, path, contents):
        self.ensure_dir(PurePosixPath(path).parent)
        self.ensure_dir(PurePosixPath(STATE_PATH).parent)
        temp = f"bootstrap/cache/.cpanel-{sha256(os.fsencode(path)).hexdigest()[:24]}.tmp"
        self.ftp.storbinary(f"STOR {temp}", contents, blocksize=256 * 1024)
        self.ftp.rename(temp, path)

    def save_state(self, deployed, pending):
        payload = json.dumps({"deployed": deployed, "pending": sorted(pending)}).encode()
        self.store(STATE_PATH, io.BytesIO(payload))

    def remove_file(self, path):
        try:
            self.ftp.delete(path)
        except error_perm as error:
            # A live PHP worker may recreate a generated cache between DELE and MLST.
            if str(error).startswith("550 ") and "no such file or directory" in str(error).casefold():
                return
            if self.kind(path) not in (None, "dir"):
                raise

    def remove_dir(self, path):
        try:
            self.ftp.rmd(path)
        except error_perm:
            if self.kind(path) == "dir":
                raise
        self.directories.discard(PurePosixPath(path))


def upload_order(path):
    if path.startswith(("assets/", "images/", "public/")):
        return 0
    if path == "vendor/autoload.php" or path.startswith("vendor/composer/"):
        return 2
    if path.startswith("templates/partials/"):
        return 3
    if path.startswith("templates/"):
        return 4
    if path in {"includes/bootstrap.php", "includes/web.php", "api/routes.php", "index.php", ".htaccess"}:
        return 5
    return 1


def upload_batch(files):
    with Host() as host:
        for path, file in files:
            with file.open("rb") as contents:
                host.store(path, contents)


def publish(host, uploads, deletions):
    # Handle file/directory swaps without removing a directory containing untracked host data.
    paths = set(uploads)
    conflicts = {path for path in deletions if any(str(parent) in paths for parent in PurePosixPath(path).parents)}
    blocked = {str(parent) for path in uploads for parent in PurePosixPath(path).parents} & deletions
    for path in sorted(conflicts | blocked, key=lambda path: -path.count("/")):
        host.remove_file(path)
    folders = set()
    for path in conflicts:
        for parent in PurePosixPath(path).parents:
            folders.add(str(parent))
            if str(parent) in paths:
                break
    for folder in sorted(folders, key=lambda path: -path.count("/")):
        host.remove_dir(folder)

    for phase in sorted({upload_order(path) for path in uploads}):
        batch = [(path, uploads[path]) for path in sorted(uploads) if upload_order(path) == phase]
        if len(batch) < 9:
            for path, file in batch:
                with file.open("rb") as contents:
                    host.store(path, contents)
            continue

        # Create parents before starting the workers so they cannot race on MKD.
        for path, _ in batch:
            host.ensure_dir(PurePosixPath(path).parent)
        with ThreadPoolExecutor(max_workers=3) as pool:
            list(pool.map(upload_batch, [batch[index::3] for index in range(3)]))

    for path in sorted(deletions - conflicts - blocked, key=lambda path: -path.count("/")):
        host.remove_file(path)


def check_site(sha):
    health_url = os.environ.get("DEPLOY_HEALTH_URL")
    if health_url:
        request = Request(f"{health_url}?deploy_check={sha}", headers={"Cache-Control": "no-cache"})
        with urlopen(request, timeout=15) as response:
            body = response.read(8192).lower()
            if response.status != 200 or b"<!doctype html" not in body or b"fatal error" in body:
                raise RuntimeError("The site's homepage did not pass the deployment health check")


def deploy(host, scope, initial_sha):
    target = commit_sha(git("rev-parse", "HEAD").decode().strip())
    state = host.load_state()
    if state is None and not initial_sha:
        raise RuntimeError("The host has no deployment checkpoint. Run manually with the last deployed commit as baseline_sha.")
    base = state["deployed"] if state else commit_sha(initial_sha)
    pending = set(state["pending"]) if state else set()
    for sha in {base, *pending}:
        download_commit(sha)

    changes = set()
    for sha in {target, *pending} - {base}:
        changes.update(changed_paths(base, sha))
    changes = {path for path in changes if managed(path) and in_scope(path, scope)}
    added = existing_paths(target, changes)
    deletions = changes - added

    with tempfile.TemporaryDirectory(prefix="alwin-cpanel-") as directory:
        work = Path(directory)
        staged = work / "files"
        staged.mkdir()
        export_revision(target, added, staged)
        uploads = {path: staged / path for path in added}
        if changes & MANIFESTS:
            vendor_uploads, vendor_deletes = vendor_delta(base, target, pending, work, host.installed_packages())
            uploads.update(vendor_uploads)
            deletions.update(vendor_deletes)

        print(f"Deploying {base[:12]} → {target[:12]}: {len(uploads)} transfers, {len(deletions)} deletions", flush=True)
        if uploads or deletions:
            # Remember partial writes before they happen, including files reverted by a later push.
            pending.add(target)
            host.save_state(base, pending)
            publish(host, uploads, deletions)
            if changes & MANIFESTS:
                for artifact in ("config.php", "events.php", "packages.php", "routes-v7.php", "services.php"):
                    host.remove_file(f"bootstrap/cache/{artifact}")
            try:
                check_site(target)
            except Exception:
                host.report_boot_error()
                raise
        if scope == "all" and (state is None or target != base or pending):
            host.save_state(target, ())
        print("cPanel deployment complete", flush=True)


def main():
    parser = argparse.ArgumentParser()
    parser.add_argument("--scope", choices=("all", "homepage", "navigation"), default="all")
    parser.add_argument("--connection-test", action="store_true")
    parser.add_argument("--baseline-sha", default="")
    args = parser.parse_args()

    with Host() as host:
        if args.connection_test:
            print("FTPS login and site root verified. No files transferred.")
        else:
            deploy(host, args.scope, args.baseline_sha)


if __name__ == "__main__":
    main()
