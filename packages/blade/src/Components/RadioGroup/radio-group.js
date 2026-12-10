(() => {
  const groupSelector = '.jds-radio-group:is([data-slot="radio-group"], [data-slot="radio-button-group"])';
  const inputSelector = 'input.jds-radio__input[type="radio"]';
  const contentSelector = '.jds-radio__content';
  const nativeErrors = new WeakMap();
  const directions = {ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1};
  const pressed = new Map();

  const groupFor = input => input?.matches?.(inputSelector) ? input.closest(groupSelector) : null;
  const controls = group => [...group.querySelectorAll(inputSelector)].filter(input => groupFor(input) === group);
  const isReadOnly = group => group.matches('[aria-readonly="true"], [data-readonly="true"]');
  const active = (element, name) => {
    const value = element.getAttribute(name);
    return value !== null && value !== '' && value !== 'false';
  };

  function state(element, name, enabled) {
    if (enabled) element.dataset[name] = 'true';
    else delete element.dataset[name];
  }

  function describe(element, error, invalid) {
    if (!error?.id) return;
    const ids = new Set(element.getAttribute('aria-describedby')?.split(/\s+/).filter(Boolean));
    if (invalid && !error.hidden && error.textContent.trim()) ids.add(error.id);
    else ids.delete(error.id);
    if (ids.size) element.setAttribute('aria-describedby', [...ids].join(' '));
    else element.removeAttribute('aria-describedby');
  }

  function groupMessage(group) {
    return group.querySelector(':scope > [data-slot="field-error"]');
  }

  function sync(group) {
    const invalid = active(group, 'aria-invalid');
    state(group, 'invalid', invalid);
    const error = groupMessage(group);
    describe(group, error, invalid);
    for (const input of controls(group)) {
      const content = input.closest(contentSelector);
      const item = input.closest('.jds-radio');
      if (!content || !item) continue;

      for (const element of [item, content]) {
        state(element, 'selected', input.checked);
        state(element, 'required', input.required);
        state(element, 'readonly', isReadOnly(group));
        state(element, 'disabled', input.matches(':disabled'));
        state(element, 'invalid', invalid);
      }
      describe(input, error, invalid);
      describe(input, item.querySelector(':scope > [data-slot="field-error"]'), invalid);
    }
  }

  function clearNativeError(group) {
    if (!nativeErrors.has(group)) return;
    const previous = nativeErrors.get(group);
    nativeErrors.delete(group);
    if (group.getAttribute('aria-invalid') === 'true') {
      if (previous === null) group.removeAttribute('aria-invalid');
      else group.setAttribute('aria-invalid', previous);
    }
    const error = groupMessage(group);
    if (error?.hasAttribute('data-jds-validation-message')) error.textContent = '';
  }

  document.addEventListener('invalid', event => {
    const input = event.target;
    const group = groupFor(input);
    if (!group) return;
    const error = groupMessage(group);

    if (!active(group, 'aria-invalid')) {
      nativeErrors.set(group, group.getAttribute('aria-invalid'));
      group.setAttribute('aria-invalid', 'true');
    }
    if (error?.hasAttribute('data-jds-validation-message') && error.textContent !== input.validationMessage) {
      error.textContent = input.validationMessage;
    }
    sync(group);

    // Keep the browser message available when no inline error is rendered.
    if (!error?.textContent.trim() || error.hidden) return;
    if (!event.defaultPrevented && input.form && [...input.form.elements].find(field => field.validity?.valid === false) === input) {
      input.focus({focusVisible: true});
    }
    event.preventDefault();
  }, true);

  document.addEventListener('change', event => {
    const group = groupFor(event.target);
    if (!group) return;
    if (event.target.validity.valid) clearNativeError(group);
    sync(group);
  }, true);

  document.addEventListener('reset', event => {
    if (!(event.target instanceof HTMLFormElement)) return;
    queueMicrotask(() => {
      if (event.defaultPrevented) return;
      const groups = new Set([...event.target.elements].map(groupFor).filter(Boolean));
      for (const group of groups) {
        clearNativeError(group);
        sync(group);
      }
    });
  });

  document.addEventListener('click', event => {
    const group = groupFor(event.target);
    if (group && isReadOnly(group)) event.preventDefault();
  }, true);

  document.addEventListener('keydown', event => {
    const input = event.target;
    const group = groupFor(input);
    if (!group || event.defaultPrevented || event.altKey || event.ctrlKey || event.metaKey) return;
    if (event.key === ' ') state(input.closest(contentSelector), 'pressed', true);

    let step = directions[event.key];
    if (!step) return;
    const isHorizontalArrow = event.key === 'ArrowRight' || event.key === 'ArrowLeft';
    if (isHorizontalArrow && group.dataset.orientation === 'horizontal' && getComputedStyle(group).direction === 'rtl') step *= -1;

    const enabled = controls(group).filter(field => !field.matches(':disabled') && field.getClientRects().length);
    const current = enabled.indexOf(input);
    if (current === -1) return;
    const next = enabled[(current + step + enabled.length) % enabled.length];
    event.preventDefault();
    next.focus();
    if (!isReadOnly(group) && !next.checked) next.click();
  });

  document.addEventListener('keyup', event => {
    if (event.key === ' ' && groupFor(event.target)) state(event.target.closest(contentSelector), 'pressed', false);
  });

  document.addEventListener('focusin', event => {
    const input = event.target;
    if (!groupFor(input)) return;
    const content = input.closest(contentSelector);
    state(content, 'focused', true);
    state(content, 'focusVisible', input.matches(':focus-visible'));
  });

  document.addEventListener('focusout', event => {
    if (!groupFor(event.target)) return;
    const content = event.target.closest(contentSelector);
    for (const name of ['focused', 'focusVisible', 'pressed']) state(content, name, false);
  });

  document.addEventListener('pointerover', event => {
    const content = event.target.closest?.(contentSelector);
    if (!content) return;
    if (pressed.get(event.pointerId) === content) state(content, 'pressed', true);
    if (event.pointerType !== 'touch' && !content.matches('[data-disabled="true"], [data-readonly="true"]')) {
      state(content, 'hovered', true);
    }
  });

  document.addEventListener('pointerout', event => {
    const content = event.target.closest?.(contentSelector);
    if (!content || content.contains(event.relatedTarget)) return;
    state(content, 'hovered', false);
    if (pressed.get(event.pointerId) === content) state(content, 'pressed', false);
  });

  document.addEventListener('pointerdown', event => {
    const content = event.target.closest?.(contentSelector);
    if (content && event.button === 0 && !content.matches('[data-disabled="true"]')) {
      pressed.set(event.pointerId, content);
      state(content, 'pressed', true);
    }
  });

  function release(event) {
    const content = pressed.get(event.pointerId);
    if (!content) return;
    pressed.delete(event.pointerId);
    state(content, 'pressed', false);
  }
  document.addEventListener('pointerup', release, true);
  document.addEventListener('pointercancel', release, true);

  document.querySelectorAll(groupSelector).forEach(sync);
  new MutationObserver(records => {
    const groups = new Set();
    for (const record of records) {
      const group = record.target.closest?.(groupSelector);
      if (group) groups.add(group);
      if (record.attributeName === 'disabled' && record.target.matches('fieldset')) {
        record.target.querySelectorAll(groupSelector).forEach(group => groups.add(group));
      }
      for (const node of record.addedNodes) {
        if (!(node instanceof Element)) continue;
        if (node.matches(groupSelector)) groups.add(node);
        node.querySelectorAll(groupSelector).forEach(group => groups.add(group));
      }
    }
    groups.forEach(sync);
  }).observe(document.documentElement, {
    subtree: true,
    childList: true,
    attributes: true,
    attributeFilter: ['aria-invalid', 'aria-readonly', 'checked', 'disabled', 'required', 'hidden'],
  });
})();
