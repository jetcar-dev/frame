(() => {
  const roots = '[data-jds-overlay="sheet"]';
  const controls = 'button, a[href], input, textarea, select, [contenteditable]';
  const states = new WeakMap();
  const clamp = (value, low, high) => Math.max(low, Math.min(high, value));
  let gesture;
  let touchCandidate;

  function parts(root) {
    if (states.has(root)) return states.get(root);
    const shell = root.querySelector(':scope > [data-slot="sheet-overlay"]');
    const backdrop = shell?.querySelector(':scope > [data-slot="sheet-backdrop"]');
    const content = backdrop?.querySelector(':scope > [data-slot="sheet-content"]');
    if (!content) return;
    const placement = content.dataset.placement;
    const axis = placement === 'left' || placement === 'right' ? 'x' : 'y';
    const direction = placement === 'top' || placement === 'left' ? -1 : 1;
    const specs = JSON.parse(shell.dataset.sheetDetents || '[]');
    const body = content.querySelector(':scope > [data-slot="sheet-dialog"] > [data-slot="sheet-body"]');
    const state = {root, shell, backdrop, content, body, axis, direction, specs, sizes: [], point: 0, visible: 0};
    state.resize = new ResizeObserver(() => {
      if (!state.shell.open || gesture?.state === state) return;
      measure(state);
      paint(state, state.sizes[state.point]);
    });
    Object.defineProperty(root, 'snapPoint', {
      configurable: true,
      get: () => state.point,
      set: value => {
        if (!shell.open || !Number.isInteger(value)) return;
        snap(state, clamp(value, 0, state.sizes.length - 1));
      },
    });
    states.set(root, state);
    return state;
  }

  function measure(state) {
    const {content, specs, axis, backdrop} = state;
    const property = axis === 'x' ? 'width' : 'height';
    const total = axis === 'x' ? content.offsetWidth : content.offsetHeight;
    state.total = total;
    if (!specs.length) {
      state.sizes = [total];
      return;
    }
    const ruler = document.createElement('div');
    ruler.style.cssText = 'position:absolute;visibility:hidden;pointer-events:none;';
    backdrop.append(ruler);
    const sizes = specs.map(value => {
      if (typeof value === 'number') return value;
      if (/^\d+(\.\d+)?%$/.test(value)) return total * parseFloat(value) / 100;
      ruler.style[property] = '0px';
      if (CSS.supports(property, value)) ruler.style[property] = value;
      return ruler.getBoundingClientRect()[property];
    }).filter(value => value > 0 && value < total);
    ruler.remove();
    state.sizes = [...new Set(sizes)].sort((a, b) => a - b).concat(total);
    state.point = Math.min(state.point, state.sizes.length - 1);
  }

  function paint(state, reveal) {
    const {axis, direction, content, backdrop, sizes, total} = state;
    state.visible = reveal;
    content.style.setProperty('--jds-sheet-' + axis, (total - reveal) * direction + 'px');
    content.toggleAttribute('data-expanded', reveal >= total - 1);
    const fadingFrom = sizes.length > 1 ? sizes.at(-2) : 0;
    backdrop.style.setProperty('--jds-sheet-scrim', sizes.length > 1
      ? String(clamp((reveal - fadingFrom) / Math.max(1, total - fadingFrom), 0, 1))
      : String(clamp(reveal / Math.max(1, total), 0, 1)));
  }

  function snap(state, index) {
    const changed = state.point !== index;
    state.point = index;
    state.content.dataset.snapPoint = String(index);
    paint(state, state.sizes[index]);
    if (changed) state.root.dispatchEvent(new CustomEvent('jds:sheet-snap-change', {
      bubbles: true, detail: {index, size: state.sizes[index], expanded: index === state.sizes.length - 1},
    }));
  }

  document.addEventListener('jds:sheet-prepare', event => {
    const state = parts(event.target);
    if (!state) return;
    if (state.body) state.body.scrollTop = 0;
    measure(state);
    state.point = 0;
    state.content.setAttribute('data-handle-dragging', '');
    snap(state, 0);
    // Commit the opening detent before enabling snap transitions.
    state.content.getBoundingClientRect();
    state.content.removeAttribute('data-handle-dragging');
    state.resize.observe(state.content);
  });

  document.addEventListener('jds:sheet-settled', event => {
    if (event.detail.open) return;
    const state = states.get(event.target);
    state?.resize.disconnect();
    if (gesture && gesture.state === state) endDrag(false);
  });

  document.addEventListener('pointerdown', event => {
    if (gesture || !event.isPrimary || event.button !== 0) return;
    const root = event.target.closest?.(roots);
    const state = root && parts(root);
    if (!state?.shell.open || !state.content.contains(event.target)
      || state.content.matches('[data-entering], [data-exiting], [data-has-descendants]')
      || event.target.closest(controls)) return;
    const handle = event.target.closest('[data-slot="sheet-handle"]');
    if (!handle && (event.pointerType !== 'touch' || state.content.hasAttribute('data-expanded'))) return;
    const coordinate = state.axis === 'x' ? event.clientX : event.clientY;
    gesture = {state, handle, pointerId: event.pointerId, start: coordinate, origin: state.visible, time: event.timeStamp, moved: false};
    (handle ?? state.content).setPointerCapture(event.pointerId);
  });

  document.addEventListener('pointermove', event => {
    if (event.pointerId !== gesture?.pointerId) return;
    const {state} = gesture;
    const coordinate = state.axis === 'x' ? event.clientX : event.clientY;
    dragTo(coordinate);
  });

  function dragTo(coordinate) {
    const {state, handle, start, origin} = gesture;
    const distance = (coordinate - start) * state.direction;
    if (!gesture.moved && Math.abs(distance) < 4) return;
    gesture.moved = true;
    state.content.setAttribute('data-handle-dragging', '');
    handle?.setAttribute('data-dragging', '');
    const min = state.shell.dataset.dismissable === 'true' ? 0 : state.sizes[0];
    paint(state, clamp(origin - distance, min, state.total));
  }

  document.addEventListener('touchstart', event => {
    if (gesture || event.touches.length !== 1 || event.target.closest(controls + ', [data-slot="sheet-handle"]')) return;
    const root = event.target.closest(roots);
    const state = root && states.get(root);
    if (!state?.shell.open || !state.content.contains(event.target)
      || !state.content.hasAttribute('data-expanded')
      || state.content.matches('[data-entering], [data-exiting], [data-has-descendants]')) return;
    if (state.shell.dataset.dismissable !== 'true' && state.sizes.length === 1) return;
    const touch = event.changedTouches[0];
    const scroller = event.target.closest('[data-slot="sheet-body"]');
    if (scroller && state.axis === 'y') {
      const atEdge = state.direction > 0
        ? scroller.scrollTop < 1
        : scroller.scrollHeight - scroller.clientHeight - scroller.scrollTop < 1;
      if (!atEdge) return;
    }
    touchCandidate = {state, id: touch.identifier, x: touch.clientX, y: touch.clientY, time: event.timeStamp};
  }, {passive: true});

  document.addEventListener('touchmove', event => {
    if (gesture?.handle && event.target.closest('[data-slot="sheet-handle"]') === gesture.handle) {
      // Keep this drag from starting native scrolling that consumes the next tap.
      if (event.cancelable) event.preventDefault();
      return;
    }
    if (!touchCandidate) return;
    const {state, id, x, y, time} = touchCandidate;
    const touch = [...event.changedTouches].find(point => point.identifier === id);
    if (!touch) return;
    const vertical = state.axis === 'y';
    const coordinate = vertical ? touch.clientY : touch.clientX;
    const start = vertical ? y : x;
    if (!gesture) {
      const distance = (coordinate - start) * state.direction;
      const cross = vertical ? touch.clientX - x : touch.clientY - y;
      if (Math.abs(distance) < 4 && Math.abs(cross) < 4) return;
      if (!event.cancelable || distance < 4 || distance < Math.abs(cross) || !state.shell.open) {
        touchCandidate = null;
        return;
      }
      gesture = {state, start, origin: state.visible, time, moved: false};
    }
    if (event.cancelable) event.preventDefault();
    dragTo(coordinate);
  }, {passive: false});

  for (const type of ['touchend', 'touchcancel']) {
    document.addEventListener(type, event => {
      if (!touchCandidate || ![...event.changedTouches].some(point => point.identifier === touchCandidate.id)) return;
      if (gesture && gesture.pointerId === undefined) endDrag(type === 'touchend', event.timeStamp);
      touchCandidate = null;
    }, {passive: true});
  }

  function endDrag(released, time = 0) {
    const {state, handle, moved, origin} = gesture;
    const elapsed = Math.max(20, time - gesture.time);
    gesture = null;
    state.content.removeAttribute('data-handle-dragging');
    handle?.removeAttribute('data-dragging');
    if (!moved || !released || !state.shell.open) {
      snap(state, state.point);
      return;
    }
    const delta = state.visible - origin;
    const velocity = delta / elapsed;
    const projected = clamp(state.visible + velocity * 140, 0, state.total);
    const candidates = state.shell.dataset.dismissable === 'true' ? [0, ...state.sizes] : state.sizes;
    const nearest = candidates.reduce((best, size) => Math.abs(projected - size) < Math.abs(projected - best) ? size : best);
    if (nearest === 0) {
      state.root.dispatchEvent(new CustomEvent('jds:sheet-request-close', {bubbles: true}));
      if (!state.content.hasAttribute('data-exiting')) snap(state, state.point);
      return;
    }
    snap(state, state.sizes.indexOf(nearest));
  }
  for (const type of ['pointerup', 'pointercancel', 'lostpointercapture']) {
    document.addEventListener(type, event => {
      if (event.pointerId === gesture?.pointerId) endDrag(type === 'pointerup', event.timeStamp);
    });
  }

  document.addEventListener('focusin', event => {
    const root = event.target.closest?.(roots);
    const state = root && states.get(root);
    if (!state?.shell.open || !state.specs.length || state.content.hasAttribute('data-expanded')
      || !state.content.contains(event.target) || !event.target.matches(controls)) return;
    const bounds = event.target.getBoundingClientRect();
    const viewport = state.backdrop.getBoundingClientRect();
    if (bounds.bottom > viewport.bottom || bounds.top < viewport.top || bounds.left < viewport.left || bounds.right > viewport.right) {
      snap(state, state.sizes.length - 1);
    }
  });
})();
