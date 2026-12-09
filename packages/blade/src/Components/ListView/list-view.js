(() => {
  const rootSelector = '[data-slot="list-view"]';
  const rowSelector = '[data-slot="list-view-item"]';
  const focusable = 'a[href], button, input, select, textarea, [tabindex]';
  const initialized = new WeakSet();

  function initialize(root) {
    if (initialized.has(root)) return;
    initialized.add(root);
    const mode = root.dataset.selectionMode;
    const behavior = root.dataset.selectionBehavior;
    const tabStops = new WeakMap();
    const rows = () => [...root.querySelectorAll(rowSelector)].filter(row => row.closest(rootSelector) === root);
    const enabled = row => row.getAttribute('aria-disabled') !== 'true';
    const checkbox = row => row.querySelector(':scope > .jds-list-view__cell > .jds-list-view__checkbox input');
    const selectedRows = () => rows().filter(row => enabled(row) && checkbox(row)?.checked);
    let active;
    let anchor;
    let query = '';
    let typingAt = 0;

    function setActive(row, focus = false) {
      const items = rows();
      active = items.includes(row) && enabled(row) ? row : items.find(enabled);
      root.tabIndex = active ? -1 : 0;
      for (const item of items) {
        item.tabIndex = item === active ? 0 : -1;
        for (const control of item.querySelectorAll(':scope > .jds-list-view__cell > .jds-list-view__item-action :is(' + focusable + ')')) {
          if (!tabStops.has(control)) tabStops.set(control, control.getAttribute('tabindex'));
          const original = tabStops.get(control);
          if (item !== active) control.tabIndex = -1;
          else if (original === null) control.removeAttribute('tabindex');
          else control.setAttribute('tabindex', original);
        }
      }
      if (focus) (active ?? root).focus();
    }

    function sync(initial = false) {
      for (const row of rows()) {
        const input = checkbox(row);
        if (!input) continue;
        const checked = enabled(row) && input.checked;
        if (row.getAttribute('aria-selected') !== String(checked)) row.setAttribute('aria-selected', String(checked));
        if (checked) row.dataset.selected = 'true';
        else delete row.dataset.selected;
        for (const part of [input.parentElement, input.parentElement.parentElement]) {
          if (checked) part.dataset.selected = 'true';
          else delete part.dataset.selected;
        }
        if (initial && !row.dataset.textValue) {
          const title = row.querySelector('[data-slot="list-view-item-title"]')?.textContent.trim();
          if (title) input.setAttribute('aria-label', title);
        }
      }
    }

    function setKeys(keys, notify = true, previous = selectedRows()) {
      const next = new Set(keys.map(String));
      let singleSelected = false;
      for (const row of rows()) {
        const input = checkbox(row);
        if (!input) continue;
        input.checked = enabled(row) && mode !== 'none' && next.has(row.dataset.key)
          && (mode !== 'single' || !singleSelected);
        singleSelected ||= input.checked;
      }
      sync();
      const selected = selectedRows();
      if (notify && (selected.length !== previous.length || selected.some((row, index) => row !== previous[index]))) {
        root.dispatchEvent(new CustomEvent('change', {bubbles: true, detail: {selectedKeys: root.selectedKeys}}));
      }
    }

    function select(row, event, forceToggle = false) {
      const input = checkbox(row);
      if (!input || !enabled(row)) return;
      const keys = root.selectedKeys;
      const key = row.dataset.key;
      if (mode === 'multiple' && event.shiftKey && anchor && rows().includes(anchor)) {
        const items = rows().filter(enabled);
        const start = items.indexOf(anchor);
        const end = items.indexOf(row);
        if (start !== -1 && end !== -1) {
          const range = items.slice(Math.min(start, end), Math.max(start, end) + 1).map(item => item.dataset.key);
          setKeys(event.ctrlKey || event.metaKey ? [...keys, ...range] : range);
          return;
        }
      }
      anchor = row;
      const toggle = behavior === 'toggle' || forceToggle || event.ctrlKey || event.metaKey;
      if (!toggle) setKeys([key]);
      else if (input.checked) setKeys(keys.filter(value => value !== key));
      else setKeys(mode === 'single' ? [key] : [...keys, key]);
    }

    function action(row, invokeLink = true) {
      const link = row.querySelector('[data-jds-list-view-link]');
      if (link && invokeLink) {
        link.click();
        return true;
      }
      return root.dispatchEvent(new CustomEvent('jds:list-view-action', {
        bubbles: true, cancelable: true, detail: {key: row.dataset.key, item: row},
      }));
    }

    Object.defineProperty(root, 'selectedKeys', {
      configurable: true,
      get: () => selectedRows().map(row => row.dataset.key),
      set: keys => setKeys(Array.isArray(keys) ? keys : []),
    });

    const eventRow = event => event.target.closest?.(rowSelector);
    const owns = row => row?.closest(rootSelector) === root;
    const isAction = target => target.closest?.('[data-slot="list-view-item-action"]');

    root.addEventListener('focusin', event => {
      const row = eventRow(event);
      if (owns(row) && enabled(row)) setActive(row);
    });
    root.addEventListener('click', event => {
      if (event.defaultPrevented) return;
      const row = eventRow(event);
      if (!owns(row) || !enabled(row) || isAction(event.target)) return;
      if (event.target.closest('.jds-list-view__checkbox')) return;
      if (event.target.closest('[data-jds-list-view-link]')) {
        if (mode === 'none' || event.detail === 0 || event.metaKey || event.ctrlKey) {
          if (!action(row, false)) event.preventDefault();
          return;
        }
        event.preventDefault();
      } else if (event.target.closest(focusable) !== row && event.target.closest(focusable)) {
        return;
      }
      setActive(row, true);
      if (mode === 'none') action(row);
      else select(row, event);
    });
    root.addEventListener('change', event => {
      const row = eventRow(event);
      if (!owns(row) || event.target !== checkbox(row)) return;
      // The native checkbox change already bubbles; avoid a second change event.
      anchor = row;
      if (mode === 'single' && event.target.checked) setKeys([row.dataset.key], false);
      else sync();
      if (root.ownerDocument.activeElement === event.target) setActive(row, true);
    });
    root.addEventListener('keydown', event => {
      const row = eventRow(event);
      if (!owns(row) || event.target !== row || !enabled(row) || event.defaultPrevented) return;
      if (!event.isComposing && (event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'a' && mode === 'multiple') {
        event.preventDefault();
        setKeys(rows().filter(enabled).map(item => item.dataset.key));
        return;
      }
      if (event.key === ' ') {
        if (mode === 'none') return;
        event.preventDefault();
        select(row, event, true);
        return;
      }
      if (event.key === 'Enter') {
        event.preventDefault();
        action(row);
        return;
      }
      const items = rows().filter(enabled);
      const index = items.indexOf(row);
      let next;
      switch (event.key) {
        case 'ArrowDown': next = items[index + 1]; break;
        case 'ArrowUp': next = items[index - 1]; break;
        case 'Home': next = items[0]; break;
        case 'End': next = items.at(-1); break;
        default: {
          if (event.isComposing || event.ctrlKey || event.metaKey || event.altKey || event.key.length !== 1) return;
          const char = event.key.toLocaleLowerCase();
          query = event.timeStamp - typingAt < 500 ? query + char : char;
          typingAt = event.timeStamp;
          const prefix = [...query].every(letter => letter === char) ? char : query;
          next = [...items.slice(index + 1), ...items.slice(0, index + 1)].find(item => {
            const text = item.dataset.textValue ?? item.querySelector('[data-slot="list-view-item-title"]')?.textContent ?? '';
            return text.trim().toLocaleLowerCase().startsWith(prefix);
          });
        }
      }
      if (!next && !['ArrowUp', 'ArrowDown', 'Home', 'End'].includes(event.key)) return;
      event.preventDefault();
      if (next) {
        setActive(next, true);
        if (event.shiftKey && mode === 'multiple') {
          anchor ??= row;
          select(next, event);
        } else if (behavior === 'replace' && mode !== 'none' && !event.ctrlKey && !event.metaKey) {
          select(next, event);
        }
      }
    });

    function refresh() {
      if (!rows().includes(anchor)) anchor = null;
      setActive(active ?? selectedRows()[0]);
      sync(true);
    }
    refresh();
    new MutationObserver(refresh).observe(root, {childList: true, subtree: true});
  }

  function visit(node) {
    if (!(node instanceof Element)) return;
    if (node.matches(rootSelector)) initialize(node);
    node.querySelectorAll(rootSelector).forEach(initialize);
  }

  document.addEventListener('reset', event => {
    if (!(event.target instanceof HTMLFormElement)) return;
    queueMicrotask(() => {
      if (event.defaultPrevented) return;
      for (const root of event.target.querySelectorAll(rootSelector)) {
        root.selectedKeys = root.selectedKeys;
        root.dispatchEvent(new Event('change', {bubbles: true}));
      }
    });
  });
  visit(document.documentElement);
  new MutationObserver(records => {
    for (const record of records) record.addedNodes.forEach(visit);
  }).observe(document.documentElement, {childList: true, subtree: true});
})();
