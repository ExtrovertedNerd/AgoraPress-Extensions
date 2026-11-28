(function () {
  'use strict';

  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function itemsFromRoot(root) {
    var nodes = root.querySelectorAll('[data-apg-open][data-full]');
    var items = [];
    nodes.forEach(function (el) {
      var full = el.getAttribute('data-full') || '';
      if (!full) return;
      items.push({
        full: full,
        thumb: el.getAttribute('data-thumb') || full,
        caption: el.getAttribute('data-caption') || '',
        alt: el.getAttribute('data-alt') || '',
        el: el
      });
    });
    var uniq = [];
    var seen = {};
    items.forEach(function (it) {
      if (seen[it.full]) return;
      seen[it.full] = true;
      uniq.push(it);
    });
    return uniq;
  }

  function ensurePlayer() {
    var existing = document.getElementById('ap-gallery-player');
    if (existing) return existing;
    var wrap = document.createElement('div');
    wrap.id = 'ap-gallery-player';
    wrap.className = 'ap-gallery-player';
    wrap.hidden = true;
    wrap.setAttribute('role', 'dialog');
    wrap.setAttribute('aria-modal', 'true');
    wrap.setAttribute('aria-label', 'Album player');
    wrap.tabIndex = -1;
    wrap.innerHTML =
      '<div class="ap-gallery-player__bar">' +
        '<button type="button" data-apg-prev aria-label="Previous">Prev</button>' +
        '<button type="button" data-apg-pause aria-label="Pause">Pause</button>' +
        '<button type="button" data-apg-next aria-label="Next">Next</button>' +
        '<button type="button" data-apg-close aria-label="Close">Close</button>' +
      '</div>' +
      '<div class="ap-gallery-player__stage">' +
        '<img alt="">' +
        '<p class="ap-gallery-player__cap"></p>' +
      '</div>' +
      '<div class="ap-gallery-player__strip" role="list" aria-label="Film strip"></div>';
    document.body.appendChild(wrap);
    return wrap;
  }

  var state = {
    items: [],
    index: 0,
    timer: null,
    interval: 5,
    paused: false,
    root: null,
    lastFocus: null
  };

  function stopTimer() {
    if (state.timer) {
      window.clearInterval(state.timer);
      state.timer = null;
    }
  }

  function startTimer() {
    stopTimer();
    if (reduce || state.paused || state.items.length < 2) return;
    var ms = Math.max(1, state.interval) * 1000;
    state.timer = window.setInterval(function () {
      show(state.index + 1);
    }, ms);
  }

  function prefetch(i) {
    var next = state.items[i];
    if (!next) return;
    var img = new Image();
    img.src = next.full;
  }

  function show(i) {
    if (!state.items.length) return;
    var n = state.items.length;
    state.index = ((i % n) + n) % n;
    var item = state.items[state.index];
    var player = ensurePlayer();
    var img = player.querySelector('.ap-gallery-player__stage img');
    var cap = player.querySelector('.ap-gallery-player__cap');
    img.src = item.full;
    img.alt = item.alt || item.caption || '';
    cap.textContent = item.caption || '';
    cap.hidden = !item.caption;
    player.querySelectorAll('.ap-gallery-player__strip [data-jump]').forEach(function (btn) {
      var on = Number(btn.getAttribute('data-jump')) === state.index;
      btn.classList.toggle('is-current', on);
      if (on && btn.scrollIntoView) {
        btn.scrollIntoView({
          inline: 'center',
          block: 'nearest',
          behavior: reduce ? 'auto' : 'smooth'
        });
      }
    });
    prefetch((state.index + 1) % n);
    syncPauseButton(player);
  }

  // One place decides the Play/Pause button, so the text, the accessible name and the pressed
  // state always match state.paused. With reduced motion nothing ever auto-advances, so the
  // button is hidden instead of offering a Pause that pauses nothing (Prev and Next still work).
  function syncPauseButton(player) {
    player = player || document.getElementById('ap-gallery-player');
    var btn = player && player.querySelector('[data-apg-pause]');
    if (!btn) return;
    btn.hidden = !!reduce;
    var label = state.paused ? 'Play' : 'Pause';
    btn.textContent = label;
    btn.setAttribute('aria-label', label + ' slideshow');
    btn.setAttribute('aria-pressed', state.paused ? 'true' : 'false');
  }

  function buildStrip(player) {
    var strip = player.querySelector('.ap-gallery-player__strip');
    strip.innerHTML = '';
    state.items.forEach(function (item, i) {
      var btn = document.createElement('button');
      btn.type = 'button';
      btn.setAttribute('data-jump', String(i));
      btn.setAttribute('aria-label', 'Frame ' + (i + 1));
      var im = document.createElement('img');
      im.src = item.thumb;
      im.alt = '';
      btn.appendChild(im);
      strip.appendChild(btn);
    });
  }

  function open(items, index, interval, opener) {
    if (!items.length) return;
    state.items = items;
    state.interval = interval || 5;
    state.paused = !!reduce;
    state.lastFocus = opener || document.activeElement;
    var player = ensurePlayer();
    buildStrip(player);
    player.hidden = false;
    show(index || 0);
    startTimer();
    player.focus();
  }

  function close() {
    stopTimer();
    var player = document.getElementById('ap-gallery-player');
    if (player) player.hidden = true;
    state.items = [];
    var back = state.lastFocus;
    state.lastFocus = null;
    if (back && back.focus && document.documentElement.contains(back)) {
      try { back.focus(); } catch (e) {}
    }
  }

  // Elements Tab can reach inside the player, in document order.
  function focusables(player) {
    var all = player.querySelectorAll('button, [href], input, select, textarea, [tabindex]');
    var out = [];
    all.forEach(function (el) {
      if (el.disabled || el.getAttribute('tabindex') === '-1') return;
      if (el.getClientRects().length === 0) return;
      out.push(el);
    });
    return out;
  }

  function trapTab(e, player) {
    var list = focusables(player);
    if (!list.length) { e.preventDefault(); player.focus(); return; }
    var first = list[0];
    var last = list[list.length - 1];
    var active = document.activeElement;
    var inside = player.contains(active) && active !== player;
    if (e.shiftKey) {
      if (!inside || active === first) { e.preventDefault(); last.focus(); }
    } else if (!inside || active === last) {
      e.preventDefault();
      first.focus();
    }
  }

  function togglePause() {
    if (reduce) return;
    state.paused = !state.paused;
    if (state.paused) stopTimer();
    else startTimer();
    syncPauseButton();
  }

  function bindRoot(root) {
    if (root.getAttribute('data-apg-bound')) return;
    root.setAttribute('data-apg-bound', '1');
    var interval = parseInt(root.getAttribute('data-interval') || '5', 10) || 5;

    root.addEventListener('click', function (e) {
      var play = e.target.closest('[data-apg-play]');
      if (play && root.contains(play)) {
        e.preventDefault();
        open(itemsFromRoot(root), 0, interval, play);
        return;
      }
      var item = e.target.closest('[data-apg-open]');
      if (!item || !root.contains(item)) return;
      e.preventDefault();
      var items = itemsFromRoot(root);
      var full = item.getAttribute('data-full');
      var idx = 0;
      items.forEach(function (it, i) { if (it.full === full) idx = i; });
      open(items, idx, interval, item);
    });

    if (root.getAttribute('data-apg-mode') === 'slideshow' && !reduce) {
      var stageImg = root.querySelector('.ap-gallery__stage img');
      var frames = root.querySelectorAll('.ap-gallery__frame');
      if (stageImg && frames.length > 1) {
        var i = 0;
        var tick = window.setInterval(function () {
          if (root.matches(':hover') || root.contains(document.activeElement)) return;
          i = (i + 1) % frames.length;
          var f = frames[i];
          stageImg.src = f.getAttribute('data-full') || stageImg.src;
          stageImg.alt = f.getAttribute('data-alt') || '';
          frames.forEach(function (el) { el.classList.toggle('is-current', el === f); });
        }, interval * 1000);
        root.addEventListener('apg-stop', function () { window.clearInterval(tick); });
      }
    }
  }

  function onReady() {
    document.querySelectorAll('[data-apg]').forEach(bindRoot);
    var player = ensurePlayer();
    player.addEventListener('click', function (e) {
      if (e.target.closest('[data-apg-close]')) { close(); return; }
      if (e.target.closest('[data-apg-prev]')) { show(state.index - 1); startTimer(); return; }
      if (e.target.closest('[data-apg-next]')) { show(state.index + 1); startTimer(); return; }
      if (e.target.closest('[data-apg-pause]')) { togglePause(); return; }
      var jump = e.target.closest('[data-jump]');
      if (jump) {
        show(Number(jump.getAttribute('data-jump')) || 0);
        startTimer();
      }
    });
    // No pause on hover: the player covers the page, so the pointer is over it after every click
    // and hover pause would stop the show for good. Pause is the button (or Space).
    document.addEventListener('keydown', function (e) {
      if (!player || player.hidden) return;
      if (e.key === 'Escape') { e.preventDefault(); close(); }
      else if (e.key === 'ArrowRight') { e.preventDefault(); show(state.index + 1); startTimer(); }
      else if (e.key === 'ArrowLeft') { e.preventDefault(); show(state.index - 1); startTimer(); }
      else if (e.key === 'Tab') { trapTab(e, player); }
      else if (e.key === ' ' || e.key === 'Spacebar') {
        // Space on a focused button or link must press it, not toggle the show.
        var t = e.target;
        if (t && t.closest && t.closest('button, a[href], input, select, textarea')) return;
        e.preventDefault();
        togglePause();
      }
    });
    var startX = 0;
    player.addEventListener('touchstart', function (e) {
      if (e.changedTouches && e.changedTouches[0]) startX = e.changedTouches[0].clientX;
    }, { passive: true });
    player.addEventListener('touchend', function (e) {
      if (!e.changedTouches || !e.changedTouches[0]) return;
      var dx = e.changedTouches[0].clientX - startX;
      if (Math.abs(dx) < 40) return;
      if (dx < 0) show(state.index + 1);
      else show(state.index - 1);
      startTimer();
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', onReady);
  } else {
    onReady();
  }
})();
