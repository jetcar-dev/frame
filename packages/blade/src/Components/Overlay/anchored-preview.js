(() => {
  const actionable = 'a[href], button, input, select, textarea, [tabindex], [contenteditable="true"]';
  const opposite = {top: 'bottom', bottom: 'top', left: 'right', right: 'left'};
  const clamp = (value, low, high) => Math.max(low, Math.min(high, value));
  const stack = [];
  let frame = 0;

  function position(state) {
    const {trigger, content, arrow} = state;
    const anchor = trigger.getBoundingClientRect();
    const viewport = window.visualViewport;
    const padding = Number(content.dataset.containerPadding);
    const left = (viewport?.offsetLeft ?? 0) + padding;
    const top = (viewport?.offsetTop ?? 0) + padding;
    const right = left + (viewport?.width ?? document.documentElement.clientWidth) - padding * 2;
    const bottom = top + (viewport?.height ?? document.documentElement.clientHeight) - padding * 2;
    const geometry = [anchor.x, anchor.y, anchor.width, anchor.height, left, top, right, bottom,
      content.offsetWidth, content.offsetHeight, content.scrollHeight, content.scrollWidth].join(':');
    if (geometry === state.geometry) return;
    content.style.setProperty('--jds-anchored-preview-width', Math.max(1, right - left) + 'px');
    content.style.setProperty('--jds-anchored-preview-height', Math.max(1, bottom - top) + 'px');

    const rtl = getComputedStyle(trigger).direction === 'rtl';
    const physical = name => name === 'start' ? (rtl ? 'right' : 'left') : name === 'end' ? (rtl ? 'left' : 'right') : name;
    const [preferred, alignment] = (content.dataset.preferredPlacement ?? state.placement).split(' ').map(physical);
    let side = preferred;
    const vertical = side === 'top' || side === 'bottom';
    const offset = Number(content.dataset.offset);
    const cross = Number(content.dataset.crossOffset);
    const space = {top: anchor.top - top, bottom: bottom - anchor.bottom, left: anchor.left - left, right: right - anchor.right};
    const desired = (vertical ? content.offsetHeight : content.offsetWidth) + offset;
    if (content.dataset.shouldFlip === 'true' && space[side] < desired && space[opposite[side]] > space[side]) side = opposite[side];
    // On narrow screens a lateral panel may overlap the trigger rather than shrink to an unreadable sliver.
    if (space[side] >= (vertical ? 48 : 128) + offset) {
      content.style.setProperty(vertical ? '--jds-anchored-preview-height' : '--jds-anchored-preview-width', (space[side] - offset) + 'px');
    }
    const width = content.offsetWidth;
    const height = content.offsetHeight;
    const middleX = anchor.left + anchor.width / 2;
    const middleY = anchor.top + anchor.height / 2;
    const alignedX = alignment === 'left' ? anchor.left : alignment === 'right' ? anchor.right - width : middleX - width / 2;
    const alignedY = alignment === 'top' ? anchor.top : alignment === 'bottom' ? anchor.bottom - height : middleY - height / 2;
    const x = clamp(vertical ? alignedX + cross : side === 'left' ? anchor.left - width - offset : anchor.right + offset, left, right - width);
    const y = clamp(vertical ? side === 'top' ? anchor.top - height - offset : anchor.bottom + offset : alignedY + cross, top, bottom - height);
    const axisSize = vertical ? width : height;
    const arrowInset = Math.min(axisSize / 2, arrow ? (vertical ? arrow.offsetWidth : arrow.offsetHeight) / 2 + 8 : 0);
    const axis = clamp(vertical ? middleX - x : middleY - y, arrowInset, axisSize - arrowInset);

    content.style.left = x + 'px';
    content.style.top = y + 'px';
    content.dataset.placement = side;
    if (arrow) {
      arrow.dataset.placement = side;
      arrow.style.left = vertical ? axis + 'px' : '';
      arrow.style.top = vertical ? '' : axis + 'px';
    }
    state.geometry = [anchor.x, anchor.y, anchor.width, anchor.height, left, top, right, bottom,
      width, height, content.scrollHeight, content.scrollWidth].join(':');
  }

  function follow() {
    frame = 0;
    for (const state of [...stack]) {
      if (!state.root.isConnected || !state.trigger.checkVisibility({checkVisibilityCSS: true})
        || state.disabled() || !state.content.matches(':popover-open')) state.set(false, {skip: true});
      else position(state);
    }
    if (stack.length) frame ||= requestAnimationFrame(follow);
  }

  const focusable = element => !element.matches(':disabled, [aria-disabled="true"]')
    && element.tabIndex >= 0 && element.checkVisibility({checkVisibilityCSS: true});
  const targetIn = element => [...element.querySelectorAll(actionable)].find(focusable);

  function bind(root, options) {
    const {name, hover, press, defaultPlacement, onShown, onHidden, actionFor, warmDelay} = options;
    const trigger = root.querySelector(':scope > [data-slot="' + name + '-trigger"]');
    const content = root.querySelector(':scope > [data-slot="' + name + '-content"]');
    if (!trigger || !content) return;
    const arrow = content.querySelector('[data-slot="' + name + '-arrow"]');
    const action = actionFor?.(trigger, content) ?? trigger;
    const state = {root, trigger, content, arrow, placement: defaultPlacement, open: false};
    const controlled = root.dataset.controlled === 'true';
    let timer, restoring = false, exit = null, revision = 0;
    const clear = () => {
      clearTimeout(timer);
      exit = null;
    };
    const disabled = () => root.dataset.disabled === 'true' || action.matches(':disabled, [aria-disabled="true"]')
      || trigger.matches(':disabled, [aria-disabled="true"]');
    const syncExpanded = () => {
      action.setAttribute('aria-expanded', String(state.open));
      if (action !== trigger) trigger.setAttribute('aria-expanded', String(state.open));
    };
    const focusTrigger = () => {
      restoring = true;
      if (action.isConnected) action.focus({preventScroll: true});
      restoring = false;
    };

    function set(open, {skip = false, focus = false} = {}) {
      if (state.open === open || (open && (disabled() || !root.isConnected || !trigger.checkVisibility({checkVisibilityCSS: true})))) return false;
      clear();
      state.open = open;
      const current = ++revision;
      const phase = open ? 'entering' : 'exiting';
      delete content.dataset[open ? 'exiting' : 'entering'];
      if (open) {
        content.inert = false;
        if (!content.matches(':popover-open')) content.showPopover();
        root.dataset.open = 'true';
        state.geometry = null;
        position(state);
        stack.push(state);
        frame ||= requestAnimationFrame(follow);
      } else {
        const index = stack.indexOf(state);
        if (index !== -1) stack.splice(index, 1);
        delete root.dataset.open;
        if (content.contains(document.activeElement)) focusTrigger();
        content.inert = true;
      }
      syncExpanded();
      if (!skip) content.dataset[phase] = 'true';
      const finish = () => {
        if (current !== revision) return;
        delete content.dataset[phase];
        if (!open && content.matches(':popover-open')) content.hidePopover();
      };
      const motion = skip ? [] : content.getAnimations().filter(animation => animation.animationName?.startsWith('jds-' + name + '-'));
      if (motion.length) Promise.allSettled(motion.map(animation => animation.finished)).then(finish);
      else finish();
      if (open) {
        if (focus && !content.contains(document.activeElement)) content.focus({preventScroll: true});
        onShown?.(state);
      }
      else onHidden?.(state);
      return true;
    }

    function request(open, {wait = 0, skip = false, focus = false} = {}) {
      clear();
      if (open && disabled()) return;
      if (state.open === open) {
        if (open && focus) content.focus({preventScroll: true});
        return;
      }
      const run = () => {
        if (!root.isConnected) return;
        const accepted = root.dispatchEvent(new CustomEvent('openchange', {bubbles: true, cancelable: true, detail: open}));
        if (!controlled && accepted) set(open, {skip, focus});
        else if (open && focus && state.open) content.focus({preventScroll: true});
      };
      if (wait > 0) timer = setTimeout(run, wait);
      else run();
    }

    for (const element of new Set([trigger, action])) {
      element.setAttribute('aria-controls', content.id);
      if (name === 'hover-card') element.setAttribute('aria-haspopup', 'dialog');
    }
    syncExpanded();
    const initialOpen = root.isOpen ?? root.dataset.open === 'true';
    Object.defineProperty(root, 'isOpen', {
      configurable: true,
      get: () => state.open,
      set: value => { clear(); set(Boolean(value)); },
    });
    state.set = set;
    state.request = request;
    state.disabled = disabled;

    const inZone = element => element instanceof Node && (trigger.contains(element) || content.contains(element));
    const focusInZone = () => content.contains(document.activeElement)
      || (trigger.contains(document.activeElement) && document.activeElement.matches(':focus-visible'));
    function onLeave(event) {
      if (event.pointerType === 'touch' || inZone(event.relatedTarget) || focusInZone()) return;
      const crossing = state.open && trigger.contains(event.target);
      const delay = Number(root.dataset.closeDelay);
      // Even an instant card needs a short grace period to cross the trigger-to-panel gap.
      request(false, {wait: delay || (crossing ? 150 : 0)});
      if (crossing) exit = {x: event.clientX, y: event.clientY};
    }
    if (hover) {
      trigger.addEventListener('pointerenter', event => {
        if (event.pointerType === 'touch') return;
        const warm = warmDelay?.(state);
        request(true, {wait: warm ? 0 : Number(root.dataset.openDelay), skip: warm});
      });
      trigger.addEventListener('pointerleave', onLeave);
      content.addEventListener('pointerenter', event => {
        if (event.pointerType !== 'touch' && state.open) clear();
      });
      content.addEventListener('pointerleave', onLeave);
      trigger.addEventListener('focusin', event => {
        if (!restoring && event.target.matches(':focus-visible')) request(true);
      });
      state.safeMove = event => {
        if (!exit || !state.open || event.pointerType === 'touch' || inZone(event.target)) return;
        const box = content.getBoundingClientRect();
        const side = content.dataset.placement;
        const vertical = side === 'top' || side === 'bottom';
        const origin = vertical ? exit.y : exit.x;
        const near = side === 'top' ? box.bottom : side === 'bottom' ? box.top : side === 'left' ? box.right : box.left;
        const coordinate = vertical ? event.clientY : event.clientX;
        const progress = (coordinate - origin) / (near - origin);
        if (progress >= 0 && progress <= 1) {
          const cross = vertical ? event.clientX : event.clientY;
          const start = vertical ? exit.x : exit.y;
          const min = vertical ? box.left : box.top;
          const max = vertical ? box.right : box.bottom;
          if (cross >= start + (min - start) * progress - 8 && cross <= start + (max - start) * progress + 8) {
            clearTimeout(timer);
            timer = setTimeout(() => request(false), Math.max(150, Number(root.dataset.closeDelay)));
            return;
          }
        }
        exit = null;
      };
    }
    if (press) trigger.addEventListener('click', event => {
      const pressMode = !hover || event.pointerType === 'touch';
      request(pressMode ? !state.open : true);
    });
    root.addEventListener('focusout', event => {
      if (!restoring && inZone(event.target) && !inZone(event.relatedTarget)) {
        request(false, {wait: hover ? Number(root.dataset.closeDelay) : 0});
      }
    });
    content.addEventListener('focusin', () => { if (state.open) clear(); });
    root.addEventListener('keydown', event => {
      if (event.key === 'Tab' && !event.shiftKey && state.open && trigger.contains(event.target)) {
        event.preventDefault();
        (targetIn(content) ?? content).focus({preventScroll: true});
      }
    });
    if (initialOpen && !set(true)) delete root.dataset.open;
    return state;
  }

  document.addEventListener('pointermove', event => stack.forEach(state => state.safeMove?.(event)), {passive: true});
  document.addEventListener('pointerdown', event => {
    const state = stack.at(-1);
    if (!state || state.trigger.contains(event.target) || state.content.contains(event.target)) return;
    const external = event.target.closest?.('[aria-controls]')?.getAttribute('aria-controls').split(/\s+/);
    if (state.root.id && external?.includes(state.root.id)) return;
    state.request(false);
  }, true);
  document.addEventListener('keydown', event => {
    const state = stack.at(-1);
    if (!state || event.key !== 'Escape' || event.defaultPrevented) return;
    event.preventDefault();
    event.stopPropagation();
    state.request(false);
  }, true);

  function register(name, setup) {
    const selector = '[data-slot="' + name + '"]';
    const seen = new WeakSet();
    const connect = root => {
      if (!seen.has(root) && setup(root, options => bind(root, {...options, name}))) seen.add(root);
    };
    const scan = node => {
      const root = node.closest?.(selector);
      if (root) connect(root);
      node.querySelectorAll(selector).forEach(connect);
    };
    const start = () => {
      scan(document);
      new MutationObserver(records => {
        for (const {addedNodes} of records) {
          for (const node of addedNodes) if (node instanceof Element && node.isConnected) scan(node);
        }
      }).observe(document.body, {childList: true, subtree: true});
    };
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, {once: true});
    else start();
  }

  globalThis.JdsAnchoredPreview = {register, targetIn};
})();
