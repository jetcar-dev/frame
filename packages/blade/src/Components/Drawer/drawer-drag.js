(() => {
  let drag;

  function reset() {
    if (!drag) return;
    const {panel, pointerId} = drag;
    drag = null;
    panel.removeAttribute('data-dragging');
    panel.style.removeProperty('--jds-drag');
    if (panel.hasPointerCapture(pointerId)) panel.releasePointerCapture(pointerId);
  }

  document.addEventListener('pointerdown', (event) => {
    if (!event.isPrimary || event.button !== 0) return;
    const panel = event.target.closest?.('.jds-drawer__dialog');
    const shell = event.target.closest?.('dialog[data-overlay-shell][open]');
    if (!shell || !panel || panel.closest('dialog') !== shell || shell.dataset.dismissable !== 'true'
      || event.target.closest('input, textarea, button, select, a, [contenteditable], .jds-drawer__body')) return;
    const positioner = panel.closest('[data-overlay-positioner]');
    if (!positioner || positioner.matches('[data-entering], [data-exiting]')) return;

    reset();
    const {placement} = positioner.dataset;
    const vertical = placement === 'top' || placement === 'bottom';
    drag = {panel, root: shell.parentElement, pointerId: event.pointerId, vertical,
      start: vertical ? event.clientY : event.clientX, time: event.timeStamp,
      direction: placement === 'top' || placement === 'left' ? -1 : 1, distance: 0};
    panel.setPointerCapture(event.pointerId);
  });

  document.addEventListener('pointermove', (event) => {
    if (drag?.pointerId !== event.pointerId) return;
    const current = drag.vertical ? event.clientY : event.clientX;
    drag.distance = Math.max(0, (current - drag.start) * drag.direction);
    if (drag.distance < 4 && !drag.panel.hasAttribute('data-dragging')) return;
    drag.panel.dataset.dragging = 'true';
    const offset = drag.distance * drag.direction + 'px';
    drag.panel.style.setProperty('--jds-drag', drag.vertical ? '0 ' + offset : offset + ' 0');
  });

  function endPointer(event) {
    if (drag?.pointerId !== event.pointerId) return;
    const {panel, root, vertical, distance, time} = drag;
    const size = vertical ? panel.offsetHeight : panel.offsetWidth;
    const speed = distance / Math.max(1, event.timeStamp - time);
    if (event.type === 'pointerup' && (distance > size * .3 || (distance > 12 && speed > .5))) {
      root.dispatchEvent(new Event('jds:drawer-request-close', {bubbles: true}));
    }
    reset();
  }

  for (const type of ['pointerup', 'pointercancel', 'lostpointercapture']) {
    document.addEventListener(type, endPointer);
  }
  document.addEventListener('jds:overlay-before-close', (event) => {
    if (event.target === drag?.root) reset();
  });
  // Native dialog.close() also ends an active gesture.
  document.addEventListener('close', (event) => {
    if (event.target === drag?.panel.closest('dialog')) reset();
  }, true);
})();
