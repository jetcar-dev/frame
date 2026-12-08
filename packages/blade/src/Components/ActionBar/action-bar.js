(() => {
  const selector = '[data-slot="action-bar"]';
  const instances = new WeakMap();

  function connect(root) {
    if (instances.has(root)) return;
    const initialOpen = root.isOpen;
    const initialKeys = root.selectedKeys;
    let open;
    let previousFocus;
    let updatingSelection = false;

    const source = () => root.ownerDocument.getElementById(root.dataset.selectionFor ?? '');
    const checkboxes = target => [...target.querySelectorAll('input[type="checkbox"]')];

    function selectedKeys() {
      const target = source();
      if (!target) return [];
      if (target.matches('[data-slot="table-content"]')) return target.selectedKeys ?? [];
      return checkboxes(target).filter(input => input.checked && !input.matches(':disabled')).map(input => input.value);
    }

    function syncSelection() {
      if (updatingSelection || !source()) return;
      const keys = selectedKeys();
      for (const count of root.querySelectorAll('[data-slot="action-bar-selection-count"]')) {
        if (count.textContent !== String(keys.length)) count.textContent = keys.length;
      }
      root.isOpen = keys.length > 0;
    }

    function setSelectedKeys(keys) {
      const target = source();
      if (!target) return;
      updatingSelection = true;
      try {
        const values = Array.from(keys ?? [], String);
        if (target.matches('[data-slot="table-content"]')) target.selectedKeys = values;
        else {
          const selected = new Set(values);
          for (const input of checkboxes(target)) {
            const checked = selected.has(input.value);
            if (input.checked === checked || input.matches(':disabled')) continue;
            input.checked = checked;
            input.dispatchEvent(new Event('change', {bubbles: true}));
          }
        }
      } finally {
        updatingSelection = false;
      }
      syncSelection();
    }

    function restoreFocus() {
      const doc = root.ownerDocument;
      const requested = doc.getElementById(root.dataset.focusReturn ?? '');
      for (const target of [requested, previousFocus]) {
        if (!target?.isConnected || root.contains(target)
          || target.closest(':disabled, [aria-disabled="true"], [inert], [hidden]')) continue;
        target.focus({preventScroll: true});
        if (doc.activeElement === target) return;
      }
    }

    function sync(notify = true) {
      const next = root.hasAttribute('is-open');
      if (open === next) return;
      open = next;
      if (!open && root.contains(root.ownerDocument.activeElement)) restoreFocus();
      if (!open && notify && selectedKeys().length) setSelectedKeys([]);
      if (open !== next) return;
      root.inert = !open;
      if (open) root.removeAttribute('aria-hidden');
      else root.setAttribute('aria-hidden', 'true');
      if (notify) {
        root.dispatchEvent(new CustomEvent('jds:action-bar-open-change', {
          bubbles: true,
          detail: {isOpen: open},
        }));
      }
    }

    function dismiss(reason) {
      const accepted = root.dispatchEvent(new CustomEvent('jds:action-bar-dismiss', {
        bubbles: true,
        cancelable: true,
        detail: {reason},
      }));
      if (accepted) root.isOpen = false;
    }

    Object.defineProperty(root, 'isOpen', {
      configurable: true,
      get: () => root.hasAttribute('is-open'),
      set: value => {
        root.toggleAttribute('is-open', Boolean(value));
        sync();
      },
    });

    Object.defineProperty(root, 'selectedKeys', {
      configurable: true,
      get: selectedKeys,
      set: setSelectedKeys,
    });

    root.addEventListener('focusin', event => {
      const from = event.relatedTarget;
      if (from instanceof HTMLElement && !root.contains(from)) previousFocus = from;
    });
    root.addEventListener('click', event => {
      const trigger = event.target.closest?.('[data-action-bar-close]');
      if (!open || event.defaultPrevented || trigger?.closest(selector) !== root
        || trigger.matches(':disabled, [aria-disabled="true"]')) return;
      event.preventDefault();
      dismiss('button');
    });
    root.addEventListener('keydown', event => {
      const target = event.target;
      if (!open || event.defaultPrevented || event.key !== 'Escape' || event.isComposing
        || target.closest(selector) !== root
        || root.contains(target.closest('[role="menu"], [role="listbox"], [role="dialog"]'))) return;
      event.preventDefault();
      event.stopPropagation();
      dismiss('escape');
    });

    instances.set(root, {sync, syncSelection, source});
    if (initialOpen !== undefined) root.toggleAttribute('is-open', Boolean(initialOpen));
    sync(false);
    if (initialKeys !== undefined) setSelectedKeys(initialKeys);
    else syncSelection();
  }

  function visit(node) {
    if (!(node instanceof Element)) return;
    if (node.matches(selector)) connect(node);
    node.querySelectorAll(selector).forEach(connect);
  }

  visit(document.documentElement);
  function syncSources(event) {
    for (const root of document.querySelectorAll(`${selector}[data-selection-for]`)) {
      const instance = instances.get(root);
      const target = instance?.source();
      if (target?.contains(event.target)) instance.syncSelection();
    }
  }

  document.addEventListener('change', syncSources);
  document.addEventListener('selectionchange', syncSources);
  document.addEventListener('reset', event => queueMicrotask(() => syncSources(event)));

  new MutationObserver(records => {
    for (const {target, addedNodes, type} of records) {
      if (type === 'attributes' && target.matches(selector)) instances.get(target)?.sync();
      else addedNodes.forEach(visit);
    }
    for (const root of document.querySelectorAll(`${selector}[data-selection-for]`)) {
      const instance = instances.get(root);
      const target = instance?.source();
      if (target && records.some(record => record.type === 'childList' || target.contains(record.target))) {
        instance.syncSelection();
      }
    }
  }).observe(document.documentElement, {
    subtree: true,
    childList: true,
    attributes: true,
    attributeFilter: ['is-open', 'aria-selected', 'checked', 'disabled', 'data-selection-for'],
  });
})();
