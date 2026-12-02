(() => {
  const selector = '[data-slot="date-picker"], [data-slot="date-range-picker"]';
  const slot = name => '[data-slot="' + name + '"]';
  const instances = new WeakMap();
  const motion = matchMedia('(prefers-reduced-motion: reduce)');
  const opposite = {top: 'bottom', bottom: 'top', left: 'right', right: 'left'};
  const focusable = 'button, a[href], input, select, textarea, [tabindex]';

  function makeOutsideInert(popover, signal) {
    const changed = new Set();
    const branches = [];
    for (let branch = popover; branch.parentElement && branch !== document.body; branch = branch.parentElement) {
      branches.push([branch.parentElement, branch]);
    }
    function update() {
      for (const [parent, branch] of branches) {
        for (const sibling of parent.children) {
          if (sibling === branch || sibling.hasAttribute('inert')) continue;
          sibling.setAttribute('inert', '');
          changed.add(sibling);
        }
      }
    }
    update();
    const observer = new MutationObserver(update);
    for (const [parent] of branches) observer.observe(parent, {childList: true});
    signal.addEventListener('abort', () => {
      observer.disconnect();
      for (const sibling of changed) sibling.removeAttribute('inert');
    }, {once: true});
  }

  function position(popover, anchor) {
    const bounds = anchor.getBoundingClientRect();
    const {clientWidth: width, clientHeight: height} = document.documentElement;
    const margin = 12;
    const gap = Number(popover.dataset.offset) || 0;
    const crossOffset = Number(popover.dataset.crossOffset) || 0;
    const [preferred, alignment = ''] = popover.dataset.preferredPlacement.split(' ');
    const available = {
      top: bounds.top - gap - margin,
      bottom: height - bounds.bottom - gap - margin,
      left: bounds.left - gap - margin,
      right: width - bounds.right - gap - margin,
    };
    let side = Object.hasOwn(opposite, preferred) ? preferred : 'bottom';
    const vertical = side === 'top' || side === 'bottom';
    popover.style.setProperty('--trigger-width', bounds.width + 'px');
    popover.style.maxWidth = Math.max(0, width - margin * 2) + 'px';
    popover.style.maxHeight = Math.max(0, height - margin * 2) + 'px';
    const desired = vertical ? popover.offsetHeight : popover.offsetWidth;
    if (desired > available[side] && available[opposite[side]] > available[side]) side = opposite[side];
    const axisSize = Math.max(0, available[side]) + 'px';
    if (vertical) popover.style.maxHeight = axisSize;
    else popover.style.maxWidth = axisSize;

    const {offsetWidth: panelWidth, offsetHeight: panelHeight} = popover;
    const rtl = getComputedStyle(anchor).direction === 'rtl';
    const cross = (start, size, panel, reverse = false) => {
      if (alignment === 'start') return start + (reverse ? size - panel : 0);
      if (alignment === 'end') return start + (reverse ? 0 : size - panel);
      return start + (size - panel) / 2;
    };
    const clamp = (value, room, size) => Math.min(Math.max(margin, room - margin - size), Math.max(margin, value));
    const left = clamp(vertical ? cross(bounds.left, bounds.width, panelWidth, rtl) + crossOffset
      : side === 'left' ? bounds.left - gap - panelWidth : bounds.right + gap, width, panelWidth);
    const top = clamp(vertical ? side === 'top' ? bounds.top - gap - panelHeight : bounds.bottom + gap
      : cross(bounds.top, bounds.height, panelHeight) + crossOffset, height, panelHeight);
    popover.style.left = left + 'px';
    popover.style.top = top + 'px';
    popover.style.setProperty('--trigger-anchor-point', vertical
      ? (bounds.left + bounds.width / 2 - left) + 'px ' + (side === 'top' ? '100%' : '0%')
      : (side === 'left' ? '100%' : '0%') + ' ' + (bounds.top + bounds.height / 2 - top) + 'px');
    popover.dataset.placement = side;
  }

  function connect(root) {
    if (instances.has(root)) return;
    const block = root.dataset.slot;
    const range = block === 'date-range-picker';
    const calendarSlot = range ? 'range-calendar' : 'calendar';
    const trigger = root.querySelector(slot(block + '-trigger'));
    const popover = root.querySelector(':scope > ' + slot(block + '-popover'));
    const calendar = popover?.querySelector(slot(calendarSlot));
    const group = trigger?.closest(slot('date-input-group'));
    const input = group?.querySelector(slot('date-input-group-input'));
    const stored = root.querySelector(':scope > [data-jds-' + block + '-value]');
    if (!trigger || !popover || !calendar || !group || !input || !stored) return;

    const buttonDisabled = trigger.dataset.jdsTriggerDisabled === 'true';
    const disabled = () => buttonDisabled || stored.matches(':disabled') || stored.readOnly;
    const defaultYearPickerOpen = calendar.isYearPickerOpen;
    let activeListeners;
    let transition = 0;
    let open = false;
    let syncing = false;
    popover.id ||= root.id + '-popover';
    trigger.id ||= root.id + '-trigger';
    trigger.setAttribute('aria-controls', popover.id);
    const labelledBy = (range ? root : input).getAttribute('aria-labelledby');
    const fieldName = (range ? root : input).getAttribute('aria-label');
    if (labelledBy && !trigger.hasAttribute('aria-labelledby') && trigger.hasAttribute('aria-label')) {
      trigger.setAttribute('aria-labelledby', trigger.id + ' ' + labelledBy);
    }
    if (!popover.hasAttribute('aria-label') && !popover.hasAttribute('aria-labelledby')) {
      if (labelledBy) popover.setAttribute('aria-labelledby', trigger.getAttribute('aria-labelledby') || labelledBy);
      else popover.setAttribute('aria-label', fieldName || trigger.getAttribute('aria-label') || 'Calendar');
    }

    function syncCalendar() {
      syncing = true;
      try {
        const value = root.value;
        if (!range) {
          calendar.value = value?.slice(0, 10) ?? null;
        } else {
          const start = value?.start.slice(0, 10);
          const end = value?.end.slice(0, 10);
          const next = start && end && start <= end ? {start, end} : null;
          if (calendar.dataset.selecting === 'true' || next?.start !== calendar.value?.start || next?.end !== calendar.value?.end) {
            calendar.value = next;
          }
        }
      } finally {
        syncing = false;
      }
    }

    function removePopover() {
      if (popover.matches(':popover-open')) popover.hidePopover();
      popover.hidden = true;
    }

    function animate(direction, complete) {
      const current = ++transition;
      const interrupted = popover.hasAttribute('data-entering') || popover.hasAttribute('data-exiting');
      if (interrupted) {
        const {opacity, transform} = getComputedStyle(popover);
        popover.style.setProperty('--date-picker-from-opacity', opacity);
        popover.style.setProperty('--date-picker-from-transform', transform);
      } else {
        popover.style.removeProperty('--date-picker-from-opacity');
        popover.style.removeProperty('--date-picker-from-transform');
      }
      popover.removeAttribute('data-entering');
      popover.removeAttribute('data-exiting');
      if (motion.matches || popover.closest('[data-reduce-motion="true"]')) {
        complete?.();
        return;
      }
      const state = 'data-' + direction;
      popover.setAttribute(state, 'true');
      const animation = popover.getAnimations().find(item => item.animationName === 'jds-date-picker-' +
        (direction === 'entering' ? 'enter' : 'exit'));
      const finish = () => {
        if (transition !== current) return;
        popover.removeAttribute(state);
        complete?.();
      };
      if (animation) animation.finished.then(finish, finish);
      else finish();
    }

    function tabStops() {
      return [...popover.querySelectorAll(focusable)].filter(element =>
        element.tabIndex >= 0 && !element.matches(':disabled') && element.getClientRects().length
        && !element.closest('[inert], [aria-hidden="true"]'));
    }

    function setOpen(next, restoreFocus = false, notify = true) {
      if (next === open || next && (disabled() || !root.isConnected || root.closest('[inert]'))) return;
      open = next;
      if (open) {
        root.setAttribute('data-open', 'true');
        trigger.setAttribute('data-open', 'true');
        trigger.setAttribute('data-pressed', 'true');
      } else {
        root.removeAttribute('data-open');
        trigger.removeAttribute('data-open');
        trigger.removeAttribute('data-pressed');
      }
      trigger.setAttribute('aria-expanded', String(open));
      if (open) {
        popover.hidden = false;
        popover.inert = false;
        popover.setAttribute('aria-modal', 'true');
        if (popover.showPopover && !popover.matches(':popover-open')) popover.showPopover();
        syncCalendar();
        const reposition = () => position(popover, group);
        reposition();
        activeListeners = new AbortController();
        const {signal} = activeListeners;
        makeOutsideInert(popover, signal);
        const observer = new ResizeObserver(reposition);
        observer.observe(group);
        observer.observe(popover);
        signal.addEventListener('abort', () => observer.disconnect(), {once: true});
        window.addEventListener('resize', reposition, {signal});
        document.addEventListener('scroll', event => {
          if (!popover.contains(event.target)) reposition();
        }, {capture: true, passive: true, signal});
        document.addEventListener('click', event => {
          if (!event.detail) return;
          const {left, right, top, bottom} = popover.getBoundingClientRect();
          const onBackdrop = event.target === popover
            && (event.clientX < left || event.clientX > right || event.clientY < top || event.clientY > bottom);
          if (onBackdrop || !popover.contains(event.target)) {
            event.preventDefault();
            event.stopPropagation();
            setOpen(false, true);
          }
        }, {capture: true, signal});
        animate('entering');
        const cell = calendar.querySelector(slot(calendarSlot + '-cell') + '[tabindex="0"]');
        const initialFocus = calendar.isYearPickerOpen ? tabStops().find(element => element.getAttribute('role') === 'option') : cell;
        (initialFocus || tabStops()[0] || popover).focus({preventScroll: true});
      } else {
        activeListeners?.abort();
        popover.removeAttribute('aria-modal');
        if ((restoreFocus || popover.contains(document.activeElement)) && !disabled()) trigger.focus({preventScroll: true});
        popover.inert = true;
        if (range) syncCalendar();
        calendar.isYearPickerOpen = defaultYearPickerOpen;
        animate('exiting', removePopover);
      }
      if (notify) root.dispatchEvent(new CustomEvent('openchange', {bubbles: true, detail: open}));
    }

    trigger.addEventListener('click', () => setOpen(!open, true));
    root.addEventListener('change', event => {
      if (event.target === root) syncCalendar();
    });
    calendar.addEventListener('change', event => {
      if (event.target !== calendar) return;
      event.stopPropagation();
      if (!range && !syncing && open && event.detail) {
        const time = root.value?.slice(10) || root.dataset.placeholderValue?.slice(10) || '';
        root.value = event.detail + time;
      }
    });
    if (range) {
      const endStored = root.querySelector(':scope > [data-jds-date-range-picker-value="end"]');
      calendar.addEventListener('rangecommit', event => {
        event.stopPropagation();
        if (!open || syncing || disabled()) return;
        const fallbackTime = root.dataset.placeholderValue?.slice(10) || '';
        const endTime = endStored?.value.slice(10) || fallbackTime;
        const startTime = stored.value.slice(10) || fallbackTime;
        const start = event.detail.start + startTime;
        const end = event.detail.end + endTime;
        root.value = {start, end: end < start ? start : end};
        if (root.dataset.closeOnSelect !== 'false') setOpen(false, true);
      });
      const unavailable = root.isDateUnavailable;
      Object.defineProperty(root, 'isDateUnavailable', {
        configurable: true,
        get: () => calendar.isDateUnavailable,
        set: value => { calendar.isDateUnavailable = value; },
      });
      if (typeof unavailable === 'function') root.isDateUnavailable = unavailable;
    } else {
      calendar.addEventListener('click', event => {
        const cell = event.target.closest(slot('calendar-cell'));
        if (open && cell?.getAttribute('aria-disabled') !== 'true' && cell?.dataset.date === calendar.value) {
          setOpen(false, true);
        }
      });
    }
    popover.addEventListener('keydown', event => {
      if (event.defaultPrevented) return;
      if (event.key === 'Escape') {
        event.preventDefault();
        event.stopPropagation();
        setOpen(false, true);
      } else if (event.key === 'Tab') {
        const stops = tabStops();
        const boundary = event.shiftKey ? stops[0] : stops.at(-1);
        const wrap = event.shiftKey ? stops.at(-1) : stops[0];
        if (!stops.includes(document.activeElement) || document.activeElement === boundary) {
          event.preventDefault();
          (wrap || popover).focus({preventScroll: true});
        }
      }
    });

    const syncDisabled = () => {
      trigger.disabled = disabled();
      if (trigger.disabled) trigger.setAttribute('data-disabled', 'true');
      else trigger.removeAttribute('data-disabled');
      if (trigger.disabled) setOpen(false);
    };
    Object.defineProperty(root, 'isOpen', {
      configurable: true,
      get: () => open,
      set: value => setOpen(value === true, true),
    });
    instances.set(root, {syncDisabled, syncCalendar, setOpen});
    syncDisabled();
    syncCalendar();
    if (root.dataset.defaultOpen === 'true') setOpen(true, false, false);
  }

  document.addEventListener('reset', event => {
    if (!(event.target instanceof HTMLFormElement)) return;
    const roots = new Set([...event.target.elements].filter(element => element.matches('[data-jds-date-picker-value], [data-jds-date-range-picker-value]'))
      .map(element => element.closest(selector)));
    queueMicrotask(() => {
      if (event.defaultPrevented) return;
      for (const root of roots) {
        const instance = instances.get(root);
        instance?.setOpen(false);
        instance?.syncCalendar();
      }
    });
  });

  document.querySelectorAll(selector).forEach(connect);
  new MutationObserver(records => {
    for (const {type, target, addedNodes, removedNodes} of records) {
      if (type === 'attributes') {
        if (target.matches(selector)) instances.get(target)?.syncDisabled();
        else if (target.matches('fieldset')) {
          target.querySelectorAll(selector).forEach(root => instances.get(root)?.syncDisabled());
        }
      }
      for (const node of addedNodes) {
        if (!(node instanceof Element)) continue;
        if (node.matches(selector)) connect(node);
        node.querySelectorAll(selector).forEach(connect);
      }
      for (const node of removedNodes) {
        if (!(node instanceof Element) || node.isConnected) continue;
        if (node.matches(selector)) instances.get(node)?.setOpen(false, false, false);
        node.querySelectorAll(selector).forEach(root => instances.get(root)?.setOpen(false, false, false));
      }
    }
  }).observe(document.documentElement, {
    subtree: true, childList: true, attributes: true, attributeFilter: ['disabled', 'data-disabled', 'data-readonly'],
  });
})();
