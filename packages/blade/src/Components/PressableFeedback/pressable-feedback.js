(() => {
  const slot = name => `[data-slot="pressable-feedback${name ? `-${name}` : ''}"]`;
  const layerNames = ['highlight', 'ripple', 'hold-confirm', 'progress-feedback'];
  const layerSelector = layerNames.map(slot).join(',');
  const activator = 'button, a[href], [role="button"], [role="link"], ' + slot();
  const pressed = new Map();
  const layers = new WeakMap();
  const inactive = root => !root.isConnected || root.matches(':disabled, [aria-disabled="true"], [data-disabled="true"]');
  const disabled = (root, layer) => !layer.isConnected || inactive(root)
    || layer.dataset.disabled === 'true';
  const active = (root, name) => [...root.children].filter(layer => layer.matches(slot(name)) && !disabled(root, layer));
  const reduced = root => root.closest('[data-reduce-motion="true"]') || matchMedia('(prefers-reduced-motion: reduce)').matches;
  const fire = (layer, type) => layer.dispatchEvent(new CustomEvent(type, {bubbles: true}));

  function rootFor(target) {
    const root = target?.closest?.(activator);
    return root && (root.matches(slot()) || [...root.children].some(el => el.matches(layerSelector))) ? root : null;
  }

  function timing(layer, property, fallback) {
    const raw = getComputedStyle(layer).getPropertyValue(`--jds-pressable-feedback-${property}`).trim();
    const number = Number.parseFloat(raw);
    return Number.isFinite(number) ? Math.max(0, number * (raw.endsWith('s') && !raw.endsWith('ms') ? 1000 : 1)) : fallback;
  }

  function layerState(layer) {
    if (!layers.has(layer)) layers.set(layer, {});
    return layers.get(layer);
  }

  function startHold(root, layer) {
    if (layer.dataset.complete === 'true' || layer.dataset.holding === 'true') return;
    const state = layerState(layer);
    layer.dataset.holding = 'true';
    state.done = setTimeout(() => {
      delete layer.dataset.holding;
      if (disabled(root, layer)) return;
      layer.dataset.complete = 'true';
      fire(layer, 'holdconfirm');
    }, timing(layer, 'hold-confirm-duration', 2000));
  }

  function endHold(layer) {
    clearTimeout(layerState(layer).done);
    delete layer.dataset.holding;
    if (layer.dataset.resetOnComplete !== 'false') delete layer.dataset.complete;
  }

  function startProgress(root, layer) {
    const state = layerState(layer);
    if (state.resetting || layer.dataset.progressing === 'true' || layer.dataset.complete === 'true') return;
    layer.dataset.progressing = 'true';
    state.done = setTimeout(() => {
      delete layer.dataset.progressing;
      if (disabled(root, layer)) return;
      layer.dataset.complete = 'true';
      fire(layer, 'progresscomplete');
      if (layer.dataset.autoReset === 'false') return;
      state.reset = setTimeout(() => {
        delete layer.dataset.complete;
        state.resetting = true;
        state.release = setTimeout(() => {
          state.resetting = false;
          if (!disabled(root, layer)) fire(layer, 'progressreset');
        }, reduced(root) ? 0 : timing(layer, 'progress-feedback-release-duration', 300));
      }, Number(layer.dataset.resetDelay));
    }, timing(layer, 'progress-feedback-duration', 2000));
  }

  function startRipple(layer, point) {
    const state = layerState(layer);
    clearTimeout(state.release);
    clearTimeout(state.clear);
    const rect = layer.getBoundingClientRect();
    const computed = getComputedStyle(layer);
    const width = parseFloat(computed.width) || rect.width;
    const height = parseFloat(computed.height) || rect.height;
    const diameter = Math.max(1, Math.floor(Math.max(width, height) * .2));
    const centerX = (width - diameter) / 2;
    const centerY = (height - diameter) / 2;
    const geometry = {
      x: `${point && rect.width ? (point.clientX - rect.left) * width / rect.width : centerX}px`,
      y: `${point && rect.height ? (point.clientY - rect.top) * height / rect.height : centerY}px`,
      'center-x': `${centerX}px`,
      'center-y': `${centerY}px`,
      'origin-size': `${diameter}px`,
      // Extend past the surface diagonal so the transparent rim clears its corners.
      scale: (Math.hypot(width, height) + 87) / diameter,
    };
    for (const [key, value] of Object.entries(geometry)) layer.style.setProperty(`--jds-pressable-feedback-ripple-${key}`, value);
    layer.dataset.rippleStart = 'true';
    delete layer.dataset.rippling;
    delete layer.dataset.rippleReleasing;
    void layer.offsetWidth; // Start each press from its own origin and initial scale.
    delete layer.dataset.rippleStart;
    layer.dataset.rippling = 'true';
    state.started = performance.now();
  }

  function endRipple(layer) {
    const state = layerState(layer);
    if (!state.started) return;
    const wait = Math.max(0, timing(layer, 'ripple-minimum-press-duration', 225) - (performance.now() - state.started));
    clearTimeout(state.release);
    state.release = setTimeout(() => {
      layer.dataset.rippleReleasing = 'true';
      delete layer.dataset.rippling;
      state.clear = setTimeout(() => { delete layer.dataset.rippleReleasing; }, 375);
    }, wait);
  }

  function begin(root, source, point) {
    if (pressed.has(root)) return;
    const hold = active(root, 'hold-confirm');
    const ripple = active(root, 'ripple');
    pressed.set(root, {source, hold, ripple});
    root.dataset.pressed = 'true';
    hold.forEach(layer => startHold(root, layer));
    ripple.forEach(layer => startRipple(layer, point));
  }

  function end(root) {
    const press = pressed.get(root);
    if (!press) return;
    pressed.delete(root);
    delete root.dataset.pressed;
    press.hold.forEach(endHold);
    press.ripple.forEach(endRipple);
  }

  document.addEventListener('pointerdown', event => {
    const root = rootFor(event.target);
    if (root && !inactive(root) && event.isPrimary && event.button === 0) begin(root, event.pointerId, event);
  });

  function finishPointer(event) {
    for (const [root, press] of pressed) if (press.source === event.pointerId) end(root);
  }

  document.addEventListener('pointerup', finishPointer, true);
  document.addEventListener('pointercancel', finishPointer, true);
  document.addEventListener('pointermove', event => {
    for (const [root, press] of pressed) {
      if (press.source !== event.pointerId) continue;
      const rect = root.getBoundingClientRect();
      if (inactive(root)
        || event.clientX < rect.left || event.clientX > rect.right
        || event.clientY < rect.top || event.clientY > rect.bottom) end(root);
    }
  }, {passive: true});
  document.addEventListener('contextmenu', event => {
    const root = rootFor(event.target);
    if (root && pressed.has(root) && active(root, 'hold-confirm').length) event.preventDefault();
  });

  document.addEventListener('keydown', event => {
    const root = rootFor(event.target);
    if (root !== event.target || inactive(root)) return;
    const custom = root.dataset.customButton === 'true';
    if (event.key !== 'Enter' && (event.key !== ' ' || root.matches('a[href]'))) return;
    const hold = active(root, 'hold-confirm').length > 0;
    if (hold || custom) event.preventDefault();
    if (event.repeat) return;
    begin(root, event.key);
    if (!hold && custom && event.key === 'Enter') root.click();
  });

  document.addEventListener('keyup', event => {
    const root = rootFor(event.target);
    const press = pressed.get(root);
    if (!press || press.source !== event.key) return;
    end(root);
    if (press.hold.length) event.preventDefault();
    else if (root.dataset.customButton === 'true' && event.key === ' ' && !inactive(root)) {
      event.preventDefault();
      root.click();
    }
  });

  document.addEventListener('focusout', event => {
    const root = rootFor(event.target);
    if (root === event.target && typeof pressed.get(root)?.source === 'string') end(root);
  });
  window.addEventListener('blur', () => { for (const root of pressed.keys()) end(root); });

  document.addEventListener('click', event => {
    const root = rootFor(event.target);
    if (!root) return;
    if (inactive(root) || active(root, 'hold-confirm').length) {
      event.preventDefault();
      event.stopImmediatePropagation();
      return;
    }
    if (!event.defaultPrevented) active(root, 'progress-feedback').forEach(layer => startProgress(root, layer));
  }, true);
})();
