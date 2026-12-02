(() => {
  const selector = '[data-slot="toolbar"]';
  const candidates = 'button, a[href], input:not([type="hidden"]), select, textarea, [contenteditable="true"], [tabindex]';
  const instances = new WeakMap();
  const blocked = ':disabled, [aria-disabled="true"]';
  const overlaySelector = '[role="menu"], [role="listbox"], [role="dialog"]';

  function parentToolbar(toolbar) {
    const parent = toolbar.parentElement?.closest(selector);
    return parent?.contains(toolbar.closest(overlaySelector)) ? null : parent;
  }

  function connect(toolbar) {
    if (instances.has(toolbar)) return;
    const original = new Map();
    const role = toolbar.getAttribute('role');
    let active;

    function controls(nested = false) {
      const items = nested ? [] : [...toolbar.querySelectorAll(candidates)]
        .filter(node => !toolbar.contains(node.closest(overlaySelector)));
      for (const [node, index] of original) {
        if (items.includes(node)) continue;
        if (index === null) node.removeAttribute('tabindex');
        else node.setAttribute('tabindex', index);
        original.delete(node);
      }
      for (const node of items) {
        if (!original.has(node)) original.set(node, node.getAttribute('tabindex'));
      }
      return items.filter(node => Number(original.get(node)) >= 0 && !node.matches(blocked)
        && !node.closest('[hidden], [inert]') && (toolbar.getClientRects().length === 0
          || (node.getClientRects().length && getComputedStyle(node).visibility === 'visible')));
    }

    function refresh() {
      const nested = Boolean(parentToolbar(toolbar));
      if (role === 'toolbar') toolbar.setAttribute('role', nested ? 'group' : role);
      const items = controls(nested);
      if (items.includes(document.activeElement)) active = document.activeElement;
      if (!items.includes(active)) active = items[0];
      for (const node of original.keys()) node.tabIndex = node === active ? 0 : -1;
    }

    toolbar.addEventListener('focusin', refresh);
    toolbar.addEventListener('keydown', event => {
      if (parentToolbar(toolbar) || event.defaultPrevented || event.altKey || event.ctrlKey || event.metaKey || event.shiftKey
        || event.target.closest('input, textarea, select, [contenteditable="true"]')) return;
      const vertical = toolbar.dataset.orientation === 'vertical';
      const backward = vertical ? 'ArrowUp' : 'ArrowLeft';
      const forward = vertical ? 'ArrowDown' : 'ArrowRight';
      if (event.key !== backward && event.key !== forward) return;
      const items = controls();
      const index = items.indexOf(event.target);
      if (index === -1) return;
      const rtl = !vertical && getComputedStyle(toolbar).direction === 'rtl';
      const step = (event.key === backward) !== rtl ? -1 : 1;
      event.preventDefault();
      event.stopPropagation();
      items[index + step]?.focus();
    });
    instances.set(toolbar, refresh);
    refresh();
    new ResizeObserver(refresh).observe(toolbar);
  }

  function visit(node) {
    if (!(node instanceof Element)) return;
    if (node.matches(selector)) connect(node);
    node.querySelectorAll(selector).forEach(connect);
  }
  visit(document.documentElement);
  new MutationObserver(records => {
    const changed = new Set();
    for (const {target, addedNodes, attributeName} of records) {
      addedNodes.forEach(visit);
      const toolbar = target.closest(selector);
      if (toolbar) {
        for (let owner = toolbar; owner; owner = parentToolbar(owner)) changed.add(owner);
      }
      else if (target instanceof Element && (target.matches('fieldset') || ['inert', 'hidden'].includes(attributeName))) {
        target.querySelectorAll(selector).forEach(root => changed.add(root));
      }
    }
    for (const toolbar of changed) instances.get(toolbar)?.();
  }).observe(document.documentElement, {
    subtree: true, childList: true, attributes: true, attributeFilter: ['disabled', 'aria-disabled', 'hidden', 'inert'],
  });
})();
