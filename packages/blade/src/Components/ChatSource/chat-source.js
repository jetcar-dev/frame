(() => {
  const sourceSelector = '[data-slot="chat-source"]';
  const triggerSelector = 'a[data-slot="chat-source-trigger"]';
  const previewSelector = '[data-slot="chat-source-preview"]';
  const faviconSelector = 'img[data-chat-source-favicon]';
  const listSelector = '[data-slot="chat-sources-list"]';
  const toggleSelector = '[data-slot="chat-sources-toggle"]';
  const groupSelector = '[data-chat-sources]';
  const states = new WeakMap();
  const opposite = {top: 'bottom', bottom: 'top', left: 'right', right: 'left'};
  const clamp = (value, min, max) => Math.max(min, Math.min(max, value));
  let active, exiting, pending, openTimer, frame, touch;
  let warmUntil = 0;

  function sourceState(root) {
    if (!root) return;
    if (states.has(root)) return states.get(root);
    const trigger = root.querySelector(triggerSelector);
    const preview = root.querySelector(previewSelector);
    if (!trigger || !preview || typeof preview.showPopover !== 'function') return;
    trigger.setAttribute('aria-haspopup', 'dialog');
    trigger.setAttribute('aria-expanded', 'false');
    trigger.setAttribute('aria-controls', preview.id);
    const state = {root, trigger, preview};
    states.set(root, state);
    return state;
  }

  function position({trigger, preview}) {
    const viewport = window.visualViewport ?? {offsetLeft: 0, offsetTop: 0, width: innerWidth, height: innerHeight};
    const left = viewport.offsetLeft + 12;
    const top = viewport.offsetTop + 12;
    const right = viewport.offsetLeft + viewport.width - 12;
    const bottom = viewport.offsetTop + viewport.height - 12;
    const anchor = trigger.getBoundingClientRect();
    const offset = Number(preview.dataset.offset) || 0;
    let placement = preview.dataset.preferredPlacement;
    const vertical = placement === 'top' || placement === 'bottom';
    const available = {
      top: anchor.top - top,
      bottom: bottom - anchor.bottom,
      right: right - anchor.right,
      left: anchor.left - left,
    };
    preview.style.maxWidth = Math.max(1, right - left) + 'px';
    const size = vertical ? preview.scrollHeight : preview.offsetWidth;
    if (preview.dataset.shouldFlip !== 'false' && available[placement] < size + offset
      && available[opposite[placement]] > available[placement]) placement = opposite[placement];
    preview.style.maxHeight = Math.max(1, vertical ? available[placement] - offset : bottom - top) + 'px';
    const width = preview.offsetWidth;
    const height = preview.offsetHeight;
    const centerX = anchor.left + (anchor.width - width) / 2;
    const centerY = anchor.top + (anchor.height - height) / 2;
    const x = placement === 'left' ? anchor.left - offset - width : placement === 'right' ? anchor.right + offset : centerX;
    const y = placement === 'top' ? anchor.top - offset - height : placement === 'bottom' ? anchor.bottom + offset : centerY;
    preview.style.left = clamp(x, left, right - width) + 'px';
    preview.style.top = clamp(y, top, bottom - height) + 'px';
    preview.style.transformOrigin = vertical ? 'center ' + opposite[placement] : opposite[placement] + ' center';
    preview.dataset.placement = placement;
  }

  function reposition() {
    frame = 0;
    if (!active) return;
    if (!active.trigger.checkVisibility() || !active.preview.matches(':popover-open')) {
      close(active, true);
      return;
    }
    position(active);
  }

  const resize = new ResizeObserver(() => {
    if (active && !frame) frame = requestAnimationFrame(reposition);
  });

  function clearPending() {
    clearTimeout(openTimer);
    pending = null;
  }

  function phase({preview}, key, finish) {
    const value = Symbol();
    preview.jdsPreviewTransition = value;
    delete preview.dataset[key === 'entering' ? 'exiting' : 'entering'];
    preview.dataset[key] = 'true';
    const stop = () => {
      if (preview.jdsPreviewTransition !== value) return;
      delete preview.dataset[key];
      finish?.();
    };
    const animation = preview.getAnimations().find(item => item.animationName?.startsWith('jds-chat-source-preview'));
    if (animation) animation.finished.then(stop, stop);
    else stop();
  }

  function hide({preview}) {
    preview.jdsPreviewTransition = null;
    delete preview.dataset.entering;
    delete preview.dataset.exiting;
    if (preview.matches(':popover-open')) preview.hidePopover();
  }

  function close(state, immediate = false) {
    if (state !== active) return;
    active = null;
    warmUntil = performance.now() + 500;
    resize.disconnect();
    const {trigger, preview} = state;
    trigger.setAttribute('aria-expanded', 'false');
    preview.inert = true;
    if (immediate) {
      hide(state);
    } else {
      exiting = state;
      phase(state, 'exiting', () => {
        exiting = null;
        hide(state);
      });
    }
  }

  function open(state, focusPreview = false) {
    clearPending();
    if (active === state || !state.trigger.checkVisibility()) return;
    if (exiting && exiting !== state) hide(exiting);
    exiting = null;
    if (active) close(active, true);
    active = state;
    const {trigger, preview} = state;
    preview.inert = false;
    if (!preview.matches(':popover-open')) preview.showPopover();
    position(state);
    trigger.setAttribute('aria-expanded', 'true');
    phase(state, 'entering');
    resize.observe(trigger);
    resize.observe(preview);
    if (focusPreview) preview.focus({preventScroll: true});
  }

  function waitToOpen(state) {
    if (state === active || state === pending) return;
    if (active || performance.now() < warmUntil) {
      open(state);
      return;
    }
    clearPending();
    pending = state;
    openTimer = setTimeout(() => open(state), 150);
  }

  function containsPointer(state, x, y) {
    const from = state.trigger.getBoundingClientRect();
    const to = state.preview.getBoundingClientRect();
    const placement = state.preview.dataset.placement;
    const vertical = placement === 'top' || placement === 'bottom';
    const cross = vertical ? x : y;
    const axis = vertical ? y : x;
    const start = vertical ? from.top : from.left;
    const end = vertical ? from.bottom : from.right;
    const targetStart = vertical ? to.top : to.left;
    const targetEnd = vertical ? to.bottom : to.right;
    if (axis < Math.min(start, targetStart) - 8 || axis > Math.max(end, targetEnd) + 8) return false;
    const before = placement === 'top' || placement === 'left';
    const near = before ? start : end;
    const far = before ? targetEnd : targetStart;
    const progress = far === near ? 1 : clamp((axis - near) / (far - near), 0, 1);
    const fromMin = vertical ? from.left : from.top;
    const fromMax = vertical ? from.right : from.bottom;
    const toMin = vertical ? to.left : to.top;
    const toMax = vertical ? to.right : to.bottom;
    return cross >= fromMin + (toMin - fromMin) * progress - 8
      && cross <= fromMax + (toMax - fromMax) * progress + 8;
  }

  document.addEventListener('pointerover', event => {
    if (event.pointerType === 'touch') return;
    const trigger = event.target.closest?.(triggerSelector);
    if (!trigger || trigger.contains(event.relatedTarget)) return;
    const state = sourceState(trigger.closest(sourceSelector));
    if (state) waitToOpen(state);
  });

  document.addEventListener('pointerout', event => {
    if (pending?.trigger.contains(event.target) && !pending.trigger.contains(event.relatedTarget)) clearPending();
  });

  document.addEventListener('pointermove', event => {
    if (touch?.pointerId === event.pointerId && !touch.opened && Math.hypot(event.clientX - touch.x, event.clientY - touch.y) > 8) {
      clearTimeout(touch.timer);
      touch = null;
    }
    if (event.pointerType === 'touch' || !active || active.preview.contains(document.activeElement)) return;
    if (!containsPointer(active, event.clientX, event.clientY)) close(active);
  });

  document.addEventListener('pointerdown', event => {
    if (active && !active.root.contains(event.target)) close(active);
    if (event.pointerType !== 'touch') return;
    const trigger = event.target.closest?.(triggerSelector);
    const state = sourceState(trigger?.closest(sourceSelector));
    if (!state) return;
    clearTimeout(touch?.timer);
    const press = {state, pointerId: event.pointerId, x: event.clientX, y: event.clientY};
    press.timer = setTimeout(() => {
      press.opened = true;
      open(state, true);
    }, 500);
    touch = press;
  });

  function endTouch(event) {
    if (touch?.pointerId !== event.pointerId) return;
    const press = touch;
    clearTimeout(press.timer);
    if (!press.opened) touch = null;
    else setTimeout(() => { if (touch === press) touch = null; }, 700);
  }

  document.addEventListener('pointerup', endTouch);
  document.addEventListener('pointercancel', endTouch);
  document.addEventListener('contextmenu', event => {
    if (touch?.state.trigger.contains(event.target)) event.preventDefault();
  });
  document.addEventListener('click', event => {
    if (touch?.opened && touch.state.trigger.contains(event.target)) {
      touch = null;
      event.preventDefault();
    }
  });

  document.addEventListener('focusin', event => {
    const trigger = event.target.closest?.(triggerSelector);
    const state = sourceState(trigger?.closest(sourceSelector));
    if (state && trigger.matches(':focus-visible') && !state.restoringFocus) waitToOpen(state);
    else if (pending && !pending.root.contains(event.target)) clearPending();
    if (active && !active.root.contains(event.target)) close(active);
  });

  document.addEventListener('keydown', event => {
    if (event.defaultPrevented || event.key !== 'Escape' || (!active && !pending)) return;
    event.preventDefault();
    clearPending();
    if (!active) return;
    const state = active;
    if (state.preview.contains(document.activeElement)) {
      state.restoringFocus = true;
      state.trigger.focus({preventScroll: true});
      state.restoringFocus = false;
    }
    close(state);
  });

  function queuePosition() {
    if (active && !frame) frame = requestAnimationFrame(reposition);
  }

  window.addEventListener('scroll', queuePosition, true);
  window.addEventListener('resize', queuePosition);
  window.visualViewport?.addEventListener('resize', queuePosition);
  window.visualViewport?.addEventListener('scroll', queuePosition);
  document.documentElement.addEventListener('pointerleave', () => {
    clearPending();
    if (active && !active.root.contains(document.activeElement)) close(active);
  });

  function fallback(image) {
    const replacement = image.nextElementSibling;
    if (!replacement?.matches('[data-slot="chat-source-icon-fallback"]')) return;
    if (image.id) {
      replacement.id = image.id;
      image.removeAttribute('id');
    }
    image.hidden = true;
    replacement.hidden = false;
  }

  document.addEventListener('error', event => {
    if (event.target.matches?.(faviconSelector)) fallback(event.target);
  }, true);

  function renderList(list, showAll) {
    if (showAll) list.dataset.showAll = 'true';
    else delete list.dataset.showAll;
    const toggle = list.querySelector(':scope > ' + toggleSelector);
    if (!toggle) return;
    const limit = Number(list.dataset.maxVisible);
    const items = [...list.children].filter(child => child !== toggle && !child.matches('template, script, style')
      && (!child.hidden || child.hasAttribute('data-chat-source-extra')));
    items.forEach((item, index) => {
      const extra = index >= limit;
      item.toggleAttribute('data-chat-source-extra', extra);
      if (extra && !showAll && item.contains(document.activeElement)) toggle.focus({preventScroll: true});
      if (extra && !showAll && active && item.contains(active.root)) close(active, true);
      item.hidden = extra && !showAll;
    });
    const count = Math.max(0, items.length - limit);
    toggle.hidden = count === 0;
    toggle.setAttribute('aria-expanded', String(showAll));
    const showMore = list.dataset.showMoreLabel;
    const visible = showAll ? list.dataset.showLessLabel : (showMore ?? '+{count} more').replaceAll('{count}', String(count));
    toggle.querySelector('[data-chat-sources-toggle-label]').textContent = visible;
    toggle.querySelector('[data-chat-sources-toggle-description]').textContent = showAll || showMore !== undefined
      ? ''
      : count === 1 ? ' source' : ' sources';
  }

  function setupList(list) {
    if (Object.hasOwn(list, 'showAll')) return;
    Object.defineProperty(list, 'showAll', {
      configurable: true,
      get: () => list.dataset.showAll === 'true',
      set: showAll => renderList(list, Boolean(showAll)),
    });
    renderList(list, list.showAll);
  }

  function setupGroup(group) {
    if (Object.hasOwn(group, 'expanded')) return;
    Object.defineProperty(group, 'expanded', {
      configurable: true,
      get: () => group.dataset.expanded === 'true',
      set: expanded => group.dispatchEvent(new CustomEvent('jds:disclosure-set-expanded', {
        bubbles: true, detail: {expanded: Boolean(expanded)},
      })),
    });
  }

  document.addEventListener('click', event => {
    const toggle = event.target.closest?.(toggleSelector);
    const list = toggle?.closest(listSelector);
    if (!list || event.defaultPrevented) return;
    const showAll = !list.showAll;
    if (list.dataset.showAllControlled !== 'true') list.showAll = showAll;
    list.dispatchEvent(new CustomEvent('change', {bubbles: true, detail: {showAll}}));
  });

  function scan(node) {
    const selector = [sourceSelector, faviconSelector, listSelector, groupSelector].join(', ');
    const found = [...node.querySelectorAll?.(selector) ?? []];
    if (node.matches?.(selector)) found.unshift(node);
    for (const element of found) {
      if (element.matches(sourceSelector)) sourceState(element);
      else if (element.matches(listSelector)) setupList(element);
      else if (element.matches(groupSelector)) setupGroup(element);
      else if (element.complete && !element.naturalWidth) fallback(element);
    }
  }

  scan(document);
  new MutationObserver(records => {
    for (const {target, addedNodes} of records) {
      for (const node of addedNodes) scan(node);
      if (target.matches?.(listSelector)) renderList(target, target.showAll);
    }
  }).observe(document.documentElement, {childList: true, subtree: true});
})();
