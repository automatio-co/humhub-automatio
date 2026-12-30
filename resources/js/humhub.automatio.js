humhub.module("automatio", function (module, require, $) {
  // HumHub changes pages without loading them anew, so the panel is drawn on every page view.
  module.initOnPjaxLoad = true;

  module.export({
    init: function () {
      document.querySelectorAll("[data-automatio-desk]").forEach(function (root) {
        root.automatioHeaders = function () {
          var place = document.getElementById("automatio-space");
          return { "X-Automatio-Space": place ? place.value : "" };
        };
      });
      window.AutomatioDesk.all();
    }
  });
});
