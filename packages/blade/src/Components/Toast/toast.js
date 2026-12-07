(() => {
  const provider = '[data-slot="toast-region"]';
  const toastSlot = '[data-slot="toast"]';
  const variants = ['default', 'accent', 'success', 'warning', 'danger'];
  const modifiers = ['altKey', 'ctrlKey', 'shiftKey', 'metaKey'];
  const states = new WeakMap();
  const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
  let sequence = 0;

  function number(value, fallback, max = Infinity) {
    const parsed = Number(value);
    return Number.isFinite(parsed) && parsed >= 0 ? Math.min(parsed, max) : fallback;
  }

  function getRegion(id, placement) {
    const region = id ? document.getElementById(id)
      : placement ? [...document.querySelectorAll(provider)].find(node => node.dataset.placement === placement)
      : document.querySelector(provider);
    return region?.matches(provider) ? region : null;
  }

  function orderRegions() {
    // Fixed providers form separate stacking contexts. Order them by their newest active card.
    const regions = [...document.querySelectorAll(provider)].map(region => [
      region, states.get(region)?.entries.find(entry => !entry.exiting)?.order ?? 0,
    ]).sort((a, b) => a[1] - b[1]);
    let rank = 0;
    for (const [region, order] of regions) {
      if (order) region.style.setProperty('--jds-toast-region-order', String(++rank));
      else region.style.removeProperty('--jds-toast-region-order');
    }
  }

  function init(region) {
    if (states.has(region)) return states.get(region);
    const {gap, maxVisibleToasts, scaleFactor, toastWidth, forceExpanded, hotkey} = region.dataset;
    const width = /^\d+(?:\.\d+)?$/.test(toastWidth) ? toastWidth + 'px' : toastWidth;
    let keys;
    try { keys = JSON.parse(hotkey); } catch { keys = null; }
    const state = {
      region, entries: [], gap: number(gap, 12), limit: Math.max(1, Math.floor(number(maxVisibleToasts, 3))),
      scale: number(scaleFactor, 0.05, 1), force: forceExpanded === 'true',
      hover: false, focus: false, paused: false,
      hotkey: Array.isArray(keys) ? keys : ['altKey', 'KeyT'],
      observer: new ResizeObserver(() => layout(state)),
    };
    region.style.setProperty('--gap', state.gap + 'px');
    if (CSS.supports('width', width)) region.style.setProperty('--toast-width', width);
    states.set(region, state);
    const hover = (event, value) => {
      if (event.pointerType === 'touch') return;
      state.hover = value;
      sync(state);
    };
    region.addEventListener('pointerenter', event => hover(event, true));
    region.addEventListener('pointerleave', event => hover(event, false));
    region.addEventListener('focusin', event => {
      if (!region.contains(event.relatedTarget) && event.relatedTarget instanceof HTMLElement) state.returnTo = event.relatedTarget;
      state.focus = true;
      sync(state);
    });
    region.addEventListener('focusout', event => {
      if (region.contains(event.relatedTarget)) return;
      state.focus = false;
      sync(state);
    });
    return state;
  }

  function setFlag(element, name, value) {
    if (value) element.setAttribute('data-' + name, 'true');
    else element.removeAttribute('data-' + name);
  }

  // Measure the content rows independently of the forced height used in collapsed stacks.
  function naturalHeight(element) {
    const style = getComputedStyle(element);
    const rows = new Map();
    for (const child of element.children) {
      if (child.hidden || getComputedStyle(child).position === 'absolute') continue;
      const row = getComputedStyle(child).gridRowStart;
      rows.set(row, Math.max(rows.get(row) ?? 0, child.offsetHeight));
    }
    return [...rows.values()].reduce((sum, height) => sum + height, 0)
      + Math.max(0, rows.size - 1) * (parseFloat(style.rowGap) || 0)
      + parseFloat(style.paddingBlockStart) + parseFloat(style.paddingBlockEnd)
      + parseFloat(style.borderBlockStartWidth) + parseFloat(style.borderBlockEndWidth);
  }

  function layout(state) {
    const active = state.entries.filter(entry => !entry.exiting);
    const expanded = active.length > 1 && (state.force || state.hover || state.focus);
    setFlag(state.region, 'expanded', expanded);
    const heights = active.map(entry => naturalHeight(entry.element));
    let offset = 0;
    active.forEach(({element}, index) => {
      const hidden = index >= state.limit;
      const collapsed = index > 0 && !expanded;
      element.dataset.index = index;
      element.inert = hidden || collapsed;
      if (element.inert) element.setAttribute('aria-hidden', 'true');
      else element.removeAttribute('aria-hidden');
      setFlag(element, 'frontmost', index === 0);
      setFlag(element, 'expanded', expanded);
      setFlag(element, 'hidden', hidden);
      element.style.setProperty('--front-height', heights[0] + 'px');
      element.style.setProperty('--toast-height', heights[index] + 'px');
      element.style.setProperty('--offset-collapsed', (index * state.gap) + 'px');
      element.style.setProperty('--offset-expanded', offset + 'px');
      element.style.setProperty('--scale-collapsed', Math.max(0, 1 - index * state.scale));
      element.style.zIndex = active.length - index;
      offset += heights[index] + state.gap;
    });
  }

  function pause(entry) {
    if (entry.timer == null) return;
    clearTimeout(entry.timer);
    entry.timer = null;
    entry.remaining = Math.max(0, entry.due - performance.now());
  }

  function sync(state) {
    const paused = state.hover || state.focus || state.paused || document.hidden;
    for (const entry of state.entries) {
      if (paused) pause(entry);
      else if (!entry.exiting && entry.remaining != null && entry.timer == null) {
        entry.due = performance.now() + entry.remaining;
        entry.timer = setTimeout(() => close(entry.id, 'timeout', state), entry.remaining);
      }
    }
    layout(state);
  }

  function announce(state, element) {
    const announcer = state.region.querySelector('[data-toast-announcer]');
    const message = ['title', 'description'].map(part => element.querySelector('[data-slot="toast-' + part + '"]')?.textContent.trim()).filter(Boolean).join('. ');
    if (!announcer || !message) return;
    announcer.textContent = '';
    cancelAnimationFrame(state.announcement);
    state.announcement = requestAnimationFrame(() => { announcer.textContent = message; });
  }

  function render(state, entry, options) {
    const {element, custom, id} = entry;
    const variant = variants.includes(options.variant) ? options.variant : variants.find(key => element.classList.contains('jds-toast--' + key)) ?? 'default';
    for (const key of variants) element.classList.toggle('jds-toast--' + key, variant === key);
    for (const part of ['title', 'description']) {
      const slot = element.querySelector('[data-slot="toast-' + part + '"]');
      if (!slot) continue;
      if (Object.hasOwn(options, part)) slot.textContent = options[part] ?? '';
      slot.hidden = !slot.textContent.trim();
      if (!slot.hidden) {
        slot.id ||= id + '-' + part;
        element.setAttribute(part === 'title' ? 'aria-labelledby' : 'aria-describedby', slot.id);
      } else {
        element.removeAttribute(part === 'title' ? 'aria-labelledby' : 'aria-describedby');
      }
    }
    const indicator = element.querySelector('[data-slot="toast-indicator"]');
    if (indicator && (!custom || Object.hasOwn(options, 'indicator') || options.isLoading || entry.loading)) {
      const icon = options.isLoading ? 'loading' : options.indicator || (variant === 'accent' ? 'default' : variant);
      const icons = [...state.region.querySelectorAll('template[data-toast-icon]')];
      const template = icons.find(node => node.dataset.toastIcon === icon) ?? icons.find(node => node.dataset.toastIcon === 'default');
      indicator.hidden = options.indicator === null;
      const original = custom && !options.isLoading && !Object.hasOwn(options, 'indicator') ? entry.originalIndicator : null;
      indicator.replaceChildren(original?.cloneNode(true) || template?.content.cloneNode(true) || '');
      setFlag(indicator, 'swapped', entry.loading && !options.isLoading);
    }
    entry.loading = options.isLoading === true;
    const action = element.querySelector('[data-slot="toast-action-button"]');
    if (action && (!custom || Object.hasOwn(options, 'action'))) {
      action.textContent = options.action?.label ?? '';
      action.hidden = !action.textContent.trim();
      const actionVariant = options.action?.variant ?? 'primary';
      for (const key of ['primary', 'secondary', 'tertiary', 'danger', 'danger-soft', 'ghost', 'outline']) {
        action.classList.toggle('jds-button--' + key, key === actionVariant);
      }
    }
  }

  function show(title, options = {}) {
    if (typeof title !== 'object' || title === null) options = {...options, title};
    else options = {...title};
    const region = getRegion(options.provider, options.placement);
    if (!region) return null;
    const state = init(region);
    const custom = options.template ? document.getElementById(options.template) : null;
    const template = custom ?? region.querySelector('template[data-toast-default]');
    const element = template instanceof HTMLTemplateElement ? template.content.querySelector(toastSlot)?.cloneNode(true) : null;
    if (!element) return null;
    const order = ++sequence;
    const id = 'jds-toast-' + order;
    const timeout = number(options.timeout ?? 4000, 4000);
    const entry = {id, order, element, custom: Boolean(custom), options, remaining: timeout || null, opener: document.activeElement};
    if (custom) {
      const indicator = element.querySelector('[data-slot="toast-indicator"]');
      if (indicator) {
        entry.originalIndicator = document.createDocumentFragment();
        entry.originalIndicator.append(...[...indicator.childNodes].map(node => node.cloneNode(true)));
      }
    }
    element.dataset.toastId = id;
    element.dataset.placement = region.dataset.placement;
    element.classList.add('jds-toast--' + region.dataset.placement.replace(' ', '-'));
    render(state, entry, options);
    state.entries.unshift(entry);
    orderRegions();
    region.hidden = false;
    setFlag(element, 'entering', !reducedMotion.matches);
    region.insertBefore(element, state.entries[1]?.element ?? null);
    for (const child of element.children) state.observer.observe(child);
    sync(state);
    // Commit the off-screen pose before starting the 350ms entrance.
    element.getBoundingClientRect();
    element.removeAttribute('data-entering');
    announce(state, element);
    return id;
  }

  function find(id) {
    for (const region of document.querySelectorAll(provider)) {
      const state = states.get(region);
      if (state?.entries.some(entry => entry.id === id)) return state;
    }
  }

  function close(id, reason = 'programmatic', state = find(id)) {
    const entry = state?.entries.find(entry => entry.id === id);
    if (!entry || entry.exiting) return false;
    const {element} = entry;
    const hadFocus = element.contains(document.activeElement) || document.activeElement === state.region;
    pause(entry);
    entry.exiting = true;
    orderRegions();
    setFlag(element, 'exiting', true);
    element.style.zIndex = 0;
    const next = state.entries.find(item => !item.exiting);
    sync(state);
    if (hadFocus && next) {
      next.element.focus({preventScroll: true});
    } else if (hadFocus) {
      const restore = state.returnTo?.isConnected ? state.returnTo : entry.opener;
      restore?.focus({preventScroll: true});
    }
    element.setAttribute('aria-hidden', 'true');
    for (const node of element.querySelectorAll('button, a[href], [tabindex]')) node.tabIndex = -1;
    const remove = () => {
      for (const child of element.children) state.observer.unobserve(child);
      state.entries.splice(state.entries.indexOf(entry), 1);
      element.remove();
      state.region.hidden = !state.entries.length;
      if (state.region.hidden) {
        state.hover = state.focus = false;
        state.returnTo = null;
      }
      sync(state);
    };
    if (reducedMotion.matches) remove(); else setTimeout(remove, 300);
    state.region.dispatchEvent(new CustomEvent('jds:toast-close', {bubbles: true, detail: {id, reason}}));
    entry.options.onClose?.({id, reason});
    return true;
  }

  function update(id, title, patch = {}) {
    if (typeof title !== 'object' || title === null) patch = {...patch, title};
    else patch = title;
    const state = find(id);
    const entry = state?.entries.find(item => item.id === id && !item.exiting);
    if (!entry) return false;
    if (Object.hasOwn(patch, 'timeout')) {
      pause(entry);
      entry.remaining = number(patch.timeout, 4000) || null;
    }
    Object.assign(entry.options, patch);
    render(state, entry, entry.options);
    sync(state);
    announce(state, entry.element);
    return true;
  }

  function withVariant(variant) {
    return (title, options = {}) => typeof title === 'object' && title !== null
      ? show({...title, variant}) : show(title, {...options, variant});
  }

  window.JdsToast = Object.assign(show, {
    info: withVariant('accent'), success: withVariant('success'), warning: withVariant('warning'), danger: withVariant('danger'),
    close, update,
    closeAll(providerId) {
      const state = states.get(getRegion(providerId));
      for (const entry of [...(state?.entries ?? [])]) close(entry.id, 'programmatic', state);
    },
    pauseAll(providerId) {
      const region = getRegion(providerId);
      if (!region) return;
      const state = init(region);
      state.paused = true;
      sync(state);
    },
    resumeAll(providerId) {
      const state = states.get(getRegion(providerId));
      if (!state) return;
      state.paused = false;
      sync(state);
    },
    promise(promise, {loading, success, error, ...options}) {
      const id = show(loading, {...options, isLoading: true, timeout: 0});
      const settle = (value, variant, result) => {
        const content = typeof value === 'function' ? value(result) : value;
        update(id, {...(typeof content === 'object' && content ? content : {title: content}),
          variant, isLoading: false, timeout: options.timeout ?? 4000});
      };
      Promise.resolve(promise).then(result => settle(success, 'success', result), cause => settle(error, 'danger', cause));
      return id;
    },
  });

  document.addEventListener('visibilitychange', () => {
    for (const region of document.querySelectorAll(provider)) {
      const state = states.get(region);
      if (state) sync(state);
    }
  });
  document.addEventListener('click', event => {
    const trigger = event.target.closest?.('[data-toast-show]');
    if (trigger && !event.defaultPrevented) {
      let options = {};
      try { options = JSON.parse(trigger.dataset.toastOptions ?? '{}') ?? {}; } catch { return; }
      show(trigger.dataset.toastShow, options);
      return;
    }
    const control = event.target.closest?.('[data-slot="toast-close"], [data-slot="toast-action-button"], [data-toast-dismiss]');
    const element = control?.closest(toastSlot);
    if (!element || element.dataset.exiting === 'true') return;
    const state = states.get(element.closest(provider));
    const entry = state?.entries.find(item => item.element === element);
    if (!entry) return;
    if (control.matches('[data-slot="toast-close"], [data-toast-dismiss]')) close(entry.id, 'dismiss', state);
    else {
      entry.options.action?.onPress?.(entry.id, event);
      if (entry.options.action?.dismiss) close(entry.id, 'action', state);
    }
  });
  document.addEventListener('keydown', event => {
    if (event.defaultPrevented) return;
    const current = event.target.closest?.(provider);
    if (event.key === 'Escape' && current) {
      const state = states.get(current);
      if (!state) return;
      event.preventDefault();
      const restore = state.returnTo?.isConnected ? state.returnTo : state.entries[0]?.opener;
      restore?.focus({preventScroll: true});
      if (current.contains(document.activeElement)) document.activeElement.blur();
      return;
    }
    for (const region of document.querySelectorAll(provider)) {
      const state = states.get(region);
      if (!state?.entries.some(entry => !entry.exiting) || !state.hotkey.length) continue;
      if (!modifiers.every(key => event[key] === state.hotkey.includes(key))
        || !state.hotkey.every(key => modifiers.includes(key) || key === event.code)) continue;
      event.preventDefault();
      region.focus({preventScroll: true});
      break;
    }
  });
})();
