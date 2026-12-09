(() => {
  "use strict";

  const hero = document.querySelector("[data-motion-hero]");
  if (!hero) return;

  const track = hero.parentElement;
  const view = hero.querySelector(".hero-media");
  const photo = view.querySelector("img");
  let canvas = view.querySelector("canvas");
  const toggle = hero.querySelector("[data-fold-toggle]");
  const label = toggle.querySelector("span");
  const reduce = matchMedia("(prefers-reduced-motion: reduce)");
  const wide = matchMedia("(min-width: 800px) and (min-height: 640px) and (pointer: fine)");
  const aperture = { left: 254 / 1536, right: 1197 / 1536, top: 210 / 1024, bottom: 728 / 1024 };
  const corners = [[0, 0], [1, 0], [1, 1], [0, 1]];
  const triangles = [0, 1, 2, 0, 2, 3];
  const clamp = value => Math.min(1, Math.max(0, value));
  const ease = value => value * value * (3 - 2 * value);

  let renderer;
  let progress = 0;
  let target = 0;
  let frame = 0;
  let lastTime = 0;
  let manual = false;
  let manualScrollY = 0;

  // Alternate track and floating hinges. Every leaf retains its width as the concertina closes.
  function leaves(open) {
    const count = 6;
    const angle = open * Math.PI * .468;
    const width = (aperture.right - aperture.left) / count;
    const travel = Math.cos(angle) * width;
    const depth = Math.sin(angle) * width;
    const hinge = index => [aperture.right - (count - index) * travel, index % 2 ? depth : 0];
    return Array.from({length: count}, (_, index) => {
      const [left, near] = hinge(index);
      const [right, far] = hinge(index + 1);
      return {
        bearing: index % 2 ? -angle : angle,
        handle: index === 0,
        points: [
          [left, aperture.top, near], [right, aperture.top, far],
          [right, aperture.bottom, far], [left, aperture.bottom, near],
        ],
      };
    });
  }

  function project([x, y, depth], photoRect) {
    const w = 1 + depth * 1.75;
    return [
      photoRect.x + (.49 + (x - .49) / w) * photoRect.width,
      photoRect.y + (.46 + (y - .46) / w) * photoRect.height,
      w,
    ];
  }

  function coverRect(element, width, height) {
    const [x, y] = getComputedStyle(element).objectPosition.split(" ").map(parseFloat);
    const scale = Math.max(width / element.naturalWidth, height / element.naturalHeight);
    const photoWidth = element.naturalWidth * scale;
    const photoHeight = element.naturalHeight * scale;
    return { x: (width - photoWidth) * x / 100, y: (height - photoHeight) * y / 100,
      width: photoWidth, height: photoHeight };
  }

  function resize(surface) {
    const {width, height} = view.getBoundingClientRect();
    const scale = Math.min(devicePixelRatio || 1, 1.65, Math.sqrt(2300000 / Math.max(1, width * height)));
    const pixelWidth = Math.max(1, Math.round(width * scale));
    const pixelHeight = Math.max(1, Math.round(height * scale));
    if (surface.width !== pixelWidth) surface.width = pixelWidth;
    if (surface.height !== pixelHeight) surface.height = pixelHeight;
    return coverRect(photo, pixelWidth, pixelHeight);
  }

  const vertexSource = `
    attribute vec3 aPoint;
    attribute vec2 aUV;
    uniform mediump vec2 uSize;
    varying mediump vec2 vUV;

    void main() {
      float w = aPoint.z;
      vec2 ndc = aPoint.xy / uSize * vec2(2.0, -2.0) + vec2(-1.0, 1.0);
      gl_Position = vec4(ndc * w, w - 1.0, w);
      vUV = aUV;
    }
  `;

  const fragmentSource = `
    #ifdef GL_FRAGMENT_PRECISION_HIGH
    precision highp float;
    #else
    precision mediump float;
    #endif
    uniform sampler2D uScene;
    uniform mediump vec2 uSize;
    uniform vec4 uPhoto;
    uniform float uBearing;
    uniform float uHandle;
    varying mediump vec2 vUV;

    void main() {
      vec2 frag = vec2(gl_FragCoord.x, uSize.y - gl_FragCoord.y);
      vec2 photoUV = (frag - uPhoto.xy) / uPhoto.zw;
      float bearing = sin(uBearing);
      vec3 scene = texture2D(uScene, photoUV + vec2(bearing * .0026, -.0009)).rgb;

      float side = min(vUV.x, 1.0 - vUV.x);
      float end = min(vUV.y, 1.0 - vUV.y);
      float edge = min(side, end * 2.95);
      float frame = 1.0 - smoothstep(.032, .046, edge);
      float reveal = smoothstep(.007, .016, edge) * (1.0 - smoothstep(.023, .039, edge));
      float gasket = smoothstep(.034, .045, edge) * (1.0 - smoothstep(.047, .065, edge));

      float sky = 1.0 - smoothstep(.01, .78, vUV.y);
      float glintAxis = vUV.x + vUV.y * .60 + bearing * .36;
      float glint = smoothstep(.17, .32, glintAxis) * (1.0 - smoothstep(.40, .79, glintAxis));
      float grazing = abs(bearing);
      vec3 glass = scene * mix(vec3(.82, .88, .91), vec3(.63, .73, .81), grazing * .58);
      glass += vec3(.18, .24, .28) * (.13 * sky + glint * (.07 + grazing * .16));
      glass *= 1.0 - gasket * .41;

      vec3 aluminum = mix(vec3(.074, .085, .092), vec3(.25, .26, .25), reveal * (.54 + .46 * sky));
      float handleX = 1.0 - smoothstep(.012, .023, abs(vUV.x - .10));
      float handleY = 1.0 - smoothstep(.05, .061, abs(vUV.y - .59));
      float handle = handleX * handleY * uHandle;
      vec3 finish = mix(glass, aluminum, frame);
      finish = mix(finish, mix(vec3(.075, .082, .084), vec3(.36, .37, .35), handleX), handle);
      gl_FragColor = vec4(finish, 1.0);
    }
  `;

  function createWebGL(surface) {
    const gl = surface.getContext("webgl", {alpha: true, antialias: true, powerPreference: "low-power"});
    if (!gl) return null;
    const program = gl.createProgram();

    for (const [type, source] of [[gl.VERTEX_SHADER, vertexSource], [gl.FRAGMENT_SHADER, fragmentSource]]) {
      const shader = gl.createShader(type);
      gl.shaderSource(shader, source);
      gl.compileShader(shader);
      if (!gl.getShaderParameter(shader, gl.COMPILE_STATUS)) throw Error(gl.getShaderInfoLog(shader));
      gl.attachShader(program, shader);
      gl.deleteShader(shader);
    }
    gl.linkProgram(program);
    if (!gl.getProgramParameter(program, gl.LINK_STATUS)) throw Error(gl.getProgramInfoLog(program));
    gl.useProgram(program);

    const size = gl.getUniformLocation(program, "uSize");
    const photoUniform = gl.getUniformLocation(program, "uPhoto");
    const bearing = gl.getUniformLocation(program, "uBearing");
    const handle = gl.getUniformLocation(program, "uHandle");
    gl.activeTexture(gl.TEXTURE0);
    gl.bindTexture(gl.TEXTURE_2D, gl.createTexture());
    gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGBA, gl.RGBA, gl.UNSIGNED_BYTE, photo);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MAG_FILTER, gl.LINEAR);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_S, gl.CLAMP_TO_EDGE);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, gl.CLAMP_TO_EDGE);
    gl.uniform1i(gl.getUniformLocation(program, "uScene"), 0);

    gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer());
    const point = gl.getAttribLocation(program, "aPoint");
    const uv = gl.getAttribLocation(program, "aUV");
    gl.enableVertexAttribArray(point);
    gl.enableVertexAttribArray(uv);
    gl.vertexAttribPointer(point, 3, gl.FLOAT, false, 20, 0);
    gl.vertexAttribPointer(uv, 2, gl.FLOAT, false, 20, 12);
    gl.enable(gl.DEPTH_TEST);
    gl.depthFunc(gl.LEQUAL);

    let rect;
    const vertices = new Float32Array(30);
    surface.addEventListener("webglcontextlost", useCanvas, {once: true});

    return {
      resize() {
        rect = resize(surface);
        gl.viewport(0, 0, surface.width, surface.height);
        gl.uniform2f(size, surface.width, surface.height);
        gl.uniform4f(photoUniform, rect.x, rect.y, rect.width, rect.height);
      },
      draw(open) {
        gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
        for (const leaf of leaves(open)) {
          const points = leaf.points.map(point => project(point, rect));
          triangles.forEach((index, offset) => {
            vertices.set(points[index], offset * 5);
            vertices.set(corners[index], offset * 5 + 3);
          });
          gl.uniform1f(bearing, leaf.bearing);
          gl.uniform1f(handle, Number(leaf.handle));
          gl.bufferData(gl.ARRAY_BUFFER, vertices, gl.DYNAMIC_DRAW);
          gl.drawArrays(gl.TRIANGLES, 0, 6);
        }
      },
    };
  }

  function createCanvas(surface) {
    const ctx = surface.getContext("2d");
    if (!ctx) return null;

    let rect;
    return {
      resize() {
        rect = resize(surface);
      },
      draw(open) {
        ctx.clearRect(0, 0, surface.width, surface.height);
        for (const leaf of leaves(open)) {
          const [[x, y], ...rest] = leaf.points.map(point => project(point, rect));
          const light = ctx.createLinearGradient(x, y, rest[1][0], rest[1][1]);
          light.addColorStop(0, "rgba(147, 195, 220, .16)");
          light.addColorStop(.4, "rgba(23, 50, 66, .22)");
          light.addColorStop(1, "rgba(13, 30, 42, .34)");
          ctx.beginPath();
          ctx.moveTo(x, y);
          for (const [nextX, nextY] of rest) ctx.lineTo(nextX, nextY);
          ctx.closePath();
          ctx.fillStyle = light;
          ctx.fill();
          ctx.save();
          ctx.clip();
          ctx.lineWidth = Math.max(3, rect.height * .009);
          ctx.strokeStyle = "#18232a";
          ctx.stroke();
          ctx.lineWidth *= .3;
          ctx.strokeStyle = "#64737a";
          ctx.stroke();
          ctx.restore();
        }
      },
    };
  }

  function useCanvas() {
    const replacement = canvas.cloneNode(false);
    canvas.replaceWith(replacement);
    canvas = replacement;
    renderer = createCanvas(canvas);
    view.dataset.engine = renderer ? "canvas" : "photo";
    if (renderer) {
      renderer.resize();
      renderer.draw(progress);
    } else {
      hero.removeAttribute("data-fold-ready");
      track.removeAttribute("data-pinned");
      toggle.hidden = true;
    }
  }

  function tick(time) {
    const elapsed = lastTime ? Math.min(time - lastTime, 50) : 16;
    lastTime = time;
    const response = manual || wide.matches ? 170 : 76;
    progress += (target - progress) * (1 - Math.exp(-elapsed / response));
    const settled = Math.abs(target - progress) < .001;
    if (settled) progress = target;
    renderer?.draw(progress);
    frame = settled ? 0 : requestAnimationFrame(tick);
    if (settled) lastTime = 0;
  }

  function goTo(open, immediate = false) {
    target = clamp(open);
    const openEnough = target >= .5;
    label.textContent = openEnough ? toggle.dataset.closeLabel : toggle.dataset.openLabel;
    if (reduce.matches || immediate) {
      cancelAnimationFrame(frame);
      frame = 0;
      lastTime = 0;
      progress = target;
      renderer.draw(progress);
    } else if (!frame && progress !== target) {
      frame = requestAnimationFrame(tick);
    }
  }

  function syncScroll(immediate = false) {
    if (!renderer || reduce.matches || manual) return;
    const pinned = track.hasAttribute("data-pinned");
    const distance = pinned
      ? Math.max(1, track.offsetHeight - hero.offsetHeight)
      : Math.min(205, Math.max(132, innerHeight * .22));
    const travelled = ease(clamp(-track.getBoundingClientRect().top / distance));
    // On touch layouts the leaves start parked at the right jamb and travel left as the door closes.
    goTo(pinned ? travelled : 1 - travelled, immediate);
  }

  function updateMode() {
    if (!renderer) return;
    track.toggleAttribute("data-pinned", wide.matches && !reduce.matches);
    if (reduce.matches) goTo(manual ? target : 1, true);
    else syncScroll(true);
  }

  function start() {
    try {
      renderer = createWebGL(canvas);
    } catch {
      renderer = null;
    }
    if (!renderer) useCanvas();
    else view.dataset.engine = "webgl";
    if (!renderer) return;

    hero.setAttribute("data-fold-ready", "");
    toggle.hidden = false;
    renderer.resize();
    updateMode();

    toggle.addEventListener("click", () => {
      manual = true;
      manualScrollY = window.scrollY;
      goTo(target < .5 ? 1 : 0);
    });
    let scrollFrame = 0;
    window.addEventListener("scroll", () => {
      if (scrollFrame || reduce.matches) return;
      scrollFrame = requestAnimationFrame(() => {
        scrollFrame = 0;
        if (track.getBoundingClientRect().bottom < 0 ||
            (!wide.matches && Math.abs(window.scrollY - manualScrollY) >= 24)) manual = false;
        syncScroll();
      });
    }, {passive: true});

    new ResizeObserver(() => {
      renderer?.resize();
      renderer?.draw(progress);
      syncScroll(true);
    }).observe(view);
    wide.addEventListener("change", updateMode);
    reduce.addEventListener("change", updateMode);
  }

  const inlineAssistant = track.parentElement.querySelector(".hero-assistant");
  if (inlineAssistant && "IntersectionObserver" in window) {
    new IntersectionObserver(([entry]) => {
      document.body.toggleAttribute("data-inline-alvino-visible", entry.intersectionRatio >= .72);
    }, {threshold: .72}).observe(inlineAssistant);
  }

  if (photo.complete && photo.naturalWidth) start();
  else photo.addEventListener("load", start, {once: true});
})();
