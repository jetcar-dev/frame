(() => {
  const selector = '[data-jds-input-otp]';
  const inputSelector = '[data-slot="input-otp"]';
  const slotSelector = '[data-slot="input-otp-slot"]';
  const instances = new WeakMap();

  function state(element, name, enabled) {
    if (enabled) {
      if (element.getAttribute(name) !== 'true') element.setAttribute(name, 'true');
    } else {
      element.removeAttribute(name);
    }
  }

  // HTML counts UTF-16 code units for maxlength. Keep complete characters at the boundary.
  function limit(value, maximum) {
    const text = String(value ?? '').replace(/[\r\n]/g, '');
    const end = text.slice(0, maximum);
    return /[\uD800-\uDBFF]$/.test(end) && /[\uDC00-\uDFFF]/.test(text[maximum] ?? '')
      ? end.slice(0, -1)
      : end;
  }

  function connect(field) {
    if (instances.has(field)) return;
    const input = field.querySelector(':scope > ' + inputSelector);
    if (!(input instanceof HTMLInputElement)) return;

    let previous = input.value;
    let committed = previous;
    let selectionBeforeEdit = [0, 0];
    let pattern;
    let expression;
    let completeValue;

    function slots() {
      return field.querySelectorAll(slotSelector);
    }

    function accepts(value) {
      if (pattern !== input.pattern) {
        pattern = input.pattern;
        try {
          expression = pattern ? new RegExp('^(?:' + pattern + ')$', 'v') : null;
        } catch {
          expression = null;
        }
      }
      return !value || !expression || expression.test(value);
    }

    function sync() {
      const text = input.value;
      const characters = Array.from(text);
      const disabled = input.matches(':disabled');
      const focused = !disabled && input === input.ownerDocument.activeElement;
      const invalid = ![null, '', 'false'].includes(input.getAttribute('aria-invalid'));
      const start = Array.from(text.slice(0, input.selectionStart)).length;
      const end = Array.from(text.slice(0, input.selectionEnd)).length;
      const last = characters.length - (text.length === input.maxLength ? 1 : 0);
      state(field, 'data-disabled', disabled);
      state(input, 'data-disabled', disabled);
      state(field, 'data-invalid', invalid);
      state(input, 'data-invalid', invalid);

      for (const slot of slots()) {
        const index = Number(slot.dataset.index);
        const character = characters[index];
        const active = focused && index < input.maxLength && (start === end
          ? index === Math.min(start, last)
          : index >= start && index < end);
        const oldValue = slot.querySelector('[data-slot="input-otp-slot-value"]');
        const oldCaret = slot.querySelector('[data-slot="input-otp-caret"]');
        state(slot, 'data-active', active);
        state(slot, 'data-filled', character !== undefined);
        state(slot, 'data-disabled', disabled);
        state(slot, 'data-invalid', invalid);

        if (character !== oldValue?.textContent) {
          oldValue?.remove();
          if (character !== undefined) {
            const value = document.createElement('div');
            value.className = 'jds-input-otp__slot-value';
            value.dataset.slot = 'input-otp-slot-value';
            value.textContent = character;
            slot.append(value);
          }
        }

        if (active && character === undefined && !input.readOnly) {
          if (!oldCaret) {
            const caret = document.createElement('div');
            caret.className = 'jds-input-otp__caret';
            caret.dataset.slot = 'input-otp-caret';
            slot.append(caret);
          }
        } else {
          oldCaret?.remove();
        }
      }
    }

    function select(index) {
      const characters = Array.from(input.value);
      const last = characters.length - (input.value.length === input.maxLength ? 1 : 0);
      const position = Math.min(Math.max(index, 0), last);
      const start = characters.slice(0, position).join('').length;
      const end = start + (characters[position]?.length ?? 0);
      input.setSelectionRange(start, end);
      sync();
    }

    function selectEnd() {
      select(input.maxLength);
    }

    function write(value, inputType, data = null) {
      if (input.value === value || !accepts(value)) return;
      input.value = value;
      if (input === input.ownerDocument.activeElement) selectEnd();
      input.dispatchEvent(new InputEvent('input', {bubbles: true, composed: true, inputType, data}));
    }

    Object.defineProperty(field, 'value', {
      configurable: true,
      get: () => input.value,
      set: value => write(limit(value, input.maxLength), 'insertReplacementText'),
    });

    field.addEventListener('beforeinput', event => {
      if (event.target === input) selectionBeforeEdit = [input.selectionStart, input.selectionEnd];
    }, true);
    field.addEventListener('input', event => {
      if (event.target !== input || event.isComposing) return;
      const value = limit(input.value, input.maxLength);
      if (!accepts(value)) {
        input.value = previous;
        input.setSelectionRange(...selectionBeforeEdit);
        event.stopImmediatePropagation();
        sync();
        return;
      }

      if (value !== input.value) input.value = value;
      completeValue = previous.length < input.maxLength && value.length === input.maxLength
        ? value
        : undefined;
      previous = value;
      if (value.length === input.maxLength && input.selectionStart === input.maxLength
        && input === input.ownerDocument.activeElement) selectEnd();
      else sync();

      const completed = completeValue;
      if (completed !== undefined) {
        queueMicrotask(() => {
          if (completeValue !== completed || input.value !== completed) return;
          completeValue = undefined;
          input.dispatchEvent(new CustomEvent('jds:input-otp-complete', {
            bubbles: true,
            detail: {value: completed},
          }));
        });
      }
    }, true);
    input.addEventListener('compositionend', () => {
      if (input.value !== previous) {
        input.dispatchEvent(new InputEvent('input', {bubbles: true, composed: true}));
      }
    });
    input.addEventListener('paste', event => {
      if (!event.clipboardData || input.readOnly || input.matches(':disabled')) return;
      const transform = field.pasteTransformer;
      if (typeof transform !== 'function') return;

      const text = transform(event.clipboardData.getData('text/plain'));
      const start = input.selectionStart;
      const end = input.selectionEnd;
      const value = limit(input.value.slice(0, start) + text + input.value.slice(end), input.maxLength);
      event.preventDefault();
      write(value, 'insertFromPaste', text);
    });
    input.addEventListener('focus', () => {
      queueMicrotask(() => {
        if (input !== input.ownerDocument.activeElement) return;
        if (input.selectionStart === input.selectionEnd) selectEnd();
        else sync();
      });
    });
    input.addEventListener('blur', () => {
      sync();
      if (input.value !== committed) input.dispatchEvent(new Event('change', {bubbles: true}));
    });
    input.addEventListener('change', () => { committed = input.value; });
    input.addEventListener('keydown', event => {
      if (event.altKey || event.ctrlKey || event.metaKey || event.shiftKey || event.isComposing) return;
      if (event.key === 'Home' || event.key === 'End') {
        event.preventDefault();
        if (event.key === 'Home') select(0);
        else selectEnd();
        return;
      }
      if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
      event.preventDefault();
      const start = Array.from(input.value.slice(0, input.selectionStart)).length;
      const rtl = getComputedStyle(field).direction === 'rtl';
      const direction = (event.key === 'ArrowRight') !== rtl ? 1 : -1;
      select(start + direction);
    });
    field.addEventListener('pointerdown', event => {
      if (event.pointerType !== 'mouse' || event.button !== 0 || event.shiftKey
        || event.target !== input || input.matches(':disabled')) return;
      const slot = [...slots()].find(candidate => {
        const bounds = candidate.getBoundingClientRect();
        return event.clientX >= bounds.left && event.clientX <= bounds.right
          && event.clientY >= bounds.top && event.clientY <= bounds.bottom;
      });
      if (!slot) return;
      event.preventDefault();
      input.focus({preventScroll: true});
      select(Number(slot.dataset.index));
    });
    instances.set(field, {
      sync,
      reset() {
        committed = previous = input.value;
        completeValue = undefined;
        sync();
      },
    });
    field.setAttribute('data-jds-input-otp-ready', '');
    if (input === input.ownerDocument.activeElement) selectEnd();
    else sync();
  }

  document.addEventListener('selectionchange', () => {
    const field = document.activeElement?.closest(selector);
    if (field) instances.get(field)?.sync();
  });
  document.addEventListener('reset', event => {
    if (!(event.target instanceof HTMLFormElement)) return;
    setTimeout(() => {
      if (event.defaultPrevented) return;
      for (const input of event.target.elements) {
        if (!input.matches(inputSelector)) continue;
        instances.get(input.closest(selector))?.reset();
      }
    }, 0);
  });

  document.querySelectorAll(selector).forEach(connect);
  new MutationObserver(records => {
    const fields = new Set();
    for (const record of records) {
      if (record.type === 'attributes') {
        const target = record.target;
        const field = target.closest(selector);
        if (field) fields.add(field);
        if (target.matches('fieldset')) target.querySelectorAll(selector).forEach(item => fields.add(item));
      }
      for (const node of record.addedNodes) {
        if (!(node instanceof Element)) continue;
        if (node.matches(selector)) fields.add(node);
        node.querySelectorAll(selector).forEach(item => fields.add(item));
        if (node.matches(slotSelector) || node.querySelector(slotSelector)) {
          const field = node.closest(selector);
          if (field) fields.add(field);
        }
      }
    }
    for (const field of fields) {
      if (instances.has(field)) instances.get(field).sync();
      else connect(field);
    }
  }).observe(document.documentElement, {
    subtree: true,
    childList: true,
    attributes: true,
    attributeFilter: ['aria-invalid', 'disabled', 'readonly'],
  });
})();
