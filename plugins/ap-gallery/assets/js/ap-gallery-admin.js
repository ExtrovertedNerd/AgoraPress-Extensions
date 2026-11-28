(function () {
  'use strict';
  var tray = document.getElementById('apg-tray');
  var order = document.getElementById('apg-item-order');
  if (!tray || !order) return;

  function sync() {
    var ids = [];
    tray.querySelectorAll('.apg-tray__item').forEach(function (li) {
      ids.push(li.getAttribute('data-id'));
    });
    order.value = ids.join(',');
  }

  var dragEl = null;
  tray.addEventListener('dragstart', function (e) {
    dragEl = e.target.closest('.apg-tray__item');
    if (dragEl) e.dataTransfer.setData('text/plain', dragEl.getAttribute('data-id'));
  });
  tray.addEventListener('dragover', function (e) {
    e.preventDefault();
    var over = e.target.closest('.apg-tray__item');
    if (!dragEl || !over || over === dragEl) return;
    var rect = over.getBoundingClientRect();
    var before = (e.clientY - rect.top) < rect.height / 2;
    tray.insertBefore(dragEl, before ? over : over.nextSibling);
  });
  tray.addEventListener('drop', function (e) {
    e.preventDefault();
    sync();
  });
  tray.addEventListener('dragend', sync);

  tray.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-remove]');
    if (!btn) return;
    var li = btn.closest('.apg-tray__item');
    if (li) li.remove();
    sync();
  });
})();
