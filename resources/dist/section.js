/* The Control Panel loads its pages without a page load, so the panel starts when it appears. */
(function () {
  "use strict";
  function start() {
    window.AutomatioDesk.all();
  }
  new MutationObserver(function (changes) {
    if (changes.some(function (change) { return change.addedNodes.length > 0; }) && document.querySelector(".automatio-section:not(.automatio-desk)")) start();
  }).observe(document.documentElement, { childList: true, subtree: true });
})();
