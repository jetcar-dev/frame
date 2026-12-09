(() => {
  const rootSelector = '[data-slot="dropdown"], [data-slot="context-menu"]';
  const popoverSelector = '[data-slot="dropdown-popover"]';
  const menuSelector = '[data-slot="dropdown-menu"]';
  const itemSelector = '[data-slot="menu-item"]';
  const sectionSelector = '[data-slot="menu-section"]';
  const submenuSelector = '[data-slot="dropdown-submenu-trigger"]';
  const disabledSelector = ':disabled, [aria-disabled="true"], [data-disabled="true"], [data-pending="true"]';
  const roots = new WeakSet();
  const panels = new WeakMap();
  const contextPanels = new WeakMap();
  const selections = new WeakMap();
  const reduceMotion = matchMedia('(prefers-reduced-motion: reduce)');
  const touchOnly = matchMedia('(hover: none) and (pointer: coarse)');
  let keyboard = false;
  let current;
  let outsidePress;
  let nextId = 0;
  const contextResize = new ResizeObserver(entries => {
    for (const {target} of entries) {
      const panel = contextPanels.get(target);
      if (panel?.open) place(panel);
    }
  });

  document.addEventListener('keydown', event => {
    if (!['Shift', 'Control', 'Alt', 'Meta'].includes(event.key)) keyboard = true;
  }, true);
  function usePointer() {
    keyboard = false;
    for (const panel of current?.openPanels ?? []) {
      const focused = panel.menu.querySelector('[data-focus-visible="true"]');
      if (focused) delete focused.dataset.focusVisible;
    }
  }

  document.addEventListener('pointerdown', event => {
    usePointer();
    outsidePress = null;
    if (!current || event.button !== 0) return;
    if (current.context) {
      if (![...current.openPanels].some(panel => panel.popover.contains(event.target))) {
        current.request(false, null, false);
      }
      return;
    }
    const {element, popover} = current;
    let backdrop = false;
    if (event.target === popover) {
      const bounds = popover.getBoundingClientRect();
      backdrop = event.clientX < bounds.left || event.clientX > bounds.right
        || event.clientY < bounds.top || event.clientY > bounds.bottom;
    }
    if (backdrop || !element.contains(event.target)) {
      outsidePress = current;
      event.preventDefault();
    }
  }, true);
  document.addEventListener('pointercancel', () => { outsidePress = null; }, true);
  document.addEventListener('click', event => {
    if (!outsidePress || event.detail === 0) return;
    const root = outsidePress;
    outsidePress = null;
    if (current !== root) return;
    event.preventDefault();
    event.stopImmediatePropagation();
    root.request(false, null, true);
  }, true);
  document.addEventListener('pointermove', event => {
    if (keyboard && event.pointerType !== 'touch') usePointer();
  }, true);

  for (const type of ['pointerup', 'pointercancel']) {
    document.addEventListener(type, () => {
      for (const panel of current?.openPanels ?? []) {
        const item = panel.menu.querySelector('[data-pressed="true"]');
        if (item) delete item.dataset.pressed;
      }
    }, true);
  }

  function items(menu) {
    return [...menu.querySelectorAll(itemSelector)].filter(item => item.closest(menuSelector) === menu);
  }

  function selectable(menu) {
    return items(menu).filter(item => !item.matches(disabledSelector) && !item.closest('[hidden]'));
  }

  function selectionScope(item, menu) {
    const section = item.closest(sectionSelector);
    return section?.closest(menuSelector) === menu && section.dataset.selectionMode ? section : menu;
  }

  function itemKey(item) {
    return item.id || item.dataset.textValue || item.textContent.trim();
  }

  function assignKeys(scope, menu, keys) {
    const scoped = items(menu).filter(item => selectionScope(item, menu) === scope);
    const mode = scope.dataset.selectionMode;
    const selected = new Set(Array.from(keys ?? [], String));
    const next = [...new Set(scoped.map(itemKey).filter(key => selected.has(key)))];
    if (mode === 'single') next.splice(1);
    if (mode === 'none') next.length = 0;
    selections.set(scope, next);
    for (const item of scoped) {
      const branch = item.dataset.hasSubmenu === 'true';
      const role = branch || mode === 'none' ? 'menuitem' : (mode === 'single' ? 'menuitemradio' : 'menuitemcheckbox');
      const checked = role !== 'menuitem' && next.includes(itemKey(item));
      item.setAttribute('role', role);
      item.dataset.selectionMode = role === 'menuitem' ? 'none' : mode;
      item.toggleAttribute('aria-checked', role !== 'menuitem');
      if (role !== 'menuitem') item.setAttribute('aria-checked', String(checked));
      if (checked) item.dataset.selected = 'true';
      else delete item.dataset.selected;
    }
  }

  function configureMenu(menu) {
    const disabledKeys = new Map([[menu, new Set(JSON.parse(menu.dataset.disabledKeys || '[]').map(String))]]);
    for (const item of items(menu)) {
      const section = item.closest(sectionSelector);
      if (section && !disabledKeys.has(section)) {
        disabledKeys.set(section, new Set(JSON.parse(section.dataset.disabledKeys || '[]').map(String)));
      }
      if (disabledKeys.get(menu).has(itemKey(item)) || disabledKeys.get(section)?.has(itemKey(item))) {
        item.dataset.disabled = 'true';
        item.setAttribute('aria-disabled', 'true');
      }
      for (const [slot, attribute] of [['label', 'aria-labelledby'], ['description', 'aria-describedby']]) {
        const text = item.querySelector('[data-slot="' + slot + '"]');
        if (text && !item.hasAttribute(attribute) && (slot !== 'label' || !item.hasAttribute('aria-label'))) {
          text.id ||= 'jds-menu-' + slot + '-' + ++nextId;
          item.setAttribute(attribute, text.id);
        }
      }
    }
    for (const section of menu.querySelectorAll(sectionSelector)) {
      if (section.closest(menuSelector) !== menu || section.hasAttribute('aria-label') || section.hasAttribute('aria-labelledby')) continue;
      const header = section.querySelector(':scope > [data-slot="header"]');
      if (header) {
        header.id ||= 'jds-menu-header-' + ++nextId;
        section.setAttribute('aria-labelledby', header.id);
      }
    }
    for (const scope of new Set([menu, ...items(menu).map(item => selectionScope(item, menu))])) {
      if (!selections.has(scope)) {
        const initial = scope.selectedKeys ?? JSON.parse(scope.dataset.selectedKeys || '[]');
        Object.defineProperty(scope, 'selectedKeys', {
          configurable: true,
          get: () => [...selections.get(scope)],
          set: keys => assignKeys(scope, menu, keys),
        });
        scope.selectedKeys = initial;
      } else assignKeys(scope, menu, scope.selectedKeys);
    }
  }

  function place(panel) {
    const {popover, trigger, parent} = panel;
    const context = !parent && panel.root.context;
    const point = context ? panel.root.point : null;
    const anchor = point
      ? {left: point.x, right: point.x, top: point.y, bottom: point.y, height: 0, width: 0}
      : trigger.getBoundingClientRect();
    const rtl = getComputedStyle(trigger).direction === 'rtl';
    const [placement, align = 'center'] = (popover.dataset.preferredPlacement
      || (parent ? (rtl ? 'left top' : 'right top') : 'bottom start')).split(' ');
    const requested = placement === 'start' ? (rtl ? 'right' : 'left')
      : placement === 'end' ? (rtl ? 'left' : 'right') : placement;
    const viewport = window.visualViewport;
    const inset = panel.root.context ? 12 : 8;
    const left = (viewport?.offsetLeft ?? 0) + inset;
    const top = (viewport?.offsetTop ?? 0) + inset;
    const right = left + (viewport?.width ?? innerWidth) - 2 * inset;
    const bottom = top + (viewport?.height ?? innerHeight) - 2 * inset;
    const offset = Number(popover.dataset.offset ?? (context ? 2 : panel.root.context ? 12 : 8));
    const room = {top: anchor.top - top, bottom: bottom - anchor.bottom, left: anchor.left - left, right: right - anchor.right};
    const opposite = {top: 'bottom', bottom: 'top', left: 'right', right: 'left'};
    let side = opposite[requested] ? requested : 'bottom';
    const vertical = side === 'top' || side === 'bottom';
    const naturalHeight = popover.scrollHeight;
    const size = vertical ? naturalHeight : popover.offsetWidth;
    if (room[side] < size + offset && room[opposite[side]] > room[side]) side = opposite[side];
    popover.style.maxHeight = Math.max(0, vertical ? room[side] - offset : bottom - top) + 'px';
    const style = getComputedStyle(popover);
    const width = parseFloat(style.width) || popover.offsetWidth;
    const height = parseFloat(style.height) || popover.offsetHeight;
    const start = align === (rtl ? 'right' : 'left') || align === 'start' && !rtl || align === 'end' && rtl;
    const end = align === (rtl ? 'left' : 'right') || align === 'end' && !rtl || align === 'start' && rtl;
    let x = start ? anchor.left : end ? anchor.right - width : anchor.left + (anchor.width - width) / 2;
    let y = align === 'top' ? anchor.top : align === 'bottom' ? anchor.bottom - height : anchor.top + (anchor.height - height) / 2;
    if (vertical) y = side === 'top' ? anchor.top - height - offset : anchor.bottom + offset;
    else x = side === 'left' ? anchor.left - width - offset : anchor.right + offset;
    x = Math.max(left, Math.min(x, right - width));
    y = Math.max(top, Math.min(y, bottom - height));
    popover.style.left = x + 'px';
    popover.style.top = y + 'px';
    popover.style.transformOrigin = point
      ? Math.max(0, Math.min(width, point.x - x)) + 'px ' + Math.max(0, Math.min(height, point.y - y)) + 'px'
      : vertical
      ? Math.max(0, Math.min(width, anchor.left + anchor.width / 2 - x)) + 'px ' + (side === 'top' ? 'bottom' : 'top')
      : (side === 'left' ? 'right' : 'left') + ' ' + Math.max(0, Math.min(height, anchor.top + anchor.height / 2 - y)) + 'px';
    popover.dataset.placement = side;
  }

  function animate(panel, entering, startStyle) {
    const {popover} = panel;
    const previous = panel.animation;
    previous?.cancel();
    panel.animation = null;
    const reduced = reduceMotion.matches || popover.closest('[data-reduce-motion="true"]');
    const key = entering ? 'entering' : 'exiting';
    popover.dataset[key] = 'true';
    const direction = {bottom: '0, -4px', top: '0, 4px', left: '4px, 0', right: '-4px, 0'};
    const context = panel.root.context;
    const normal = {opacity: 1, transform: 'none', ...(context ? {filter: 'none'} : {})};
    const enter = context
      ? {opacity: 0, transform: 'translate3d(' + direction[popover.dataset.placement] + ', 0) scale3d(.9, .9, .9)', filter: 'blur(0px)'}
      : {opacity: 0, transform: 'translate(' + direction[popover.dataset.placement] + ') scale(.9)'};
    const exit = context
      ? {opacity: 0, transform: 'scale3d(.95, .95, .95)', filter: 'blur(0px)'}
      : {opacity: 0, transform: 'scale(.95)'};
    const frames = entering
      ? [startStyle ?? enter, normal]
      : [startStyle ?? normal, exit];
    const finish = () => {
      delete popover.dataset[key];
      if (!entering) {
        if (popover.matches(':popover-open')) popover.hidePopover();
        popover.hidden = true;
      }
    };
    if (reduced || entering && touchOnly.matches && !panel.root.context) {
      finish();
      return;
    }
    const easing = context ? 'ease' : getComputedStyle(popover).getPropertyValue('--jds-ease-smooth').trim() || 'ease';
    const animation = popover.animate(frames, {duration: entering ? 150 : 100, easing});
    panel.animation = animation;
    animation.finished.then(() => {
      if (panel.animation === animation) {
        panel.animation = null;
        finish();
      }
    }, () => {});
  }

  function snapshot(panel) {
    if (!panel.animation) return;
    const style = getComputedStyle(panel.popover);
    return {opacity: style.opacity, transform: style.transform};
  }

  function focusItem(panel, item) {
    (item ?? panel.menu).focus({preventScroll: true});
    if (!item) return;
    const container = panel.popover.getBoundingClientRect();
    const row = item.getBoundingClientRect();
    if (row.top < container.top + 4) panel.popover.scrollTop += row.top - container.top - 4;
    else if (row.bottom > container.bottom - 4) panel.popover.scrollTop += row.bottom - container.bottom + 4;
  }

  function show(panel, focus) {
    if (panel.open) {
      if (focus === 'menu') focusItem(panel);
      else if (focus) focusItem(panel, focus === 'last' ? selectable(panel.menu).at(-1) : selectable(panel.menu)[0]);
      return;
    }
    if (panel.parent) {
      if (panel.parent.child && panel.parent.child !== panel) hide(panel.parent.child, false);
      panel.parent.child = panel;
    }
    const interrupted = snapshot(panel);
    panel.open = true;
    panel.root.openPanels.add(panel);
    configureMenu(panel.menu);
    delete panel.popover.dataset.exiting;
    panel.popover.hidden = false;
    panel.popover.inert = false;
    if (!panel.popover.matches(':popover-open')) panel.popover.showPopover?.();
    place(panel);
    if (panel.root.context) contextResize.observe(panel.popover);
    panel.trigger.setAttribute('aria-expanded', 'true');
    animate(panel, true, interrupted);
    if (focus === 'menu') focusItem(panel);
    else if (focus) focusItem(panel, focus === 'last' ? selectable(panel.menu).at(-1) : selectable(panel.menu)[0]);
  }

  function hide(panel, restore) {
    if (!panel.open) return;
    clearTimeout(panel.hoverTimer);
    if (panel.child) hide(panel.child, false);
    const interrupted = snapshot(panel);
    panel.open = false;
    if (panel.root.context) contextResize.unobserve(panel.popover);
    panel.root.openPanels.delete(panel);
    if (panel.parent) panel.parent.child = null;
    panel.trigger.setAttribute('aria-expanded', 'false');
    if (restore) {
      const target = !panel.parent && panel.root.context && panel.root.focusReturn?.isConnected
        ? panel.root.focusReturn : panel.trigger;
      target.focus({preventScroll: true});
    }
    for (const item of items(panel.menu)) {
      delete item.dataset.hovered;
      delete item.dataset.pressed;
    }
    panel.popover.inert = true;
    delete panel.popover.dataset.entering;
    animate(panel, false, interrupted);
  }

  function activate(panel, item, event) {
    if (item.matches(disabledSelector)) {
      event.preventDefault();
      return;
    }
    const child = panels.get(item.parentElement);
    if (child?.trigger === item) {
      event.preventDefault();
      show(child, keyboard ? 'first' : 'menu');
      return;
    }
    const {menu, root} = panel;
    const key = itemKey(item);
    if (!item.dispatchEvent(new CustomEvent('action', {bubbles: true, cancelable: true, detail: {key}}))) {
      event.preventDefault();
      return;
    }
    const scope = selectionScope(item, menu);
    const mode = scope.dataset.selectionMode;
    if (mode !== 'none') {
      const selected = scope.selectedKeys;
      const next = selected.includes(key) ? selected.filter(value => value !== key)
        : mode === 'single' ? [key] : [...selected, key];
      if (next.length || scope.dataset.disallowEmptySelection !== 'true') {
        if (scope.dataset.controlled !== 'true') scope.selectedKeys = next;
        scope.dispatchEvent(new CustomEvent('selectionchange', {bubbles: true, detail: {selectedKeys: next}}));
      }
    }
    const defaultClose = item.hasAttribute('href') || (panel.activationKey
      ? panel.activationKey === 'Enter' || mode === 'none'
      : mode !== 'multiple');
    if ((menu.dataset.closeOnSelect ?? String(defaultClose)) === 'true') root.request(false, null, true);
  }

  function onMenuKey(panel, event) {
    if (event.target.closest(menuSelector) !== panel.menu || event.defaultPrevented) return;
    const choices = selectable(panel.menu);
    const item = event.target.closest(itemSelector);
    const index = choices.indexOf(item);
    const rtl = getComputedStyle(panel.menu).direction === 'rtl';
    const forward = rtl ? 'ArrowLeft' : 'ArrowRight';
    const backward = rtl ? 'ArrowRight' : 'ArrowLeft';
    const child = panels.get(item?.parentElement);
    const {key} = event;
    let target;
    if (key === 'Tab') {
      if (panel.root.context) {
        panel.root.request(false, null, true);
        return;
      }
      event.preventDefault();
      event.stopPropagation();
      return;
    }
    if (event.ctrlKey || event.metaKey) return;
    if (key === 'Escape' || key === backward && panel.parent) {
      if (panel.parent) hide(panel, true);
      else panel.root.request(false, null, true);
    } else if (key === forward && child?.trigger === item && !item.matches(disabledSelector)) {
      show(child, 'first');
    } else if ((key === 'Enter' || key === ' ') && item) {
      if (!event.repeat) {
        panel.activationKey = key;
        try {
          item.click();
        } finally {
          panel.activationKey = null;
        }
      }
    } else if (key === 'ArrowDown' || key === 'ArrowUp') {
      const offset = key === 'ArrowDown' ? 1 : -1;
      target = choices[index < 0 && offset < 0 ? choices.length - 1 : (index + offset + choices.length) % choices.length];
    } else if (key === 'Home' || key === 'End') {
      target = key === 'Home' ? choices[0] : choices.at(-1);
    } else if (key.length === 1 && !event.altKey && key !== ' ') {
      clearTimeout(panel.typeTimer);
      panel.query = (panel.query ?? '') + key.toLocaleLowerCase();
      panel.typeTimer = setTimeout(() => { panel.query = ''; }, 500);
      const query = /^([\s\S])\1+$/.test(panel.query) ? panel.query[0] : panel.query;
      target = [...choices.slice(index + 1), ...choices.slice(0, index + 1)].find(option => {
        const value = option.dataset.textValue ?? option.querySelector('[data-slot="label"]')?.textContent ?? option.textContent;
        return value.trim().toLocaleLowerCase().startsWith(query);
      });
    } else return;
    event.preventDefault();
    event.stopPropagation();
    if (target) focusItem(panel, target);
  }

  function connectPanel(element, root, parent) {
    const trigger = element.querySelector(parent ? ':scope > ' + itemSelector
      : root.context ? ':scope > [data-slot="context-menu-trigger"]'
      : ':scope > [data-slot="dropdown-trigger"], :scope > button, :scope > [role="button"]');
    const popover = element.querySelector(':scope > ' + popoverSelector);
    const menu = popover?.querySelector(':scope > ' + menuSelector);
    if (!trigger || !menu) return null;
    const panel = {root, parent, trigger, popover, menu, open: false};
    panels.set(element, panel);
    if (root.context) contextPanels.set(popover, panel);
    menu.id ||= 'jds-dropdown-menu-' + ++nextId;
    if (!menu.hasAttribute('aria-label') && !menu.hasAttribute('aria-labelledby')) {
      trigger.id ||= 'jds-dropdown-trigger-' + ++nextId;
      const label = trigger.querySelector('[data-slot="label"]');
      if (label) label.id ||= 'jds-menu-label-' + ++nextId;
      menu.setAttribute('aria-labelledby', label?.id ?? trigger.id);
    }
    trigger.setAttribute('aria-haspopup', 'menu');
    trigger.setAttribute('aria-controls', menu.id);
    trigger.setAttribute('aria-expanded', 'false');
    if (parent) trigger.dataset.hasSubmenu = 'true';
    if (!parent && element.dataset.trigger === 'long-press') attachLongPress(panel);
    for (const branch of menu.querySelectorAll(submenuSelector)) {
      if (branch.closest(menuSelector) === menu) connectPanel(branch, root, panel);
    }
    configureMenu(menu);
    menu.addEventListener('keydown', event => onMenuKey(panel, event));
    menu.addEventListener('click', event => {
      if (event.target.closest(menuSelector) !== menu || event.defaultPrevented) return;
      const item = event.target.closest(itemSelector);
      if (item) activate(panel, item, event);
    });
    menu.addEventListener('pointerdown', event => {
      const item = event.target.closest(itemSelector);
      if (event.button === 0 && item?.closest(menuSelector) === menu && !item.matches(disabledSelector)) {
        item.dataset.pressed = 'true';
      }
    });
    menu.addEventListener('focusin', event => {
      if (event.target.closest(menuSelector) !== menu || !event.target.matches(itemSelector)) return;
      event.target.dataset.focused = 'true';
      if (keyboard) event.target.dataset.focusVisible = 'true';
      if (panel.child && panel.child.trigger !== event.target) hide(panel.child, false);
    });
    menu.addEventListener('focusout', event => {
      delete event.target.dataset.focused;
      delete event.target.dataset.focusVisible;
    });
    menu.addEventListener('pointerover', event => {
      if (event.pointerType === 'touch' || event.target.closest(menuSelector) !== menu) return;
      const item = event.target.closest(itemSelector);
      if (!item || item.contains(event.relatedTarget) || item.matches(disabledSelector)) return;
      const focusOnHover = !keyboard;
      usePointer();
      item.dataset.hovered = 'true';
      const child = panels.get(item.parentElement);
      if (panel.child && panel.child !== child) {
        const previous = panel.child;
        clearTimeout(previous.hoverTimer);
        previous.hoverTimer = setTimeout(() => {
          if (focusOnHover && !keyboard && item.dataset.hovered === 'true') focusItem(panel, item);
          else hide(previous, previous.popover.contains(document.activeElement));
        }, 200);
      } else if (focusOnHover && !child?.open) focusItem(panel, item);
      if (child?.trigger === item) {
        clearTimeout(child.hoverTimer);
        if (!child.open) child.hoverTimer = setTimeout(() => show(child), 200);
      }
    });
    menu.addEventListener('pointerout', event => {
      const item = event.target.closest(itemSelector);
      if (item?.closest(menuSelector) !== menu || item.contains(event.relatedTarget)) return;
      delete item.dataset.hovered;
      delete item.dataset.pressed;
      const child = panels.get(item?.parentElement);
      if (child && !child.open) clearTimeout(child.hoverTimer);
    });
    popover.addEventListener('pointerenter', () => clearTimeout(panel.hoverTimer));
    return panel;
  }

  function attachLongPress({root, trigger}) {
    let timeout;
    let origin;
    trigger.addEventListener('pointerdown', event => {
      if (event.button !== 0 || trigger.matches(disabledSelector)) return;
      origin = {x: event.clientX, y: event.clientY};
      timeout = setTimeout(() => root.request(true, 'first'), 500);
    });
    trigger.addEventListener('pointermove', event => {
      if (origin && Math.hypot(event.clientX - origin.x, event.clientY - origin.y) > 10) clearTimeout(timeout);
    });
    for (const event of ['pointerup', 'pointerleave', 'pointercancel']) {
      trigger.addEventListener(event, () => clearTimeout(timeout));
    }
    trigger.addEventListener('contextmenu', event => event.preventDefault());
  }

  function attachContextMenu(panel) {
    const {root, trigger} = panel;
    let press;
    let suppressClickUntil = 0;
    const disabled = () => root.element.matches(disabledSelector) || trigger.matches(disabledSelector);
    const own = event => event.target.closest(rootSelector) === root.element;
    const cancelPress = () => {
      clearTimeout(press?.timeout);
      press = null;
    };
    function openAt(point, focus, source) {
      if (!panel.open) root.focusReturn = source;
      root.point = point;
      if (panel.open) {
        if (panel.child) hide(panel.child, false);
        place(panel);
        show(panel, focus);
      } else root.request(true, focus);
    }

    trigger.addEventListener('contextmenu', event => {
      if (!own(event) || disabled() || event.defaultPrevented) return;
      event.preventDefault();
      if (press?.opened || event.pointerType === 'touch' && performance.now() < suppressClickUntil) return;
      cancelPress();
      const active = document.activeElement;
      const viaKeyboard = event.button === 0 && !event.pointerType;
      const anchor = (trigger.contains(active) ? active : trigger).getBoundingClientRect();
      const point = viaKeyboard ? {x: anchor.left, y: anchor.bottom} : {x: event.clientX, y: event.clientY};
      openAt(point, viaKeyboard ? 'first' : 'menu', trigger.contains(active) ? active : trigger);
    });
    trigger.addEventListener('keydown', event => {
      if (!own(event) || disabled() || event.defaultPrevented || event.repeat) return;
      const mac = /Mac|iPhone|iPad/.test(navigator.userAgent);
      if (event.key !== 'ContextMenu' && !(event.shiftKey && event.key === 'F10')
        && !(mac && event.ctrlKey && event.key === 'Enter')) return;
      event.preventDefault();
      const anchor = event.target.getBoundingClientRect();
      const rtl = getComputedStyle(trigger).direction === 'rtl';
      openAt({x: rtl ? anchor.right : anchor.left, y: anchor.bottom}, 'first', event.target);
    });
    trigger.addEventListener('pointerdown', event => {
      if (!own(event) || event.pointerType !== 'touch' || !event.isPrimary
        || event.defaultPrevented || disabled()) return;
      cancelPress();
      suppressClickUntil = 0;
      const touch = {id: event.pointerId, x: event.clientX, y: event.clientY};
      press = touch;
      touch.timeout = setTimeout(() => {
        if (disabled() || !trigger.isConnected) return;
        touch.opened = true;
        suppressClickUntil = Infinity;
        openAt({x: touch.x, y: touch.y}, 'menu', trigger);
      }, 500);
    });
    trigger.addEventListener('pointermove', event => {
      if (press?.id === event.pointerId && !press.opened
        && Math.hypot(event.clientX - press.x, event.clientY - press.y) > 10) cancelPress();
    });
    for (const type of ['pointerup', 'pointercancel', 'pointerleave']) {
      trigger.addEventListener(type, event => {
        if (press?.id !== event.pointerId) return;
        cancelPress();
        if (suppressClickUntil === Infinity) suppressClickUntil = performance.now() + 400;
      });
    }
    trigger.addEventListener('click', event => {
      if (performance.now() >= suppressClickUntil || event.detail === 0) return;
      suppressClickUntil = 0;
      event.preventDefault();
      event.stopImmediatePropagation();
    }, true);
  }

  function connect(element) {
    if (roots.has(element)) return;
    const root = {element, context: element.dataset.slot === 'context-menu', openPanels: new Set()};
    const panel = connectPanel(element, root);
    if (!panel) return;
    root.popover = panel.popover;
    roots.add(element);
    let desiredFocus;
    let restoreFocus = false;
    Object.defineProperty(element, 'isOpen', {
      configurable: true,
      get: () => panel.open,
      set: open => {
        if (open) {
          if (root.context && (element.matches(disabledSelector) || panel.trigger.matches(disabledSelector))) return;
          if (current && current !== root) current.close();
          current = root;
          show(panel, desiredFocus ?? (root.context ? 'first' : undefined));
        } else root.close(restoreFocus || panel.popover.contains(document.activeElement));
      },
    });
    root.close = restore => {
      for (const branch of element.querySelectorAll(submenuSelector)) clearTimeout(panels.get(branch)?.hoverTimer);
      hide(panel, restore);
      root.point = null;
      root.focusReturn = null;
      if (current === root) current = null;
    };
    root.request = (open, focus, restore) => {
      if (open === panel.open) return;
      desiredFocus = focus;
      restoreFocus = restore;
      if (element.dataset.controlled !== 'true') element.isOpen = open;
      element.dispatchEvent(new CustomEvent('openchange', {bubbles: true, detail: {isOpen: open}}));
      desiredFocus = undefined;
      restoreFocus = false;
    };
    const {trigger} = panel;
    if (root.context) {
      element.open = (position) => {
        if (!panel.open) root.focusReturn = document.activeElement !== document.body ? document.activeElement : trigger;
        root.point = Number.isFinite(position?.x) && Number.isFinite(position?.y)
          ? {x: position.x, y: position.y} : null;
        if (panel.open) place(panel);
        else element.isOpen = true;
      };
      element.close = () => { element.isOpen = false; };
      attachContextMenu(panel);
      if (element.dataset.defaultOpen === 'true') element.isOpen = true;
      return;
    }
    let openedOnPointerDown = false;
    trigger.addEventListener('pointerdown', event => {
      openedOnPointerDown = false;
      if (event.button !== 0 || event.pointerType === 'touch' || event.defaultPrevented
        || panel.open || element.dataset.trigger === 'long-press' || trigger.matches(disabledSelector)) return;
      event.preventDefault();
      trigger.focus({preventScroll: true});
      root.request(true, 'menu');
      openedOnPointerDown = true;
    });
    trigger.addEventListener('pointercancel', () => { openedOnPointerDown = false; });
    trigger.addEventListener('click', event => {
      if (trigger.matches(disabledSelector) || event.defaultPrevented) return;
      if (event.detail > 0 && openedOnPointerDown) {
        openedOnPointerDown = false;
        return;
      }
      if (element.dataset.trigger !== 'long-press' || event.detail === 0) {
        root.request(!panel.open, event.detail === 0 ? 'first' : 'menu', true);
      }
    });
    trigger.addEventListener('keydown', event => {
      if (trigger.matches(disabledSelector)) return;
      const isLongPress = element.dataset.trigger === 'long-press';
      const isArrow = event.key === 'ArrowDown' || event.key === 'ArrowUp';
      const isPress = event.key === 'Enter' || event.key === ' ';
      if (isLongPress && isPress && !event.altKey) {
        event.preventDefault();
        return;
      }
      if (isArrow && (!isLongPress || event.altKey) || isLongPress && isPress && event.altKey) {
        event.preventDefault();
        event.stopPropagation();
        const focus = event.key === 'ArrowUp' ? 'last' : 'first';
        if (panel.open) show(panel, focus);
        else root.request(true, focus);
      } else if (event.key === 'Escape' && panel.open) {
        event.preventDefault();
        root.request(false, null, true);
      }
    });
    if (element.dataset.defaultOpen === 'true') element.isOpen = true;
  }

  const reflow = () => {
    for (const panel of current?.openPanels ?? []) place(panel);
  };
  window.addEventListener('resize', reflow);
  window.addEventListener('scroll', reflow, {capture: true, passive: true});
  window.visualViewport?.addEventListener('resize', reflow);
  window.visualViewport?.addEventListener('scroll', reflow);
  function visit(node) {
    if (!(node instanceof Element)) return;
    if (node.matches(rootSelector)) connect(node);
    node.querySelectorAll(rootSelector).forEach(connect);
  }
  visit(document.documentElement);
  new MutationObserver(records => {
    if (current && !current.element.isConnected) current.close();
    for (const {target, addedNodes} of records) {
      const root = target instanceof Element && target.closest(rootSelector);
      if (root) {
        connect(root);
        const menu = target.closest(menuSelector);
        if (menu) configureMenu(menu);
      }
      addedNodes.forEach(visit);
    }
  }).observe(document.documentElement, {childList: true, subtree: true});
})();
