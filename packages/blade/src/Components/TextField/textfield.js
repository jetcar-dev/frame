(() => {
  const fieldSelector = '.jds-textfield[data-slot="textfield"], [data-jds-standalone-search]';
  const controlSelector = ':is(input.jds-input, textarea.jds-textarea)';
  const groupSelector = ':is(.jds-input-group[data-slot="input-group"], .jds-search-field__group)';
  const groupedControlSelector = ':is(input, textarea):is(.jds-input-group__input, .jds-search-field__input)';
  const nativeErrors = new WeakMap();
  const activeDescriptions = new WeakMap();

  function fieldFor(control) {
    if (!control?.matches) return null;
    const parent = control.parentElement;
    if (control.matches(controlSelector) && parent?.matches(fieldSelector)) return parent;
    if (control.matches(groupedControlSelector) && parent?.matches(groupSelector) && parent.parentElement?.matches(fieldSelector)) {
      return parent.parentElement;
    }
    return null;
  }

  function invalid(control) {
    return control.matches('[data-invalid="true"], [aria-invalid]:not([aria-invalid="false"], [aria-invalid=""])');
  }

  function setState(field, name, active) {
    if (active) {
      if (field.getAttribute(name) !== 'true') field.setAttribute(name, 'true');
    }
    else field.removeAttribute(name);
  }

  function sync(field, control) {
    const isInvalid = invalid(control);
    setState(field, 'data-invalid', isInvalid);
    setState(field, 'data-required', control.required);
    const isDisabled = control.matches(':disabled');
    setState(field, 'data-disabled', isDisabled);
    setState(field, 'data-readonly', control.readOnly);

    const group = control.parentElement;
    if (group.matches('[data-jds-field-state~="invalid"]')) setState(group, 'data-invalid', isInvalid);
    if (group.matches('[data-jds-field-state~="disabled"]')) setState(group, 'data-disabled', isDisabled);

    const description = field.querySelector(':scope > [data-slot="description"]');
    const error = field.querySelector(':scope > [data-slot="field-error"]');
    if (error?.hasAttribute('data-jds-validation-message')) {
      const message = isInvalid ? control.validationMessage : '';
      if (error.textContent !== message) error.textContent = message;
    }

    const ids = new Set(control.getAttribute('aria-describedby')?.split(/\s+/).filter(Boolean));
    ids.delete(activeDescriptions.get(control));
    ids.delete(description?.id);
    ids.delete(error?.id);

    const active = isInvalid ? error : description;
    const activeId = active?.id && !active.hidden && active.textContent.trim() ? active.id : null;
    activeDescriptions.set(control, activeId);
    if (activeId) ids.add(activeId);

    const links = ids.size ? [...ids].join(' ') : null;
    if (links === control.getAttribute('aria-describedby')) return;
    if (links === null) control.removeAttribute('aria-describedby');
    else control.setAttribute('aria-describedby', links);
  }

  function refresh(field) {
    const control = field.querySelector(`:scope > ${controlSelector}, :scope > ${groupSelector} > ${groupedControlSelector}`);
    if (!control) return;
    sync(field, control);
    syncFocus(field, document.activeElement);
  }

  function clearNativeError(control) {
    if (!nativeErrors.has(control)) return;
    const previous = nativeErrors.get(control);
    nativeErrors.delete(control);
    if (control.getAttribute('aria-invalid') !== 'true') return;
    if (previous === null) control.removeAttribute('aria-invalid');
    else control.setAttribute('aria-invalid', previous);
  }

  document.addEventListener('invalid', event => {
    const control = event.target;
    const field = fieldFor(control);
    if (!field) return;
    if (!invalid(control)) {
      nativeErrors.set(control, control.getAttribute('aria-invalid'));
      control.setAttribute('aria-invalid', 'true');
    }
    sync(field, control);
  }, true);

  document.addEventListener('input', event => {
    const control = event.target;
    const field = fieldFor(control);
    if (!field) return;
    if (control.validity.valid) clearNativeError(control);
    sync(field, control);
  });

  document.addEventListener('reset', event => {
    if (!(event.target instanceof HTMLFormElement)) return;
    queueMicrotask(() => {
      if (event.defaultPrevented) return;
      for (const control of event.target.elements) {
        const field = fieldFor(control);
        if (!field) continue;
        clearNativeError(control);
        sync(field, control);
      }
    });
  });

  function syncFocus(field, target) {
    if (!field) return;
    const focused = target instanceof Element && field.contains(target);
    setState(field, 'data-focus-within', focused);
    setState(field, 'data-focus-visible', focused && target.matches(':focus-visible'));
  }

  document.addEventListener('focusin', event => syncFocus(event.target.closest?.(fieldSelector), event.target));
  document.addEventListener('focusout', event => syncFocus(event.target.closest?.(fieldSelector), event.relatedTarget));
  document.addEventListener('keydown', event => {
    const field = event.target.closest?.(fieldSelector);
    if (field) requestAnimationFrame(() => syncFocus(field, document.activeElement));
  });

  document.querySelectorAll(fieldSelector).forEach(refresh);
  new MutationObserver(records => {
    const fields = new Set();
    for (const record of records) {
      const target = record.target;
      const field = fieldFor(target) ?? target.closest?.(fieldSelector);
      if (field) fields.add(field);
      if (record.attributeName === 'disabled' && target.matches('fieldset')) {
        target.querySelectorAll(fieldSelector).forEach(field => fields.add(field));
      }
      for (const node of record.addedNodes) {
        if (!(node instanceof Element)) continue;
        if (node.matches(fieldSelector)) fields.add(node);
        node.querySelectorAll(fieldSelector).forEach(field => fields.add(field));
      }
    }
    fields.forEach(refresh);
  }).observe(document.documentElement, {
    childList: true,
    subtree: true,
    attributes: true,
    attributeFilter: ['aria-invalid', 'aria-describedby', 'data-invalid', 'required', 'disabled', 'readonly', 'hidden', 'id'],
  });
})();
