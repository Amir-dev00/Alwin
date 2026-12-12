(() => {
  "use strict";

  const ignored = "script, style, template, noscript, [contenteditable], [translate=no], .message.user-message";
  const textAttributes = ["alt", "title", "aria-label", "placeholder"];
  const marks = /[\u0610-\u061a\u064b-\u065f\u0670\u06d6-\u06ed]/g;
  const letters = {"أ":"ا","إ":"ا","ٱ":"ا","ؤ":"و","ئ":"ی","ء":"","ۀ":"ه","ة":"ه"};

  function cleanText(value) {
    if (!/[\u0600-\u06ff]/.test(value)) return value;
    return value.normalize("NFC")
      .replace(marks, "")
      .replace(/مسئول/g, "مسوول")
      .replace(/مسئل/g, "مسال")
      .replace(/[أإٱؤئءۀة]/g, character => letters[character]);
  }

  function cleanAttributes(element) {
    if (element.closest(ignored)) return;
    for (const name of textAttributes) {
      const current = element.getAttribute(name);
      if (!current) continue;
      const clean = cleanText(current);
      if (clean !== current) element.setAttribute(name, clean);
    }
  }

  function cleanNode(node) {
    const element = node.nodeType === Node.ELEMENT_NODE ? node : node.parentElement;
    if (!element || element.closest(ignored)) return;
    if (node.nodeType === Node.TEXT_NODE) {
      if (element.closest("textarea")) return;
      const clean = cleanText(node.nodeValue);
      if (clean !== node.nodeValue) {
        if (element.matches("option:not([value])")) element.setAttribute("value", element.value);
        node.nodeValue = clean;
      }
    } else if (node.nodeType === Node.ELEMENT_NODE) {
      cleanAttributes(element);
      const walker = document.createTreeWalker(element, NodeFilter.SHOW_ELEMENT | NodeFilter.SHOW_TEXT, {
        acceptNode: child => child.nodeType === Node.ELEMENT_NODE && child.matches(ignored)
          ? NodeFilter.FILTER_REJECT : NodeFilter.FILTER_ACCEPT,
      });
      for (let child = walker.nextNode(); child; child = walker.nextNode()) {
        if (child.nodeType === Node.TEXT_NODE) cleanNode(child);
        else cleanAttributes(child);
      }
    }
  }

  cleanNode(document.documentElement);
  new MutationObserver(records => {
    for (const record of records) {
      if (record.type === "attributes") cleanAttributes(record.target);
      else if (record.type === "characterData") cleanNode(record.target);
      else for (const node of record.addedNodes) cleanNode(node);
    }
  }).observe(document.documentElement, {
    subtree: true, childList: true, characterData: true,
    attributes: true, attributeFilter: textAttributes,
  });

  const progress = document.querySelector(".progress-wrap");
  if (progress) {
    const ring = progress.querySelector("path");
    ring.style.strokeDasharray = "1";
    const updateProgress = () => {
      const remaining = document.documentElement.scrollHeight - window.innerHeight;
      ring.style.strokeDashoffset = remaining > 0 ? 1 - window.scrollY / remaining : 1;
      progress.classList.toggle("active-progress", window.scrollY > 50);
    };
    window.addEventListener("scroll", updateProgress, {passive: true});
    window.addEventListener("resize", updateProgress);
    progress.addEventListener("click", () => {
      const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
      window.scrollTo({top: 0, behavior: reducedMotion ? "instant" : "smooth"});
    });
    updateProgress();
  }

  // Preserve the native tel: action on phones, including on iPadOS desktop-style browsers.
  const mobile = navigator.userAgentData?.mobile === true
    || /Android|iPhone|iPad|iPod|IEMobile|Windows Phone/i.test(navigator.userAgent)
    || (navigator.platform === "MacIntel" && navigator.maxTouchPoints > 1);
  if (mobile) return;

  const feedback = document.createElement("div");
  feedback.className = "public-phone-feedback";
  feedback.setAttribute("role", "status");
  document.body.append(feedback);
  let feedbackTimer;

  async function copyNumber(number) {
    try {
      await navigator.clipboard.writeText(number);
      return true;
    } catch {
      const field = document.createElement("textarea");
      field.value = number;
      field.className = "public-copy-field";
      field.setAttribute("readonly", "");
      document.body.append(field);
      const active = document.activeElement;
      field.select();
      let copied = false;
      try {
        copied = document.execCommand("copy");
      } catch {
        // Keep the number visible for manual copying when clipboard access is blocked.
      } finally {
        field.remove();
        active?.focus({preventScroll: true});
      }
      return copied;
    }
  }

  document.addEventListener("click", async event => {
    if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    const link = event.target.closest?.('a[href^="tel:"]');
    if (!link) return;
    const number = link.getAttribute("href").slice(4).split(/[;?]/, 1)[0].trim();
    if (!number) return;

    event.preventDefault();
    const copied = await copyNumber(number);
    const english = document.documentElement.lang === "en";
    feedback.textContent = copied
      ? (english ? "Phone number copied" : "شماره تلفن کپی شد")
      : (english ? "Copy this number: " : "شماره تماس: ") + number;
    feedback.classList.add("is-visible");
    clearTimeout(feedbackTimer);
    feedbackTimer = setTimeout(() => {
      feedback.classList.remove("is-visible");
      feedback.textContent = "";
    }, copied ? 2600 : 6500);
  });
})();
