(() => {
  const section = document.querySelector("#customer-reviews");
  if (!section) return;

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
