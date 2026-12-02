(() => {
  const fieldSelector = '.jds-number-field[data-slot="number-field"]';
  const inputSelector = '[data-slot="number-field-input"]';
  const stepSelector = 'button:is([slot="increment"], [slot="decrement"])';
  const instances = new WeakMap();
  const invalidState = '[aria-invalid="true"], [aria-invalid="grammar"], [aria-invalid="spelling"]';

  function numberFormat(locale, options) {
    let formatter;
    try {
      formatter = new Intl.NumberFormat(locale, options);
    } catch {
      formatter = new Intl.NumberFormat();
    }
    const resolved = formatter.resolvedOptions();
    const decimal = new Intl.NumberFormat(resolved.locale, {numberingSystem: resolved.numberingSystem});
    const digits = Array.from({length: 10}, (_, index) => decimal.format(index));
    const parts = [
      ...decimal.formatToParts(-9876543.21),
      ...[-9876543.21, 0, 1, 9876543.21].flatMap(value => formatter.formatToParts(value)),
    ];
    const ignoredParts = ['currency', 'percentSign', 'unit', 'literal'];
    if (resolved.useGrouping) ignoredParts.push('group');
    const discarded = new Set(parts.filter(part => ignoredParts.includes(part.type))
      .map(part => part.value).filter(value => value !== '(' && value !== ')'));
    const separator = parts.find(part => part.type === 'decimal')?.value ?? '.';
    const minus = parts.find(part => part.type === 'minusSign')?.value ?? '-';
    const plus = parts.find(part => part.type === 'plusSign')?.value;
    const percent = resolved.style === 'percent';
    const normalizeText = value => {
      let text = value.trim();
      for (const token of discarded) text = text.replaceAll(token, '');
      for (const [index, digit] of digits.entries()) text = text.replaceAll(digit, String(index));
      text = text.replaceAll(separator, '.').replaceAll(minus, '-').replaceAll('−', '-');
      return (plus ? text.replaceAll(plus, '+') : text).trim();
    };

    return {
      percent,
      hasDecimals: resolved.maximumFractionDigits > 0,
      format: value => value === null ? '' : formatter.format(value),
      acceptsDraft(value, min, max) {
        let text = normalizeText(value);
        if (resolved.currencySign === 'accounting' && min < 0) {
          text = text.replace(/^\(/, '-').replace(/\)$/, '');
        }
        if ((text.startsWith('-') && min >= 0) || (text.startsWith('+') && (!plus || max <= 0))) return false;
        if (resolved.maximumFractionDigits === 0) return /^[+-]?\d*$/.test(text);
        return /^[+-]?\d*(?:\.\d*)?$/.test(text);
      },
      parse(value) {
        if (!value.trim()) return null;
        const text = normalizeText(value);
        const negative = /^\(.*\)$/.test(text);
        const digits = negative ? text.slice(1, -1) : text;
        if (!/^[+-]?(?:\d+(?:\.\d*)?|\.\d+)$/.test(digits)) return NaN;
        const number = Number(digits) * (negative ? -1 : 1);
        if (!Number.isFinite(number)) return NaN;
        return percent ? number / 100 : number;
      },
    };
  }

  function setFlag(element, name, value) {
    if (value && element.getAttribute(name) !== 'true') element.setAttribute(name, 'true');
    else if (!value && element.hasAttribute(name)) element.removeAttribute(name);
  }

  function fractionDigits(value) {
    const [mantissa, exponent = '0'] = String(value).split('e');
    return Math.max(0, (mantissa.split('.')[1]?.length ?? 0) - Number(exponent));
  }

  function connect(field) {
    if (instances.has(field)) return;
    const input = field.querySelector(inputSelector);
    const stored = field.querySelector('[data-jds-number-field-value]');
    if (!input || !stored) return;
    const group = input.closest('[data-slot="number-field-group"]') ?? field;
    const announcement = field.querySelector('[data-jds-number-field-announcement]');
    const min = field.dataset.min === undefined ? -Infinity : Number(field.dataset.min);
    const max = field.dataset.max === undefined ? Infinity : Number(field.dataset.max);
    const format = numberFormat(field.dataset.locale, JSON.parse(field.dataset.formatOptions ?? '{}'));
    if (input.hasAttribute('data-jds-number-inputmode')) {
      const phone = /iPhone|iPod/.test(navigator.userAgent);
      const mobile = phone || /Android/.test(navigator.userAgent);
      input.inputMode = phone && min < 0 ? 'text' : mobile && min >= 0 && format.hasDecimals ? 'decimal' : 'numeric';
    }
    const step = Number(field.dataset.step ?? (format.percent ? 0.01 : 1));
    const base = Number.isFinite(min) ? min : 0;
    const precision = Math.max(fractionDigits(step), fractionDigits(base));
    const clamp = value => Math.min(max, Math.max(min, value));
    const snap = field.dataset.commitBehavior !== 'validate';
    const native = field.dataset.validationBehavior !== 'aria';
    const nativeNumber = document.createElement('input');
    nativeNumber.type = 'number';
    if (Number.isFinite(min)) nativeNumber.min = String(min);
    if (Number.isFinite(max)) nativeNumber.max = String(max);
    nativeNumber.step = field.dataset.step ?? 'any';
    let activeMessage;
    let ownedValidity = '';
    let formatError = '';
    let previousInvalid;
    let shown;
    let draft;
    let dirty = false;
    let repeatTimeout;
    let held;
    let suppressClick;

    const parse = () => input.value === shown ? (stored.value === '' ? null : Number(stored.value)) : format.parse(input.value);
    const stepPosition = value => {
      const position = (value - base) / step;
      const nearest = Math.round(position);
      const tolerance = Math.min(1e-7, Math.max(1, Math.abs(position)) * Number.EPSILON * 2);
      return Math.abs(position - nearest) <= tolerance ? nearest : position;
    };
    const fromStep = index => {
      const value = base + index * step;
      return precision > 0 && precision <= 100 ? Number(value.toFixed(precision)) : value;
    };
    const clampStep = value => clamp(Math.min(fromStep(Math.floor(stepPosition(max))), fromStep(Math.round(stepPosition(value)))));
    const normalize = value => !snap || value === null ? value : field.dataset.step === undefined ? clamp(value) : clampStep(value);

    function nextValue(value, direction) {
      if (value === null || Number.isNaN(value)) {
        const startingPoint = direction > 0 ? min : max;
        return clampStep(Number.isFinite(startingPoint) ? startingPoint : 0);
      }
      if (value < min) return direction > 0 ? min : value;
      if (value > max) return direction < 0 ? clampStep(max) : value;
      const position = stepPosition(value);
      const next = fromStep(direction > 0 ? Math.floor(position) + 1 : Math.ceil(position) - 1);
      return next < min || next > max ? value : next;
    }

    function validate(value) {
      if (input.readOnly || input.matches(':disabled')) return '';
      if (value === null && !native && input.getAttribute('aria-required') === 'true') return 'Enter a number.';
      if (Number.isNaN(value)) return 'Enter a number.';
      if (!snap && value !== null) {
        nativeNumber.value = String(value);
        return nativeNumber.validationMessage;
      }
      return '';
    }

    function setValidity(message) {
      if (input.validity.customError && input.validationMessage !== ownedValidity) return;
      if (!message && !ownedValidity) return;
      input.setCustomValidity(message);
      ownedValidity = message;
    }

    function sync() {
      const disabled = input.matches(':disabled');
      const invalid = input.matches(invalidState);
      const current = parse();
      if (stored.disabled !== input.disabled) stored.disabled = input.disabled;
      const form = input.getAttribute('form');
      if (stored.getAttribute('form') !== form) {
        if (form === null) stored.removeAttribute('form');
        else stored.setAttribute('form', form);
      }
      for (const node of new Set([field, group])) {
        setFlag(node, 'data-disabled', disabled);
        setFlag(node, 'data-invalid', invalid);
        setFlag(node, 'data-readonly', input.readOnly);
      }
      setFlag(field, 'data-required', input.required || input.getAttribute('aria-required') === 'true');
      for (const button of field.querySelectorAll(stepSelector)) {
        const next = nextValue(current, button.slot === 'increment' ? 1 : -1);
        const unavailable = disabled || input.readOnly || button.hasAttribute('data-jds-step-disabled') || next === current;
        if (button.disabled !== unavailable) button.disabled = unavailable;
        if (input.id && button.getAttribute('aria-controls') !== input.id) button.setAttribute('aria-controls', input.id);
      }

      const description = field.querySelector(':scope > [data-slot="description"]');
      const error = field.querySelector(':scope > [data-slot="field-error"]');
      if (error?.hasAttribute('data-jds-validation-message')) {
        const message = invalid ? input.validationMessage || formatError : '';
        if (message !== error.textContent) error.textContent = message;
      }
      const ids = new Set(input.getAttribute('aria-describedby')?.split(/\s+/).filter(Boolean));
      ids.delete(activeMessage);
      ids.delete(description?.id);
      ids.delete(error?.id);
      const active = invalid ? error : description;
      activeMessage = active?.id && !active.hidden && active.textContent.trim() ? active.id : undefined;
      if (activeMessage) ids.add(activeMessage);
      const descriptionIds = [...ids].join(' ') || null;
      if (input.getAttribute('aria-describedby') === descriptionIds) return;
      if (descriptionIds) input.setAttribute('aria-describedby', descriptionIds);
      else input.removeAttribute('aria-describedby');
    }

    function clearNativeError() {
      if (previousInvalid === undefined) return;
      if (previousInvalid === null) input.removeAttribute('aria-invalid');
      else input.setAttribute('aria-invalid', previousInvalid);
      previousInvalid = undefined;
    }

    function showError() {
      if (input.matches(invalidState)) return;
      previousInvalid = input.getAttribute('aria-invalid');
      input.setAttribute('aria-invalid', 'true');
    }

    function updateValidity(value, show = false) {
      formatError = validate(value);
      setValidity(native ? formatError : '');
      if (show && formatError) showError();
      else if (!formatError && input.validity.valid) clearNativeError();
    }

    function write(value, {notify = false, showValidation = false, fromText = false} = {}) {
      value = normalize(value);
      const text = format.format(value);
      if (fromText && value !== null) {
        // Normalize the number typed by the user to the precision displayed by the formatter.
        const displayed = format.parse(text);
        if (Number.isFinite(displayed)) value = snap ? clamp(displayed) : displayed;
      }
      const canonical = value === null ? '' : String(value);
      const changed = stored.value !== canonical;
      stored.value = canonical;
      input.value = shown = draft = text;
      dirty = false;
      updateValidity(value, showValidation);
      sync();
      if (notify && changed) input.dispatchEvent(new Event('change', {bubbles: true}));
    }

    function commit(notify = true) {
      if (!dirty && input.value === shown) return;
      const parsed = parse();
      if (Number.isNaN(parsed) && !snap) {
        updateValidity(parsed, true);
        sync();
        return;
      }
      write(Number.isNaN(parsed) ? field.value : parsed, {notify, showValidation: true, fromText: true});
    }

    function adjust(button, direction) {
      if (input.matches(':disabled') || input.readOnly || button?.disabled) return;
      const previous = field.value;
      const next = nextValue(parse(), direction);
      write(next, {notify: true});
      if (announcement && field.value !== previous) announcement.textContent = shown;
    }

    function stopRepeating() {
      clearTimeout(repeatTimeout);
      held?.removeAttribute('data-pressed');
      held = null;
      document.removeEventListener('pointerup', stopRepeating, true);
      document.removeEventListener('pointercancel', stopRepeating, true);
    }

    Object.defineProperty(field, 'value', {
      configurable: true,
      get: () => stored.value === '' ? null : Number(stored.value),
      set(value) {
        const number = value === null || value === '' ? null : Number(value);
        if (number === null || Number.isFinite(number)) write(number, {notify: true, showValidation: true});
      },
    });
    const initial = field.value;
    write(initial);
    const defaultValue = field.value;

    function updateDraft() {
      if (!format.acceptsDraft(input.value, min, max)) {
        const position = Math.max(0, (input.selectionStart ?? 0) - (input.value.length - draft.length));
        input.value = draft;
        input.setSelectionRange(position, position);
        return;
      }
      draft = input.value;
      dirty = draft !== shown;
      updateValidity(snap ? field.value : parse());
      sync();
    }

    input.addEventListener('input', event => {
      if (!event.isComposing) updateDraft();
    });
    input.addEventListener('compositionend', updateDraft);
    input.addEventListener('change', () => commit(false));
    input.addEventListener('blur', () => commit());
    input.addEventListener('paste', event => {
      if (input.readOnly || input.selectionStart !== 0 || input.selectionEnd !== input.value.length) return;
      const text = event.clipboardData?.getData('text/plain');
      if (!text) return;
      const parsed = format.parse(text);
      event.preventDefault();
      if (!Number.isNaN(parsed)) write(parsed, {notify: true, showValidation: true, fromText: true});
    });
    input.addEventListener('invalid', event => {
      showError();
      sync();
      const error = field.querySelector(':scope > [data-slot="field-error"]');
      if (!error?.textContent.trim() || error.hidden) return;
      if (!event.defaultPrevented && input.form && [...input.form.elements].find(control => control.willValidate && !control.validity.valid) === input) {
        input.focus({focusVisible: true});
      }
      event.preventDefault();
    });
    input.addEventListener('keydown', event => {
      if (event.isComposing || input.readOnly || event.ctrlKey || event.altKey || event.metaKey || event.shiftKey) return;
      if (event.key === 'Enter') {
        commit();
        return;
      }
      const direction = {ArrowUp: 1, PageUp: 1, ArrowDown: -1, PageDown: -1}[event.key];
      if (direction) {
        event.preventDefault();
        adjust(null, direction);
      } else if (event.key === 'Home' && Number.isFinite(min) || event.key === 'End' && Number.isFinite(max)) {
        event.preventDefault();
        write(event.key === 'Home' ? min : clampStep(max), {notify: true});
        if (announcement) announcement.textContent = shown;
      }
    });
    input.addEventListener('wheel', event => {
      if (field.dataset.wheelDisabled === 'true' || input !== document.activeElement || input.readOnly ||
          Math.abs(event.deltaY) <= Math.abs(event.deltaX) || event.ctrlKey) return;
      event.preventDefault();
      adjust(null, Math.sign(event.deltaY));
    }, {passive: false});
    field.addEventListener('pointerdown', event => {
      const button = event.target.closest(stepSelector);
      if (!button || button.disabled || event.button !== 0) return;
      stopRepeating();
      suppressClick = null;
      held = button;
      button.setAttribute('data-pressed', 'true');
      const direction = button.slot === 'increment' ? 1 : -1;
      if (event.pointerType === 'mouse') {
        event.preventDefault();
        input.focus({preventScroll: true});
        suppressClick = button;
        adjust(button, direction);
      }
      const repeat = () => {
        if (!held || !held.isConnected || held.disabled) return stopRepeating();
        suppressClick = button;
        adjust(button, direction);
        repeatTimeout = setTimeout(repeat, 60);
      };
      repeatTimeout = setTimeout(repeat, event.pointerType === 'touch' ? 600 : 400);
      document.addEventListener('pointerup', stopRepeating, true);
      document.addEventListener('pointercancel', stopRepeating, true);
    });
    field.addEventListener('pointerout', event => {
      if (held?.contains(event.target) && !held.contains(event.relatedTarget)) stopRepeating();
    });
    field.addEventListener('contextmenu', event => {
      if (held) event.preventDefault();
    });
    field.addEventListener('click', event => {
      const button = event.target.closest(stepSelector);
      if (!button) return;
      if (suppressClick === button && event.detail > 0) {
        suppressClick = null;
        return;
      }
      adjust(button, button.slot === 'increment' ? 1 : -1);
    });
    const focusState = target => {
      const within = target instanceof Element && group.contains(target);
      setFlag(group, 'data-focus-within', within);
      setFlag(field, 'data-focus-visible', within && target.matches(':focus-visible'));
    };
    field.addEventListener('focusin', event => focusState(event.target));
    field.addEventListener('focusout', event => focusState(event.relatedTarget));
    instances.set(field, {
      sync,
      commit,
      reset: () => {
        clearNativeError();
        write(defaultValue);
      },
    });
  }

  function fieldsInForm(form) {
    return new Set([...form.elements].filter(control => control.matches(inputSelector))
      .map(control => instances.get(control.closest(fieldSelector))).filter(Boolean));
  }

  document.addEventListener('submit', event => {
    if (event.target instanceof HTMLFormElement) {
      for (const field of fieldsInForm(event.target)) field.commit();
    }
  }, true);
  document.addEventListener('reset', event => {
    if (!(event.target instanceof HTMLFormElement)) return;
    queueMicrotask(() => {
      if (!event.defaultPrevented) for (const field of fieldsInForm(event.target)) field.reset();
    });
  });
  document.querySelectorAll(fieldSelector).forEach(connect);
  new MutationObserver(records => {
    const fields = new Set();
    for (const record of records) {
      const field = record.target.closest?.(fieldSelector);
      if (field) fields.add(field);
      if (record.target.matches('fieldset') && record.attributeName === 'disabled') {
        record.target.querySelectorAll(fieldSelector).forEach(child => fields.add(child));
      }
      for (const node of record.addedNodes) {
        if (!(node instanceof Element)) continue;
        if (node.matches(fieldSelector)) fields.add(node);
        node.querySelectorAll(fieldSelector).forEach(child => fields.add(child));
      }
    }
    for (const field of fields) {
      if (instances.has(field)) instances.get(field).sync();
      else connect(field);
    }
  }).observe(document.documentElement, {
    childList: true, subtree: true, attributes: true,
    attributeFilter: ['aria-invalid', 'required', 'disabled', 'readonly', 'hidden', 'id', 'form'],
  });
})();
