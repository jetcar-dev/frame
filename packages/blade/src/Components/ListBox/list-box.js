(() => {
  const selector = '[data-slot="list-box"][data-jds-list-box]';
  const itemSelector = '[data-slot="list-box-item"][role="option"]';
  const lists = new WeakSet();
  const key = item => item.dataset.key;

  function flag(element, name, enabled) {
    if (enabled) element.setAttribute(name, 'true');
    else element.removeAttribute(name);
  }

  function connect(list) {
    if (lists.has(list)) return;
    lists.add(list);
    const mode = list.dataset.selectionMode;
    const multiple = mode === 'multiple';
    const replaces = list.dataset.selectionBehavior === 'replace';
    const required = list.dataset.disallowEmptySelection === 'true';
    const collator = new Intl.Collator(list.closest('[lang]')?.lang || undefined, {usage: 'search', sensitivity: 'base'});
    const earlyValue = list.value;
    const earlyKeys = list.selectedKeys;
    const owned = element => element?.closest('[data-slot="list-box"]') === list;
    const target = element => {
      const item = element.closest(itemSelector);
      return owned(item) ? item : null;
    };
    let items = [];
    let selected = new Set(JSON.parse(list.dataset.selectedKeys || '[]'));
    let active;
    let pressed;
    let pressedKey;
    let mouseSelection;
    let anchor;
    let rangeBase;
    let typed = '';
    let lastType = 0;
    let sectionNumber = 0;
    const enabled = () => items.filter(item => !item.closest('[hidden]') && item.dataset.disabled !== 'true');
    const emit = (event, detail) => list.dispatchEvent(new CustomEvent(event, {bubbles: true, detail}));

    function setPressed(item, keyboardKey) {
      if (pressed) flag(pressed, 'data-pressed', false);
      pressed = item;
      pressedKey = keyboardKey;
      if (item) flag(item, 'data-pressed', true);
    }

    function renderSelection() {
      for (const item of items) {
        const chosen = selected.has(key(item));
        if (mode === 'none') item.removeAttribute('aria-selected');
        else item.setAttribute('aria-selected', String(chosen));
        flag(item, 'data-selected', chosen);
        const indicator = item.querySelector('[data-slot="list-box-item-indicator"]');
        if (indicator) flag(indicator, 'data-visible', chosen);
      }
    }

    function setSelection(keys, notify = true) {
      if (mode === 'none') return;
      const known = new Set(items.map(key));
      const next = new Set(Array.from(keys, String).filter(value => known.has(value)));
      if (!multiple && next.size > 1) {
        const first = next.values().next().value;
        next.clear();
        next.add(first);
      }
      if (notify && required && !next.size && selected.size) return;
      const changed = next.size !== selected.size || [...next].some(value => !selected.has(value));
      selected = next;
      renderSelection();
      if (notify && changed) emit('change', list.value);
    }

    function setActive(item, focus = false) {
      if (active && active !== item) {
        active.tabIndex = -1;
        flag(active, 'data-focused', false);
        flag(active, 'data-focus-visible', false);
      }
      active = item;
      list.tabIndex = item ? -1 : 0;
      if (!item) return;
      item.tabIndex = 0;
      if (focus) item.focus();
    }

    function refresh() {
      const disabled = new Set(JSON.parse(list.dataset.disabledKeys || '[]'));
      items = [...list.querySelectorAll(itemSelector)].filter(owned);
      for (const item of items) {
        const unavailable = item.dataset.jdsItemDisabled === 'true' || disabled.has(key(item));
        flag(item, 'data-disabled', unavailable);
        flag(item, 'aria-disabled', unavailable);
        if (mode === 'none') delete item.dataset.selectionMode;
        else item.dataset.selectionMode = mode;
        const label = item.querySelector('[data-slot="label"]');
        const itemId = list.id + '-option-' + encodeURIComponent(key(item));
        if (label && !item.hasAttribute('aria-label') && !item.hasAttribute('aria-labelledby')) {
          label.id ||= itemId + '-label';
          item.setAttribute('aria-labelledby', label.id);
        }
        const description = item.querySelector('[data-slot="description"]');
        if (description && !item.hasAttribute('aria-describedby')) {
          description.id ||= itemId + '-description';
          item.setAttribute('aria-describedby', description.id);
        }
        item.tabIndex = -1;
      }
      for (const section of [...list.querySelectorAll('[data-slot="list-box-section"]')].filter(owned)) {
        const header = section.querySelector(':scope > [data-slot="header"]');
        if (!header) continue;
        if (!header.id) header.id = list.id + '-section-' + ++sectionNumber;
        if (!section.hasAttribute('aria-label') && !section.hasAttribute('aria-labelledby')) {
          section.setAttribute('aria-labelledby', header.id);
        }
      }
      if (mode === 'none') renderSelection();
      else setSelection(selected, false);
      const candidates = enabled();
      if (candidates.includes(active)) setActive(active);
      else setActive(candidates.find(item => selected.has(key(item))) || candidates[0]);
    }

    function extendSelection(item) {
      const candidates = enabled();
      if (!candidates.includes(anchor)) anchor = active || item;
      rangeBase ??= new Set(selected);
      const from = candidates.indexOf(anchor);
      const to = candidates.indexOf(item);
      setSelection([...rangeBase, ...candidates.slice(Math.min(from, to), Math.max(from, to) + 1).map(key)]);
    }

    function selectItem(item, event) {
      if (!enabled().includes(item)) return;
      if (mode === 'none') {
        emit('action', key(item));
        return;
      }
      if (multiple && event.shiftKey) {
        extendSelection(item);
        return;
      }

      anchor = item;
      rangeBase = null;
      const value = key(item);
      if (replaces && !(multiple && (event.ctrlKey || event.metaKey))) {
        setSelection([value]);
      } else if (selected.has(value)) setSelection([...selected].filter(key => key !== value));
      else setSelection(multiple ? [...selected, value] : [value]);
    }

    Object.defineProperties(list, {
      selectedKeys: {
        configurable: true,
        get: () => [...selected],
        set: keys => { if (Array.isArray(keys) || keys instanceof Set) setSelection(keys); },
      },
      value: {
        configurable: true,
        get: () => multiple ? [...selected] : selected.values().next().value ?? null,
        set(value) {
          if (value === null || typeof value === 'string') setSelection(value ? [value] : []);
          else if (multiple && Array.isArray(value)) setSelection(value);
        },
      },
    });

    list.addEventListener('focusin', event => {
      const item = target(event.target);
      if (!item) return;
      setActive(item);
      flag(item, 'data-focused', true);
      flag(item, 'data-focus-visible', item.matches(':focus-visible'));
    });
    list.addEventListener('focusout', event => {
      const item = target(event.target);
      if (!item) return;
      if (pressed === item && pressedKey) setPressed();
      flag(item, 'data-focused', false);
      flag(item, 'data-focus-visible', false);
      if (!list.contains(event.relatedTarget)) {
        const preferred = enabled().find(item => selected.has(key(item)));
        if (preferred) setActive(preferred);
      }
    });
    list.addEventListener('pointerover', event => {
      const item = target(event.target);
      if (event.pointerType !== 'touch' && item && item.dataset.disabled !== 'true') flag(item, 'data-hovered', true);
    });
    list.addEventListener('pointerout', event => {
      const item = target(event.target);
      if (!item || item.contains(event.relatedTarget)) return;
      flag(item, 'data-hovered', false);
      if (pressed === item && !pressedKey) setPressed();
    });
    list.addEventListener('pointerdown', event => {
      mouseSelection = null;
      const item = target(event.target);
      if (!item || item.dataset.disabled === 'true' || event.button !== 0) return;
      flag(item, 'data-focus-visible', false);
      setPressed(item);
      if (mode !== 'none' && event.pointerType === 'mouse') {
        selectItem(item, event);
        mouseSelection = item;
      }
    });
    const endPointerPress = () => { if (pressed && !pressedKey) setPressed(); };
    list.addEventListener('pointerup', endPointerPress);
    list.addEventListener('pointercancel', endPointerPress);
    list.addEventListener('click', event => {
      const item = target(event.target);
      if (!item || item.dataset.disabled === 'true') return;
      if (event.detail === 0 || mouseSelection !== item) selectItem(item, event);
      mouseSelection = null;
      setActive(item);
    });
    list.addEventListener('keyup', event => {
      if (!pressedKey || event.key !== pressedKey) return;
      const item = pressed;
      setPressed();
      if (mode === 'none') selectItem(item, event);
    });
    list.addEventListener('keydown', event => {
      if (event.isComposing || event.altKey) return;
      const item = target(event.target);
      if (!item && event.target !== list) return;
      const candidates = enabled();
      const current = candidates.indexOf(item);
      const pressed = event.key;
      if (item && !['Shift', 'Control', 'Meta'].includes(pressed)) flag(item, 'data-focus-visible', true);
      if (multiple && (event.ctrlKey || event.metaKey) && pressed.toLowerCase() === 'a') {
        event.preventDefault();
        setSelection(candidates.map(key));
        return;
      }
      if (pressed === 'Enter' || pressed === ' ') {
        event.preventDefault();
        if (event.repeat || !candidates.includes(item) || (mode === 'none' && pressed !== 'Enter')) return;
        setPressed(item, pressed);
        if (mode !== 'none') selectItem(item, event);
        return;
      }
      let next;
      switch (pressed) {
        case 'ArrowDown': next = candidates[Math.min(current + 1, candidates.length - 1)]; break;
        case 'ArrowUp': next = candidates[Math.max(0, current - 1)]; break;
        case 'Home': next = candidates[0]; break;
        case 'End': next = candidates.at(-1); break;
        case 'PageDown':
        case 'PageUp': {
          const page = Math.max(1, Math.floor(list.clientHeight / (item?.offsetHeight || 36)));
          const direction = pressed === 'PageDown' ? 1 : -1;
          next = candidates[Math.max(0, Math.min(candidates.length - 1, current + direction * page))];
          break;
        }
        default: {
          if (pressed.length !== 1 || event.ctrlKey || event.metaKey) return;
          const now = performance.now();
          typed = now - lastType > 500 ? pressed : typed + pressed;
          lastType = now;
          const query = /^(.)\1+$/iu.test(typed) ? pressed : typed;
          const start = Math.max(0, current + (query.length === 1 ? 1 : 0));
          next = [...candidates.slice(start), ...candidates.slice(0, start)].find(option =>
            collator.compare(option.dataset.textValue.slice(0, query.length), query) === 0);
        }
      }
      if (!next) return;
      event.preventDefault();
      if (multiple && event.shiftKey) extendSelection(next);
      else {
        anchor = next;
        rangeBase = null;
        if (replaces && !event.ctrlKey && !event.metaKey) setSelection([key(next)]);
      }
      setActive(next, true);
    });

    refresh();
    if (earlyKeys !== undefined) list.selectedKeys = earlyKeys;
    if (earlyValue !== undefined) list.value = earlyValue;
    new MutationObserver(refresh).observe(list, {childList: true, subtree: true, attributes: true, attributeFilter: ['data-disabled-keys', 'data-jds-item-disabled', 'hidden']});
  }

  document.querySelectorAll(selector).forEach(connect);
  new MutationObserver(records => {
    for (const record of records) {
      for (const node of record.addedNodes) {
        if (!(node instanceof Element)) continue;
        if (node.matches(selector)) connect(node);
        node.querySelectorAll(selector).forEach(connect);
      }
    }
  }).observe(document.documentElement, {childList: true, subtree: true});
})();
