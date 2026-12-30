/* The Control Panel draws its pages with Vue: the panel starts when it appears, and again on a copy that Vue made of it. */
(function () {
  "use strict";
  new MutationObserver(function () {
    document.querySelectorAll(".automatio-section").forEach(function (panel) {
      if (panel.automatioDesk) return;
      panel.textContent = "";
      window.AutomatioDesk.start(panel);
    });
  }).observe(document.documentElement, { childList: true, subtree: true });
})();
