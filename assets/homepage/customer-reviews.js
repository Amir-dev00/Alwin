(() => {
  const section = document.querySelector("#customer-reviews");
  if (!section) return;

  const dialog = section.querySelector(".customer-review-dialog");
  const openButton = section.querySelector("[data-review-open]");

  openButton.addEventListener("click", () => dialog.showModal());
  dialog.querySelector("[data-review-close]").addEventListener("click", () => dialog.close());
  dialog.addEventListener("click", event => {
    if (event.target === dialog) dialog.close();
  });
  dialog.addEventListener("close", () => openButton.focus());
  if (dialog.hasAttribute("data-review-errors")) dialog.showModal();

  const select = section.querySelector("select[name=project]");
  const customProject = section.querySelector("[data-review-project-name]");
  const projectInput = customProject.querySelector("input");

  function setProjectField() {
    const custom = select.value === "other";
    customProject.hidden = !custom;
    projectInput.required = custom;
  }

  select.addEventListener("change", setProjectField);
  setProjectField();

  const pause = section.querySelector(".customer-reviews__pause");
  if (pause) {
    pause.hidden = false;
    pause.addEventListener("click", () => {
      const paused = section.toggleAttribute("data-paused");
      pause.setAttribute("aria-pressed", String(paused));
      pause.firstElementChild.textContent = paused ? "▶" : "Ⅱ";
    });
  }
})();
