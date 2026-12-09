(() => {
  const rootSlot = '[data-slot="tooltip-root"]';
  const contentSlot = '[data-slot="tooltip"]';
  const states = new WeakMap();
  const opposite = {top: 'bottom', bottom: 'top', left: 'right', right: 'left'};
  const clamp = (value, min, max) => Math.max(min, Math.min(value, max));
  let active, pending, warmUntil = 0, frame = 0;

  function stateFor(root) {
    if (!root) return;
    if (states.has(root)) return states.get(root);
    const content = root.querySelector(':scope > ' + contentSlot);
    const trigger = root.querySelector(':scope > [data-slot="tooltip-trigger"]')
      ?? [...root.children].find(element => element !== content && !element.matches('script, style, template'));
    if (!content || !trigger) return;
    const state = {root, trigger, content, arrow: content.querySelector('[data-slot="tooltip-arrow"]'), open: false, revision: 0};
    states.set(root, state);
    return state;
  }

  function disabled({root, trigger}) {
    return root.dataset.disabled === 'true' || trigger.matches(':disabled, [aria-disabled="true"]');
  }

  function delay(state, opening) {
    const explicit = opening ? state.root.dataset.delay : state.root.dataset.closeDelay;
    if (explicit !== undefined && Number.isFinite(Number(explicit))) return Math.max(0, Number(explicit));
    const property = opening ? '--jds-tooltip-delay' : '--jds-tooltip-close-delay';
    const css = getComputedStyle(state.trigger).getPropertyValue(property).trim();
    const match = /^([\d.]+)(ms|s)$/.exec(css);
    return match && Number.isFinite(Number(match[1])) ? Number(match[1]) * (match[2] === 's' ? 1000 : 1) : opening ? 1500 : 500;
  }

  function position({trigger, content, arrow}, anchor, viewport) {
    const padding = Math.max(0, Number(content.dataset.containerPadding) || 0);
    const left = viewport.offsetLeft + padding, top = viewport.offsetTop + padding;
    const right = viewport.offsetLeft + viewport.width - padding, bottom = viewport.offsetTop + viewport.height - padding;
    content.style.setProperty('--jds-tooltip-available-width', Math.max(1, right - left) + 'px');
    const [preferred, alignment] = content.dataset.preferredPlacement.split(' ');
    const rtl = getComputedStyle(trigger).direction === 'rtl';
    const physical = value => value === 'start' ? (rtl ? 'right' : 'left') : value === 'end' ? (rtl ? 'left' : 'right') : value;
    let side = physical(preferred);
    const vertical = side === 'top' || side === 'bottom';
    const offset = Number(content.dataset.offset) || 0, cross = Number(content.dataset.crossOffset) || 0;
    const space = {top: anchor.top - top, bottom: bottom - anchor.bottom, left: anchor.left - left, right: right - anchor.right};
    const width = content.offsetWidth, height = content.offsetHeight;
    const size = vertical ? height : width;
    if (content.dataset.shouldFlip === 'true' && space[side] < size + offset && space[opposite[side]] > space[side]) side = opposite[side];
    const centerX = anchor.left + anchor.width / 2, centerY = anchor.top + anchor.height / 2;
    const align = physical(alignment);
    const alignedX = align === 'left' ? anchor.left : align === 'right' ? anchor.right - width : centerX - width / 2;
    const alignedY = align === 'top' ? anchor.top : align === 'bottom' ? anchor.bottom - height : centerY - height / 2;
    const x = clamp(vertical ? alignedX + cross : side === 'left' ? anchor.left - width - offset : anchor.right + offset, left, right - width);
    const y = clamp(vertical ? side === 'top' ? anchor.top - height - offset : anchor.bottom + offset : alignedY + cross, top, bottom - height);
    const center = vertical ? centerX - x : centerY - y;
    const halfArrow = arrow ? (vertical ? arrow.offsetWidth : arrow.offsetHeight) / 2 : 0;
    const end = vertical ? width : height;
    const axis = clamp(center, halfArrow, end - halfArrow);
    content.style.left = x + 'px';
    content.style.top = y + 'px';
    content.style.transformOrigin = vertical ? axis + 'px ' + opposite[side] : opposite[side] + ' ' + axis + 'px';
    content.dataset.placement = side;
    if (arrow) {
      arrow.style.left = vertical ? axis + 'px' : '';
      arrow.style.top = vertical ? '' : axis + 'px';
    }
  }

  function place(state) {
    const viewport = window.visualViewport ?? {offsetLeft: 0, offsetTop: 0, width: innerWidth, height: innerHeight};
    const anchor = state.trigger.getBoundingClientRect();
    const geometry = [anchor.x, anchor.y, anchor.width, anchor.height, viewport.width, viewport.height,
      viewport.offsetLeft, viewport.offsetTop, state.content.offsetWidth, state.content.offsetHeight].join(',');
    if (state.geometry === geometry) return;
    state.geometry = geometry;
    position(state, anchor, viewport);
  }

  function follow() {
    frame = 0;
    if (!active) return;
    if (!active.trigger.isConnected || !active.content.matches(':popover-open')
      || !active.trigger.checkVisibility({checkVisibilityCSS: true}) || disabled(active)) {
      setOpen(active, false, true);
      return;
    }
    place(active);
    frame ||= requestAnimationFrame(follow);
  }

  function describe({trigger, content}, open) {
    const before = (trigger.getAttribute('aria-describedby') ?? '').split(/\s+/).filter(id => id && id !== content.id);
    if (open) before.push(content.id);
    if (before.length) trigger.setAttribute('aria-describedby', before.join(' '));
    else trigger.removeAttribute('aria-describedby');
  }

  function clear(state) {
    clearTimeout(state.timer);
    if (pending === state) pending = null;
  }

  function setOpen(state, open, skip = false) {
    const {root, content} = state;
    if (state.open === open || (open && (disabled(state) || !state.trigger.checkVisibility({checkVisibilityCSS: true})))) return;
    clear(state);
    state.open = open;
    const revision = ++state.revision;
    if (open) {
      if (active && active !== state) setOpen(active, false, skip || active.root.dataset.skipAnimation === 'true');
      active = state;
      content.showPopover();
      content.inert = false;
      content.removeAttribute('aria-hidden');
      state.geometry = null;
      place(state);
      frame ||= requestAnimationFrame(follow);
      root.dataset.tooltipOpen = 'true';
    } else {
      if (active === state) active = null;
      warmUntil = performance.now() + Math.max(500, delay(state, false));
      delete root.dataset.tooltipOpen;
      content.inert = true;
      content.setAttribute('aria-hidden', 'true');
    }
    describe(state, open);
    delete content.dataset[open ? 'exiting' : 'entering'];
    const phase = open ? 'entering' : 'exiting';
    if (!skip) content.dataset[phase] = 'true';
    const finish = () => {
      if (state.revision !== revision) return;
      delete content.dataset[phase];
      if (!open && content.matches(':popover-open')) content.hidePopover();
    };
    const motion = skip ? [] : content.getAnimations().filter(animation =>
      animation.animationName?.startsWith('jds-tooltip-') && Number.isFinite(animation.effect?.getComputedTiming().endTime));
    if (motion.length) Promise.allSettled(motion.map(animation => animation.finished)).then(finish);
    else finish();
  }

  function request(state, open, reason, wait = 0) {
    clear(state);
    if ((open && disabled(state)) || state.open === open) return;
    const warm = !!active || performance.now() < warmUntil;
    const run = () => {
      if (pending === state) pending = null;
      if (!state.root.isConnected) return;
      state.root.dispatchEvent(new CustomEvent('jds:tooltip-change', {bubbles: true, detail: {open, reason}}));
      if (state.root.dataset.tooltipControlled !== 'true') setOpen(state, open, warm && state.root.dataset.skipAnimation === 'true');
    };
    if (!wait) run();
    else {
      if (open) {
        if (pending) clear(pending);
        pending = state;
      }
      state.timer = setTimeout(run, wait);
    }
  }

  function targetState(element) {
    return stateFor(element?.closest?.(rootSlot));
  }

  document.addEventListener('pointerover', event => {
    if (event.pointerType === 'touch') return;
    const state = targetState(event.target);
    if (!state) return;
    if (state.content.contains(event.target)) {
      if (state.open) clear(state);
      return;
    }
    if (!state.trigger.contains(event.target) || state.trigger.contains(event.relatedTarget)
      || state.root.dataset.tooltipTrigger === 'focus') return;
    request(state, true, 'hover', active || performance.now() < warmUntil ? 0 : delay(state, true));
  });

  document.addEventListener('pointerout', event => {
    if (event.pointerType === 'touch') return;
    const state = targetState(event.target);
    if (!state || (!state.trigger.contains(event.target) && !state.content.contains(event.target))
      || state.trigger.contains(event.relatedTarget) || state.content.contains(event.relatedTarget)
      || state.trigger.matches(':focus-visible')) return;
    request(state, false, 'hover', delay(state, false));
  });
  document.addEventListener('focusin', event => {
    const state = targetState(event.target);
    if (state?.trigger.contains(event.target) && event.target.matches(':focus-visible')) request(state, true, 'focus');
  });
  document.addEventListener('focusout', event => {
    const state = targetState(event.target);
    if (state?.trigger.contains(event.target) && !state.trigger.contains(event.relatedTarget)) request(state, false, 'blur');
  });
  document.addEventListener('pointerdown', event => {
    const state = targetState(event.target);
    if (state?.trigger.contains(event.target)) request(state, false, 'press');
  });
  document.addEventListener('keydown', event => {
    if (event.key !== 'Escape' || event.defaultPrevented) return;
    if (pending) clear(pending);
    if (!active) return;
    event.preventDefault();
    event.stopPropagation();
    request(active, false, 'escape');
  }, true);
  document.addEventListener('jds:tooltip-set-open', event => {
    if (!event.target.matches?.(rootSlot) || typeof event.detail?.open !== 'boolean') return;
    const state = stateFor(event.target);
    if (state) setOpen(state, event.detail.open);
  });
  const start = () => {
    for (const root of document.querySelectorAll(rootSlot + '[data-tooltip-open="true"]')) {
      const state = stateFor(root);
      if (state) setOpen(state, true);
    }
  };
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, {once: true});
  else start();
})();
