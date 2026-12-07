(() => {
  const selector = '[data-slot="popover-root"]';
  const triggerSelector = 'button, a[href], [role="button"]';
  const actions = 'a[href], button, input, select, textarea, [tabindex], [contenteditable]';
  const states = new WeakMap();
  const stack = [];
  const opposite = {top: 'bottom', bottom: 'top', left: 'right', right: 'left'};
  const clamp = (value, min, max) => Math.max(min, Math.min(value, max));
  let embeddedBoundary;
  let anchorFrame = 0;
  const visibleActions = dialog => [...dialog.querySelectorAll(actions)]
    .filter(element => element.tabIndex >= 0 && !element.matches(':disabled, [aria-disabled="true"]')
      && element.checkVisibility({checkVisibilityCSS: true}));

  function position(state, anchor = state.trigger.getBoundingClientRect()) {
    const {trigger, content} = state;
    if (!trigger.isConnected) return;
    state.anchor = anchor;
    const viewport = window.visualViewport;
    const inset = Math.max(0, Number(content.dataset.containerPadding));
    const viewportLeft = viewport?.offsetLeft ?? 0;
    const viewportTop = viewport?.offsetTop ?? 0;
    const left = Math.max(viewportLeft, embeddedBoundary?.left ?? 0) + inset;
    const top = Math.max(viewportTop, embeddedBoundary?.top ?? 0) + inset;
    const right = Math.min(viewportLeft + (viewport?.width ?? innerWidth), embeddedBoundary?.right ?? Infinity) - inset;
    const bottom = Math.min(viewportTop + (viewport?.height ?? innerHeight), embeddedBoundary?.bottom ?? Infinity) - inset;
    const [preferred, alignment] = content.dataset.preferredPlacement.split(' ');
    const rtl = getComputedStyle(trigger).direction === 'rtl';
    let side = preferred === 'start' ? (rtl ? 'right' : 'left') : preferred === 'end' ? (rtl ? 'left' : 'right') : preferred;
    const vertical = side === 'top' || side === 'bottom';
    const arrow = content.querySelector('[data-slot="popover-overlay-arrow-group"]');
    const arrowSize = (vertical ? arrow?.offsetWidth : arrow?.offsetHeight) ?? 0;
    const offset = Number(content.dataset.offset);
    const crossOffset = Number(content.dataset.crossOffset);
    content.style.setProperty('--jds-popover-available-width', Math.max(0, right - left) + 'px');
    content.style.setProperty('--jds-popover-available-height', Math.max(0, bottom - top) + 'px');
    const naturalHeight = Math.max(content.offsetHeight, content.querySelector('[data-slot="popover-dialog"]')?.scrollHeight ?? 0);
    const space = {top: anchor.top - top, bottom: bottom - anchor.bottom, left: anchor.left - left, right: right - anchor.right};
    const size = vertical ? naturalHeight : content.offsetWidth;
    if (content.dataset.shouldFlip === 'true' && space[side] < size + offset && space[opposite[side]] > space[side]) side = opposite[side];
    const available = Math.max(0, space[side] - offset);
    content.style.setProperty(vertical ? '--jds-popover-available-height' : '--jds-popover-available-width', available + 'px');
    const width = content.offsetWidth;
    const height = content.offsetHeight;
    const align = alignment === 'start' ? (rtl ? 'right' : 'left') : alignment === 'end' ? (rtl ? 'left' : 'right') : alignment;
    const middleX = anchor.left + anchor.width / 2;
    const middleY = anchor.top + anchor.height / 2;
    const alignedX = align === 'left' ? anchor.left : align === 'right' ? anchor.right - width : middleX - width / 2;
    const alignedY = align === 'top' ? anchor.top : align === 'bottom' ? anchor.bottom - height : middleY - height / 2;
    const crossX = clamp(alignedX + crossOffset, anchor.left - width + arrowSize, anchor.right - arrowSize);
    const crossY = clamp(alignedY + crossOffset, anchor.top - height + arrowSize, anchor.bottom - arrowSize);
    const x = clamp(vertical ? crossX : side === 'left' ? anchor.left - width - offset : anchor.right + offset, left, right - width);
    const y = clamp(vertical ? side === 'top' ? anchor.top - height - offset : anchor.bottom + offset : crossY, top, bottom - height);
    const positionOnAxis = vertical ? x : y;
    const start = (vertical ? anchor.left : anchor.top) - positionOnAxis;
    const end = (vertical ? anchor.right : anchor.bottom) - positionOnAxis;
    const center = (start + end) / 2;
    const halfArrow = arrowSize / 2;
    const axis = arrow
      ? clamp(clamp(center, start + halfArrow, end - halfArrow), halfArrow, (vertical ? width : height) - halfArrow)
      : align === 'left' || align === 'top' ? start : align === 'right' || align === 'bottom' ? end : center;
    content.style.left = x + 'px';
    content.style.top = y + 'px';
    content.style.transformOrigin = vertical ? axis + 'px ' + opposite[side] : opposite[side] + ' ' + axis + 'px';
    content.dataset.placement = side;
    if (arrow) {
      arrow.style.left = vertical ? axis + 'px' : '';
      arrow.style.top = vertical ? '' : axis + 'px';
    }
  }

  function followAnchors() {
    anchorFrame = 0;
    for (const state of stack) {
      if (state.phase === 'closing' || !state.trigger.isConnected) continue;
      const anchor = state.trigger.getBoundingClientRect();
      if (anchor.x !== state.anchor.x || anchor.y !== state.anchor.y
        || anchor.width !== state.anchor.width || anchor.height !== state.anchor.height) position(state, anchor);
      anchorFrame ||= requestAnimationFrame(followAnchors);
    }
  }

  function signal({root}, name, open, reason) {
    root.dispatchEvent(new CustomEvent('jds:popover-' + name, {bubbles: true, detail: {open, reason}}));
  }

  function setOpen(state, open, reason) {
    if (open === (state.phase === 'opening' || state.phase === 'open')) return;
    const {root, trigger, content, dialog} = state;
    const revision = ++state.revision;
    state.phase = open ? 'opening' : 'closing';
    if (open) {
      if (!content.matches(':popover-open')) {
        state.opener = trigger;
        content.inert = false;
        content.showPopover();
        stack.push(state);
      }
      content.inert = false;
      root.dataset.popoverOpen = 'true';
      trigger.setAttribute('aria-expanded', 'true');
      position(state);
      anchorFrame ||= requestAnimationFrame(followAnchors);
      (dialog.querySelector('[autofocus]') ?? dialog).focus({preventScroll: true});
      state.resize.observe(trigger);
      state.resize.observe(dialog);
    } else {
      trigger.setAttribute('aria-expanded', 'false');
      state.resize.disconnect();
    }
    delete content.dataset[open ? 'exiting' : 'entering'];
    const phase = open ? 'entering' : 'exiting';
    content.dataset[phase] = 'true';
    signal(state, 'visibility', open, reason);

    const finish = () => {
      if (revision !== state.revision) return;
      delete content.dataset[phase];
      state.phase = open ? 'open' : 'closed';
      if (!open) {
        const restore = content.contains(document.activeElement) || document.activeElement === document.body;
        content.hidePopover();
        const index = stack.indexOf(state);
        if (index !== -1) stack.splice(index, 1);
        delete root.dataset.popoverOpen;
        if (restore && state.opener?.isConnected) state.opener.focus({preventScroll: true});
      }
      signal(state, 'settled', open, reason);
    };
    const animations = content.getAnimations();
    if (animations.length) Promise.allSettled(animations.map(a => a.finished)).then(finish);
    else finish();
  }

  function request(state, open, reason) {
    if (open === (state.phase === 'opening' || state.phase === 'open')) return;
    signal(state, 'change', open, reason);
    state.root.dispatchEvent(new CustomEvent('openchange', {bubbles: true, detail: open}));
    if (state.root.dataset.popoverControlled !== 'true') setOpen(state, open, reason);
  }

  function connect(root) {
    if (states.has(root)) return states.get(root);
    const trigger = [...root.children].find(element => element.matches(triggerSelector));
    const content = [...root.children].find(element => element.matches('[data-slot="popover-content"]'));
    if (!trigger || !content) return;
    const dialog = content.querySelector('[data-slot="popover-dialog"]') ?? content;
    dialog.setAttribute('role', dialog.getAttribute('role') || 'dialog');
    if (content.dataset.nonModal !== 'true' && !dialog.hasAttribute('aria-modal')) dialog.setAttribute('aria-modal', 'true');
    dialog.tabIndex = -1;
    const heading = dialog.querySelector('[data-slot="popover-heading"]');
    if (!dialog.hasAttribute('aria-label') && !dialog.hasAttribute('aria-labelledby')) {
      if (heading) {
        heading.id ||= content.id + '-heading';
        dialog.setAttribute('aria-labelledby', heading.id);
      } else {
        trigger.id ||= content.id + '-trigger';
        dialog.setAttribute('aria-labelledby', trigger.id);
      }
    }
    const state = {root, trigger, content, dialog, phase: 'closed', revision: 0};
    state.resize = new ResizeObserver(() => {
      if (state.phase === 'open' || state.phase === 'opening') position(state);
    });
    states.set(root, state);
    trigger.setAttribute('aria-haspopup', 'dialog');
    trigger.setAttribute('aria-controls', content.id);
    trigger.setAttribute('aria-expanded', 'false');
    const initial = root.isOpen ?? root.dataset.popoverOpen === 'true';
    Object.defineProperty(root, 'isOpen', {
      configurable: true,
      get: () => state.phase === 'open' || state.phase === 'opening',
      set: open => setOpen(state, Boolean(open), 'programmatic'),
    });
    root.isOpen = initial;
    return state;
  }

  document.addEventListener('click', event => {
    if (event.defaultPrevented) return;
    const trigger = event.target.closest?.(triggerSelector);
    if (!trigger || trigger.matches(':disabled, [aria-disabled="true"]')) return;
    const root = trigger.parentElement;
    if (root?.matches(selector)) {
      const state = connect(root);
      if (state?.trigger === trigger) { event.preventDefault(); request(state, !root.isOpen, 'trigger'); }
    } else if (trigger.getAttribute('slot') === 'close') {
      const state = stack.at(-1);
      if (state?.content.contains(trigger)) { event.preventDefault(); request(state, false, 'close-trigger'); }
    }
  });

  document.addEventListener('click', event => {
    const state = stack.at(-1);
    if (!state || state.phase === 'closing' || state.content.contains(event.target) || state.trigger.contains(event.target)) return;
    request(state, false, 'outside');
    if (state.content.dataset.nonModal !== 'true') {
      event.preventDefault();
      event.stopPropagation();
    }
  }, true);

  document.addEventListener('keydown', event => {
    const state = stack.at(-1);
    if (!state || state.phase === 'closing' || event.defaultPrevented) return;
    if (event.key === 'Escape') {
      event.preventDefault();
      event.stopPropagation();
      request(state, false, 'escape');
    } else if (event.key === 'Tab') {
      const focusable = visibleActions(state.dialog);
      const current = document.activeElement;
      const next = event.shiftKey ? focusable.at(-1) : focusable[0];
      if (state.content.dataset.nonModal === 'true') {
        if (!focusable.length || (event.shiftKey ? current === focusable[0] : current === focusable.at(-1))) request(state, false, 'blur');
      } else if (!focusable.length || !focusable.includes(current) || current === (event.shiftKey ? focusable[0] : focusable.at(-1))) {
        event.preventDefault();
        (next ?? state.dialog).focus({preventScroll: true});
      }
    }
  }, true);

  document.addEventListener('focusin', event => {
    const state = stack.at(-1);
    if (!state || state.phase === 'closing' || state.content.contains(event.target)) return;
    if (state.content.dataset.nonModal === 'true') request(state, false, 'blur');
    else state.dialog.focus({preventScroll: true});
  });

  document.addEventListener('jds:popover-set-open', event => {
    if (event.target.matches?.(selector) && typeof event.detail?.open === 'boolean') event.target.isOpen = event.detail.open;
  });
  function reposition() {
    for (const state of stack) if (state.phase !== 'closing') position(state);
  }
  document.addEventListener('jds:popover-viewport-change', event => {
    const {left, top, right, bottom} = event.detail ?? {};
    if (![left, top, right, bottom].every(Number.isFinite) || right < left || bottom < top) return;
    embeddedBoundary = {left, top, right, bottom};
    reposition();
  });
  window.addEventListener('resize', reposition);
  window.visualViewport?.addEventListener('resize', reposition);
  window.visualViewport?.addEventListener('scroll', reposition);
  document.addEventListener('scroll', reposition, true);

  function scan(node) {
    if (node.matches?.(selector)) connect(node);
    node.querySelectorAll(selector).forEach(connect);
  }
  function start() {
    scan(document);
    new MutationObserver(records => {
      for (const {addedNodes} of records) for (const node of addedNodes) if (node instanceof Element && node.isConnected) scan(node);
      for (const state of [...stack]) if (!state.root.isConnected) setOpen(state, false, 'removed');
    }).observe(document.body, {childList: true, subtree: true});
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, {once: true});
  else start();
})();
