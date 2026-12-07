(() => {
  const rootSelector = '[data-jds-standalone-search]';
  const inputSelector = 'input.jds-search-field__input';
  const clearSelector = 'button.jds-search-field__clear-button';

  function sync(root) {
    const input = root.querySelector(inputSelector);
    if (!input) return;
    const empty = input.value === '';
    if (empty) root.dataset.empty = 'true';
    else delete root.dataset.empty;

    const button = root.querySelector(clearSelector);
    if (!button) return;
    const disabled = empty || input.matches(':disabled') || input.readOnly || button.hasAttribute('data-jds-search-clear-disabled');
    if (button.disabled !== disabled) button.disabled = disabled;
    if (disabled) button.dataset.disabled = 'true';
    else delete button.dataset.disabled;
    if (empty) button.setAttribute('aria-hidden', 'true');
    else button.removeAttribute('aria-hidden');
  }

  function clear(root, input) {
    if (!input || input.matches(':disabled') || input.readOnly || input.value === '') return false;
    input.focus({preventScroll: true});
    input.value = '';
    input.dispatchEvent(new Event('input', {bubbles: true}));
    root.dispatchEvent(new CustomEvent('searchclear', {bubbles: true}));
    return true;
  }

  document.addEventListener('input', event => {
    if (!event.target.matches?.(inputSelector)) return;
    const root = event.target.closest(rootSelector);
    if (root) sync(root);
  });
  document.addEventListener('pointerdown', event => {
    if (event.button !== 0) return;
    const button = event.target.closest?.(clearSelector);
    const root = button?.closest(rootSelector);
    if (root && !button.disabled && document.activeElement === root.querySelector(inputSelector)) event.preventDefault();
  });
  document.addEventListener('click', event => {
    const button = event.target.closest?.(clearSelector);
    const root = button?.closest(rootSelector);
    if (!root || button.disabled || event.defaultPrevented) return;
    event.preventDefault();
    clear(root, root.querySelector(inputSelector));
  });
  document.addEventListener('keydown', event => {
    const input = event.target;
    if (event.defaultPrevented || event.isComposing || !input.matches?.(inputSelector)) return;
    const root = input.closest(rootSelector);
    if (!root || input.readOnly || input.matches(':disabled')) return;
    if (event.key === 'Escape' && clear(root, input)) {
      event.preventDefault();
      event.stopPropagation();
    } else if (event.key === 'Enter' && !root.dispatchEvent(new CustomEvent('searchsubmit', {
      bubbles: true, cancelable: true, detail: {value: input.value},
    }))) {
      event.preventDefault();
    }
  });
  document.addEventListener('reset', event => {
    if (!(event.target instanceof HTMLFormElement)) return;
    // Native reset buttons can run microtasks before the form restores its values.
    setTimeout(() => {
      if (event.defaultPrevented) return;
      for (const input of event.target.elements) {
        const root = input.matches(inputSelector) && input.closest(rootSelector);
        if (root) sync(root);
      }
    }, 0);
  });

  function scan(node) {
    if (!(node instanceof Element)) return;
    if (node.matches(rootSelector)) sync(node);
    node.querySelectorAll(rootSelector).forEach(sync);
  }
  scan(document.documentElement);
  new MutationObserver(records => {
    for (const {target, addedNodes} of records) {
      addedNodes.forEach(scan);
      if (target.matches?.('fieldset')) scan(target);
      const root = target.closest?.(rootSelector);
      if (root) sync(root);
    }
  }).observe(document.documentElement, {
    subtree: true, childList: true, attributes: true, attributeFilter: ['disabled', 'readonly', 'value'],
  });
})();
