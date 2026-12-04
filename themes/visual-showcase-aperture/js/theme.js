/**
 * Visual Showcase: Aperture — appearance, project filters, and lightbox.
 *
 * Appearance follows prefers-color-scheme until the visitor picks
 * Auto, Light, or Dark. The choice is stored in localStorage.
 */
(function () {
  "use strict";

  var STORAGE_KEY = "visual-showcase-aperture-color-mode";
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
        "visual-showcase-aperture-mode-system",
        "visual-showcase-aperture-mode-light",
        "visual-showcase-aperture-mode-dark",
        "visual-showcase-aperture-scheme-day",
        "visual-showcase-aperture-scheme-night"
      );
      body.classList.add("visual-showcase-aperture-mode-" + mode);
      if (resolved === "dark") {
        body.classList.add("visual-showcase-aperture-scheme-night");
      } else {
        body.classList.add("visual-showcase-aperture-scheme-day");
      }
    }

    var meta = document.querySelector('meta[name="color-scheme"]');
    if (meta) {
      meta.setAttribute("content", mode === "system" ? "light dark" : resolved);
    }

    document.querySelectorAll("[data-aperture-theme-cycle]").forEach(function (btn) {
      var label = labelFor(mode);
      var next = mode === "system" ? "light" : mode === "light" ? "dark" : "system";
      btn.setAttribute("data-mode", mode);
      btn.setAttribute("aria-label", "Color mode: " + label + ". Activate for " + labelFor(next) + ".");
      btn.setAttribute("title", "Appearance: " + label);
      var text = btn.querySelector("[data-aperture-theme-label]");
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
    document.querySelectorAll("[data-aperture-theme-cycle]").forEach(function (btn) {
      if (btn.getAttribute("data-aperture-bound") === "1") {
        return;
      }
      btn.setAttribute("data-aperture-bound", "1");
      btn.addEventListener("click", function (event) {
        event.preventDefault();
        cycle();
      });
    });
  }

  function bindNav() {
    var toggle = document.querySelector("[data-aperture-nav-toggle]");
    if (!toggle) {
      return;
    }
    toggle.addEventListener("click", function () {
      var open = toggle.getAttribute("aria-expanded") === "true";
      toggle.setAttribute("aria-expanded", open ? "false" : "true");
      document.body.classList.toggle("aperture-nav-open", !open);
    });
    var root = document.getElementById("aperture-primary-nav") || document.getElementById("aperture-header-panel");
    if (!root) {
      return;
    }
    root.querySelectorAll("a").forEach(function (link) {
      link.addEventListener("click", function () {
        toggle.setAttribute("aria-expanded", "false");
        document.body.classList.remove("aperture-nav-open");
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

  function pieceMatches(piece, filter) {
    if (filter === "all") {
      return true;
    }
    var cats = (piece.getAttribute("data-aperture-cats") || "").split(/\s+/);
    return cats.indexOf(filter) !== -1;
  }

  function bindFilters() {
    var buttons = document.querySelectorAll("[data-aperture-filter]");
    if (!buttons.length) {
      return;
    }
    buttons.forEach(function (button) {
      button.addEventListener("click", function () {
        var filter = button.getAttribute("data-aperture-filter") || "all";
        buttons.forEach(function (other) {
          other.setAttribute("aria-pressed", other === button ? "true" : "false");
        });
        document.querySelectorAll("[data-aperture-piece]").forEach(function (piece) {
          piece.hidden = !pieceMatches(piece, filter);
        });
      });
    });
  }

  function isImageHref(href) {
    return /\.(avif|gif|jpe?g|png|webp|svg)(\?.*)?$/i.test(href || "");
  }

  function openLightbox(src, alt, caption) {
    var dialog = document.querySelector("[data-aperture-lightbox-dialog]");
    if (!dialog || !src) {
      return;
    }
    var img = dialog.querySelector("[data-aperture-lightbox-img]");
    var cap = dialog.querySelector("[data-aperture-lightbox-caption]");
    if (img) {
      img.src = src;
      img.alt = alt || "";
    }
    if (cap) {
      cap.textContent = caption || "";
    }
    if (typeof dialog.showModal === "function" && !dialog.open) {
      dialog.showModal();
    }
  }

  function bindLightbox() {
    document.addEventListener("click", function (event) {
      var link = event.target.closest("[data-aperture-lightbox]");
      if (!link) {
        var image = event.target.closest(".aperture-prose img");
        if (!image || !image.getAttribute("src")) {
          return;
        }
        openLightbox(image.getAttribute("src"), image.getAttribute("alt") || "", "");
        return;
      }
      var href = link.getAttribute("href") || "";
      if (!isImageHref(href) && link.getAttribute("data-aperture-lightbox") === null) {
        return;
      }
      event.preventDefault();
      openLightbox(
        href,
        link.getAttribute("data-aperture-alt") || "",
        link.getAttribute("data-aperture-caption") || ""
      );
    });

    document.querySelectorAll(".aperture-prose img").forEach(function (image) {
      if (!image.hasAttribute("tabindex")) {
        image.setAttribute("tabindex", "0");
      }
      image.addEventListener("keydown", function (event) {
        if (event.key !== "Enter" && event.key !== " ") {
          return;
        }
        event.preventDefault();
        openLightbox(image.getAttribute("src"), image.getAttribute("alt") || "", "");
      });
    });
  }

  apply(readPref());
  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", function () {
      bindToggle();
      bindNav();
      bindFilters();
      bindLightbox();
    });
  } else {
    bindToggle();
    bindNav();
    bindFilters();
    bindLightbox();
  }
  watchSystem();
})();
