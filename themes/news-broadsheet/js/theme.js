/**
 * News: Broadsheet — appearance toggle and section navigation.
 *
 * Appearance follows prefers-color-scheme until the visitor picks
 * Auto, Light, or Dark. The choice is stored in localStorage.
 */
(function () {
  "use strict";

  var STORAGE_KEY = "news-broadsheet-color-mode";
  var MODES = ["system", "light", "dark"];

  function prefersDark() {
    return !!(window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches);
  }

  function readPref() {
    try {
      var stored = window.localStorage.getItem(STORAGE_KEY);
      if (stored === "light" || stored === "dark" || stored === "system") {
        return stored;
      }
    } catch (e) {
      /* private mode */
    }
    var htmlPref = document.documentElement.getAttribute("data-theme-pref");
    if (htmlPref === "light" || htmlPref === "dark" || htmlPref === "system") {
      return htmlPref;
    }
    return "system";
  }

  function writePref(mode) {
    try {
      window.localStorage.setItem(STORAGE_KEY, mode);
    } catch (e) {
      /* ignore */
    }
  }

  function resolve(mode) {
    if (mode === "light" || mode === "dark") {
      return mode;
    }
    return prefersDark() ? "dark" : "light";
  }

  function labelFor(mode) {
    if (mode === "dark") {
      return "Dark";
    }
    if (mode === "light") {
      return "Light";
    }
    return "Auto";
  }

  function apply(mode) {
    var resolved = resolve(mode);
    var html = document.documentElement;
    var body = document.body;
    html.setAttribute("data-theme", resolved);
    html.setAttribute("data-theme-pref", mode);
    html.style.colorScheme = resolved;

    if (body) {
      body.classList.remove(
        "news-broadsheet-mode-system",
        "news-broadsheet-mode-light",
        "news-broadsheet-mode-dark",
        "news-broadsheet-scheme-day",
        "news-broadsheet-scheme-night"
      );
      body.classList.add("news-broadsheet-mode-" + mode);
      if (resolved === "dark") {
        body.classList.add("news-broadsheet-scheme-night");
      } else {
        body.classList.add("news-broadsheet-scheme-day");
      }
    }

    var meta = document.querySelector('meta[name="color-scheme"]');
    if (meta) {
      meta.setAttribute("content", mode === "system" ? "light dark" : resolved);
    }

    document.querySelectorAll("[data-sheet-theme-cycle]").forEach(function (btn) {
      var label = labelFor(mode);
      var next = mode === "system" ? "light" : mode === "light" ? "dark" : "system";
      btn.setAttribute("data-mode", mode);
      btn.setAttribute("aria-label", "Color mode: " + label + ". Activate for " + labelFor(next) + ".");
      btn.setAttribute("title", "Appearance: " + label);
      var text = btn.querySelector("[data-sheet-theme-label]");
      if (text) {
        text.textContent = label;
      }
    });
  }

  function cycle() {
    var current = readPref();
    var idx = MODES.indexOf(current);
    var next = MODES[(idx + 1) % MODES.length];
    writePref(next);
    apply(next);
  }

  function bindToggle() {
    document.querySelectorAll("[data-sheet-theme-cycle]").forEach(function (btn) {
      if (btn.getAttribute("data-sheet-bound") === "1") {
        return;
      }
      btn.setAttribute("data-sheet-bound", "1");
      btn.addEventListener("click", function (event) {
        event.preventDefault();
        cycle();
      });
    });
  }

  function bindNav() {
    var toggle = document.querySelector("[data-sheet-nav-toggle]");
    var panel = document.getElementById("sheet-primary-nav");
    if (!toggle) {
      return;
    }
    toggle.addEventListener("click", function () {
      var open = toggle.getAttribute("aria-expanded") === "true";
      toggle.setAttribute("aria-expanded", open ? "false" : "true");
      document.body.classList.toggle("sheet-nav-open", !open);
    });
    var root = panel || document.getElementById("sheet-header-panel");
    if (!root) {
      return;
    }
    root.querySelectorAll("a").forEach(function (link) {
      link.addEventListener("click", function () {
        toggle.setAttribute("aria-expanded", "false");
        document.body.classList.remove("sheet-nav-open");
      });
    });
  }

  function watchSystem() {
    if (!window.matchMedia) {
      return;
    }
    var mq = window.matchMedia("(prefers-color-scheme: dark)");
    var handler = function () {
      if (readPref() === "system") {
        apply("system");
      }
    };
    if (typeof mq.addEventListener === "function") {
      mq.addEventListener("change", handler);
    } else if (typeof mq.addListener === "function") {
      mq.addListener(handler);
    }
  }

  apply(readPref());
  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", function () {
      bindToggle();
      bindNav();
    });
  } else {
    bindToggle();
    bindNav();
  }
  watchSystem();
})();
