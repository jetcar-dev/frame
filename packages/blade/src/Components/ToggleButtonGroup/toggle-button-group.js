(() => {
  const selector = '[data-slot="toggle-button-group"]';
  const buttonSelector = 'button[data-slot="toggle-button"]';
  const disabledSelector = ':disabled, [aria-disabled="true"], [hidden]';
  const selection = new WeakMap();
  const originalTabIndex = new WeakMap();

  function buttons(group) {
    return [...group.querySelectorAll(`:scope > ${buttonSelector}`)];
  }

  function buttonFrom(target) {
    const button = target.closest?.(buttonSelector);
    return button?.parentElement?.matches(selector) ? button : null;
  }

  function setSelection(group, keys) {
    const items = buttons(group);
    const single = group.dataset.selectionMode === 'single';
    const ids = new Set(items.map(button => button.id).filter(Boolean));
    const next = [...new Set(Array.from(keys, String))].filter(key => ids.has(key));
    if (single) next.splice(1);
    selection.set(group, next);

    for (const button of items) {
      const selected = next.includes(button.id);
      if (single) button.setAttribute('role', 'radio');
      else button.removeAttribute('role');
      button.removeAttribute(single ? 'aria-pressed' : 'aria-checked');
      button.setAttribute(single ? 'aria-checked' : 'aria-pressed', String(selected));
      if (selected) button.dataset.selected = 'true';
      else delete button.dataset.selected;
    }
  }

  function syncTabStop(group, focused) {
    if (group.closest('[data-slot="toolbar"]')) return;
    const items = buttons(group);
    const enabled = items.filter(button => !button.matches(disabledSelector));
    const active = enabled.includes(focused) ? focused : enabled.find(button => button.tabIndex === 0) ?? enabled[0];
    for (const button of items) {
      if (!originalTabIndex.has(button)) originalTabIndex.set(button, button.getAttribute('tabindex'));
      button.tabIndex = button === active ? 0 : -1;
    }
  }

  function releaseButton(button) {
    if (!originalTabIndex.has(button) || button.parentElement?.matches(selector)) return;

    const tabIndex = originalTabIndex.get(button);
    if (tabIndex === null) button.removeAttribute('tabindex');
    else button.setAttribute('tabindex', tabIndex);
    originalTabIndex.delete(button);

    const checked = button.getAttribute('aria-checked');
    if (checked !== null && button.getAttribute('role') === 'radio') {
      button.removeAttribute('role');
      button.removeAttribute('aria-checked');
      button.setAttribute('aria-pressed', checked);
    }
  }

  function initialize(group) {
    if (selection.has(group)) return;
    const requested = group.selectedKeys;
    Object.defineProperty(group, 'selectedKeys', {
      configurable: true,
      get: () => [...selection.get(group)],
      set: keys => setSelection(group, keys),
    });
    group.selectedKeys = requested ?? JSON.parse(group.dataset.selectedKeys || '[]');
    syncTabStop(group, document.activeElement);
  }

  document.addEventListener('click', event => {
    const button = buttonFrom(event.target);
    if (!button || event.defaultPrevented) return;
    if (button.matches(disabledSelector)) {
      event.preventDefault();
      return;
    }
    const group = button.parentElement;
    initialize(group);
    if (!button.id) return;
    const current = group.selectedKeys;
    const selected = current.includes(button.id);
    if (selected && current.length === 1 && group.dataset.disallowEmptySelection === 'true') return;

    let next;
    if (selected) next = current.filter(key => key !== button.id);
    else next = group.dataset.selectionMode === 'single' ? [button.id] : [...current, button.id];

    if (group.dataset.controlled !== 'true') group.selectedKeys = next;
    group.dispatchEvent(new CustomEvent('selectionchange', {bubbles: true, detail: {selectedKeys: next}}));
  });

  document.addEventListener('focusin', event => {
    const button = buttonFrom(event.target);
    if (button) syncTabStop(button.parentElement, button);
  });

  document.addEventListener('keydown', event => {
    if (event.defaultPrevented || event.altKey || event.ctrlKey || event.metaKey) return;
    const button = buttonFrom(event.target);
    if (!button) return;
    const group = button.parentElement;
    if (group.closest('[data-slot="toolbar"]')) return;
    const vertical = group.classList.contains('jds-toggle-button-group--vertical');
    const previous = vertical ? 'ArrowUp' : 'ArrowLeft';
    const next = vertical ? 'ArrowDown' : 'ArrowRight';
    if (event.key !== previous && event.key !== next) return;
    event.preventDefault();
    const rtl = !vertical && getComputedStyle(group).direction === 'rtl';
    const step = (event.key === previous) !== rtl ? -1 : 1;
    const items = buttons(group).filter(item => !item.matches(disabledSelector));
    items[items.indexOf(button) + step]?.focus();
  });

  function visit(node) {
    if (!(node instanceof Element)) return;
    if (node.matches(selector)) initialize(node);
    node.querySelectorAll(selector).forEach(initialize);
  }

  visit(document.documentElement);
  new MutationObserver(records => {
    const changed = new Set();
    for (const {target, addedNodes, removedNodes} of records) {
      addedNodes.forEach(visit);
      if (target.matches(selector)) {
        removedNodes.forEach(releaseButton);
        changed.add(target);
      }
      else if (target.matches(buttonSelector) && target.parentElement?.matches(selector)) changed.add(target.parentElement);
    }
    for (const group of changed) {
      initialize(group);
      setSelection(group, group.selectedKeys);
      syncTabStop(group, document.activeElement);
    }
  }).observe(document.documentElement, {
    subtree: true,
    childList: true,
    attributeFilter: ['disabled', 'aria-disabled', 'hidden', 'id'],
  });
})();
