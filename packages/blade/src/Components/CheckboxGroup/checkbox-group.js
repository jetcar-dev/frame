(() => {
  const groupSelector = '.jds-checkbox-group:is([data-slot="checkbox-group"], [data-slot="checkbox-button-group"])';
  const inputSelector = 'input[data-jds-checkbox-group-item]';
  const nativeErrors = new WeakMap();
  const invalidBeforeGroup = new WeakMap();
  const errorReferences = new WeakMap();

  const groupFor = input => input?.matches?.(inputSelector) ? input.closest(groupSelector) : null;
  const controls = group => [...group.querySelectorAll(inputSelector)].filter(input => groupFor(input) === group);
  const errorFor = group => group.querySelector(':scope > [data-slot="field-error"]');

  function clearNativeError(group) {
    if (!nativeErrors.has(group)) return;
    const previous = nativeErrors.get(group);
    nativeErrors.delete(group);
    if (previous === null) group.removeAttribute('aria-invalid');
    else group.setAttribute('aria-invalid', previous);
    const error = errorFor(group);
    if (error?.hasAttribute('data-jds-validation-message')) error.textContent = '';
  }

  function updateErrorReference(element, previousId, nextId) {
    if (!previousId && !nextId) return;
    const current = element.getAttribute('aria-describedby');
    const ids = new Set(current?.split(/\s+/).filter(Boolean));
    if (previousId !== nextId) ids.delete(previousId);
    if (nextId) ids.add(nextId);
    const description = [...ids].join(' ') || null;
    if (description === current) return;
    if (description) element.setAttribute('aria-describedby', description);
    else element.removeAttribute('aria-describedby');
  }

  function updateValidation(group) {
    const inputs = controls(group);
    const required = group.dataset.required === 'true';
    const formsWithSelection = new Set(inputs.filter(input => input.checked && !input.matches(':disabled')).map(input => input.form));

    // An empty group needs a selection, while an explicitly required item
    // keeps its own native constraint after another option is selected.
    for (const input of inputs) {
      const missing = required && !input.matches(':disabled') && !formsWithSelection.has(input.form);
      const managed = input.hasAttribute('data-jds-group-required');
      if (missing && !input.required) {
        input.setAttribute('data-jds-group-required', '');
        input.required = true;
      } else if (!missing && managed) {
        input.removeAttribute('data-jds-group-required');
        input.required = false;
      }
    }

    if (nativeErrors.has(group) && inputs.every(input => !input.willValidate || input.validity.valid)) {
      clearNativeError(group);
    }
    syncInvalidState(group, inputs);
  }

  function syncInvalidState(group, inputs) {
    const invalid = ![null, '', 'false'].includes(group.getAttribute('aria-invalid'));
    const error = errorFor(group);
    const previousErrorId = errorReferences.get(group) ?? error?.id;
    const errorId = invalid && !error?.hidden && error?.textContent.trim() ? error.id : undefined;
    if (errorId) errorReferences.set(group, errorId);
    else errorReferences.delete(group);

    if (invalid) group.dataset.invalid = 'true';
    else delete group.dataset.invalid;
    updateErrorReference(group, previousErrorId, errorId);

    for (const input of inputs) {
      if (input.hasAttribute('data-jds-previous-invalid')) {
        invalidBeforeGroup.set(input, input.dataset.jdsPreviousInvalid || null);
        input.removeAttribute('data-jds-previous-invalid');
      }
      if (invalid) {
        if (!invalidBeforeGroup.has(input)) invalidBeforeGroup.set(input, input.getAttribute('aria-invalid'));
        if (input.getAttribute('aria-invalid') !== 'true') input.setAttribute('aria-invalid', 'true');
      } else if (invalidBeforeGroup.has(input)) {
        const previous = invalidBeforeGroup.get(input);
        invalidBeforeGroup.delete(input);
        if (previous === null) input.removeAttribute('aria-invalid');
        else input.setAttribute('aria-invalid', previous);
      }
      updateErrorReference(input, previousErrorId, errorId);
    }
  }

  function initialize(group) {
    if (Object.hasOwn(group, 'value')) return;
    Object.defineProperty(group, 'value', {
      configurable: true,
      get: () => controls(group).filter(input => input.checked).map(input => input.value),
      set(values) {
        const selected = new Set(values ?? []);
        const changed = controls(group).filter(input => input.checked !== selected.has(input.value));
        for (const input of changed) input.checked = selected.has(input.value);
        updateValidation(group);
        for (const input of changed) input.dispatchEvent(new Event('input', {bubbles: true}));
      },
    });
  }

  function updateSelection(event) {
    const group = groupFor(event.target);
    if (group) updateValidation(group);
  }

  document.addEventListener('input', updateSelection, true);
  document.addEventListener('change', updateSelection, true);

  document.addEventListener('invalid', event => {
    const input = event.target;
    const group = groupFor(input);
    if (!group) return;

    const previous = group.getAttribute('aria-invalid');
    if ([null, '', 'false'].includes(previous)) {
      nativeErrors.set(group, previous);
      group.setAttribute('aria-invalid', 'true');
    }
    const error = errorFor(group);
    if (error?.hasAttribute('data-jds-validation-message')) error.textContent = input.validationMessage;
    syncInvalidState(group, controls(group));

    if (!error?.textContent.trim() || error.hidden) return;
    if (input.form && [...input.form.elements].find(field => field.willValidate && !field.validity.valid) === input) {
      input.focus({focusVisible: true});
    }
    event.preventDefault();
  }, true);

  document.addEventListener('reset', event => {
    if (!(event.target instanceof HTMLFormElement)) return;
    queueMicrotask(() => {
      if (event.defaultPrevented) return;
      const groups = new Set([...event.target.elements].map(groupFor).filter(Boolean));
      for (const group of groups) {
        clearNativeError(group);
        updateValidation(group);
      }
    });
  });

  function refresh(group) {
    initialize(group);
    updateValidation(group);
  }

  document.querySelectorAll(groupSelector).forEach(refresh);
  new MutationObserver(records => {
    const groups = new Set();
    for (const record of records) {
      const group = record.target.closest?.(groupSelector);
      if (group) groups.add(group);
      if (record.type === 'childList') {
        for (const node of record.addedNodes) {
          if (!(node instanceof Element)) continue;
          if (node.matches(groupSelector)) groups.add(node);
          node.querySelectorAll(groupSelector).forEach(group => groups.add(group));
        }
      } else if (record.target.matches('fieldset')) {
        record.target.querySelectorAll(inputSelector).forEach(input => {
          const group = groupFor(input);
          if (group) groups.add(group);
        });
      }
    }
    groups.forEach(refresh);
  }).observe(document.documentElement, {
    childList: true,
    subtree: true,
    attributes: true,
    attributeFilter: ['aria-invalid', 'checked', 'disabled', 'form', 'data-required', 'hidden', 'id'],
  });
})();
