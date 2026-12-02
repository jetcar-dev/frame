(() => {
  const selector = 'button[data-slot="toggle-button"]';
  const groupSelector = '[data-slot="toggle-button-group"]';
  const initialized = new WeakSet();

  function isDisabled(button) {
    return button.matches(':disabled, [aria-disabled="true"]');
  }

  function selectionAttribute(button) {
    return button.matches('[role="radio"]') && button.parentElement?.matches(groupSelector)
      ? 'aria-checked'
      : 'aria-pressed';
  }

  function setSelected(button, selected) {
    button.setAttribute(selectionAttribute(button), String(selected));
    if (selected) button.dataset.selected = 'true';
    else delete button.dataset.selected;
  }

  function isSelected(button) {
    const controlled = button.getAttribute('is-selected');
    return controlled === null ? button.getAttribute(selectionAttribute(button)) === 'true' : controlled !== 'false';
  }

  function initialize(button) {
    if (initialized.has(button)) return;
    initialized.add(button);

    const requested = button.isSelected;
    Object.defineProperty(button, 'isSelected', {
      configurable: true,
      get: () => isSelected(button),
      set: value => {
        const selected = Boolean(value);
        const group = button.parentElement;
        if (group?.matches(groupSelector) && Array.isArray(group.selectedKeys)) {
          const keys = group.selectedKeys;
          const previous = group.dataset.selectionMode === 'single' ? [] : keys;
          group.selectedKeys = selected
            ? [...previous, button.id]
            : keys.filter(key => key !== button.id);
          return;
        }
        if (button.hasAttribute('is-selected')) button.setAttribute('is-selected', String(selected));
        setSelected(button, selected);
      },
    });

    if (requested !== undefined) button.isSelected = requested;
    else setSelected(button, button.isSelected);
  }

  function visit(node) {
    if (!(node instanceof Element)) return;
    if (node.matches(selector)) initialize(node);
    node.querySelectorAll(selector).forEach(initialize);
  }

  document.addEventListener('click', event => {
    const button = event.target.closest?.(selector);
    if (!button || event.defaultPrevented || button.parentElement?.matches(groupSelector)) return;
    if (isDisabled(button)) {
      event.preventDefault();
      return;
    }

    initialize(button);
    const selected = !button.isSelected;
    if (!button.hasAttribute('is-selected')) button.isSelected = selected;
    button.dispatchEvent(new CustomEvent('change', {bubbles: true, detail: {selected}}));
  });

  visit(document.documentElement);
  new MutationObserver(records => {
    for (const {target, attributeName, addedNodes} of records) {
      addedNodes.forEach(visit);
      if (!target.matches(selector)) continue;
      if (attributeName === 'is-selected') {
        setSelected(target, isSelected(target));
      } else if (isDisabled(target)) {
        target.dataset.disabled = 'true';
      } else {
        delete target.dataset.disabled;
      }
    }
  }).observe(document.documentElement, {subtree: true, childList: true, attributeFilter: ['is-selected', 'disabled', 'aria-disabled']});
})();
