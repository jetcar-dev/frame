(() => {
  const fieldSelector = '[data-slot="date-field"], [data-slot="time-field"], [data-slot="date-picker"], [data-slot="date-range-picker"]';
  const rangeValueSelector = '[data-jds-date-range-picker-value]';
  const valueSelector = '[data-jds-date-field-value], [data-jds-time-field-value], [data-jds-date-picker-value], ' + rangeValueSelector;
  const inputSelector = '[data-slot="date-input-group-input"]';
  const segmentSelector = '[data-slot="date-input-group-segment"][role="spinbutton"]';
  const timePattern = /^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/;
  const dateLimits = {year: [1, 9999], month: [1, 12], day: [1, 31]};
  const pageSteps = {year: 5, month: 2, day: 7, hour: 2, minute: 15, second: 15};
  const datePlaceholders = {
    de: {year: 'jjjj', month: 'mm', day: 'tt'},
    en: {year: 'yyyy', month: 'mm', day: 'dd'},
    es: {year: 'aaaa', month: 'mm', day: 'dd'},
    fr: {year: 'aaaa', month: 'mm', day: 'jj'},
    ja: {year: '年', month: '月', day: '日'},
    ko: {year: '연도', month: '월', day: '일'},
    zh: {year: '年', month: '月', day: '日'},
  };
  const formatOptions = ['data-granularity', 'data-hour-cycle', 'data-locale', 'data-leading-zeros', 'data-placeholder-value'];
  const stateOptions = ['data-disabled', 'data-readonly', 'data-required', 'data-jds-forced-invalid', 'data-min', 'data-max'];
  const instances = new WeakMap();

  function daysInMonth(year, month) {
    if (month === 2) return year % 4 === 0 && (year % 100 !== 0 || year % 400 === 0) ? 29 : 28;
    return [4, 6, 9, 11].includes(month) ? 30 : 31;
  }

  function indianMonthLength(year, month) {
    if (month === 1) return daysInMonth(year + 78, 2) === 29 ? 31 : 30;
    return month <= 6 ? 31 : 30;
  }

  function indianDateToISO({year, month, day}) {
    const date = new Date(0);
    date.setUTCFullYear(year + 78, 2, indianMonthLength(year, 1) === 31 ? 21 : 22);
    for (let current = 1; current < month; current++) day += indianMonthLength(year, current);
    date.setUTCDate(date.getUTCDate() + day - 1);
    return date.toISOString().split('T')[0];
  }

  function parseDate(value) {
    const parts = /^(\d{4})-(\d{2})-(\d{2})(?:T(.+))?$/.exec(value);
    if (!parts) return null;
    const [year, month, day] = parts.slice(1, 4).map(Number);
    const time = parts[4] || '00:00:00';
    if (year < 1 || month < 1 || month > 12 || day < 1 || day > daysInMonth(year, month) || !timePattern.test(time)) return null;
    return {year, month, day, time};
  }

  function formatField(field, isDate) {
    const {granularity, hourCycle, leadingZeros} = field.dataset;
    const hasTime = granularity !== 'day';
    const style = leadingZeros === 'true' ? '2-digit' : 'numeric';
    const indian = field.dataset.slot === 'date-range-picker' && /(?:^|-)ca-indian(?:-|$)/i.test(field.dataset.locale ?? '');
    const calendar = indian ? 'indian' : 'gregory';
    const options = {
      timeZone: 'UTC',
      calendar: isDate ? calendar : undefined,
      year: isDate ? 'numeric' : undefined,
      month: isDate ? style : undefined,
      day: isDate ? style : undefined,
      hour: hasTime ? style : undefined,
      minute: hasTime && granularity !== 'hour' ? '2-digit' : undefined,
      second: granularity === 'second' ? '2-digit' : undefined,
      hourCycle: hourCycle === '12' ? 'h12' : hourCycle === '24' ? 'h23' : undefined,
    };
    let formatter;
    try {
      formatter = new Intl.DateTimeFormat(field.dataset.locale, options);
    } catch {
      formatter = new Intl.DateTimeFormat(undefined, options);
    }
    const resolved = formatter.resolvedOptions();
    const number = new Intl.NumberFormat(resolved.locale, {numberingSystem: resolved.numberingSystem, useGrouping: false});
    const digits = Array.from({length: 10}, (_, digit) => number.format(digit));
    const timeAt = (hour, minute = 0, second = 0) => new Date(Date.UTC(2000, 0, 1, hour, minute, second));
    const parts = formatter.formatToParts(timeAt(9, 1, 2)).flatMap(part => [
      ...(part.type === 'hour' ? [{type: 'literal', value: '\u2066'}] : []),
      part.type === 'era' ? {type: 'literal', value: part.value} : part,
      ...(hasTime && part.type === granularity ? [{type: 'literal', value: '\u2069'}] : []),
    ]);
    const period = [0, 12].map(hour => formatter.formatToParts(timeAt(hour)).find(part => part.type === 'dayPeriod')?.value);
    const spokenHour = new Intl.DateTimeFormat(resolved.locale, {hour: 'numeric', hourCycle: resolved.hourCycle, timeZone: 'UTC'});
    const is12Hour = resolved.hourCycle === 'h12' || resolved.hourCycle === 'h11';
    const startsAtOne = resolved.hourCycle === 'h12' || resolved.hourCycle === 'h24';
    const hourMin = startsAtOne ? 1 : 0;
    const hourMax = (is12Hour ? 11 : 23) + hourMin;
    const language = resolved.locale.split('-')[0];
    const korean = language === 'ko';
    const longMonth = isDate && new Intl.DateTimeFormat(resolved.locale, {month: 'long', calendar, timeZone: 'UTC'});
    const numericIndian = indian && new Intl.DateTimeFormat('en-US', {
      calendar, year: 'numeric', month: 'numeric', day: 'numeric', timeZone: 'UTC',
    });
    const dateLabels = isDate && new Intl.DisplayNames(resolved.locale, {type: 'dateTimeField'});

    return {
      parts,
      period,
      is12Hour,
      hourMin,
      hourMax,
      hasTime,
      maxYear: indian ? 9921 : 9999,
      daysInMonth: indian ? indianMonthLength : daysInMonth,
      dateParts(date) {
        if (!indian) return date;
        const gregorian = new Date(0);
        gregorian.setUTCFullYear(date.year, date.month - 1, date.day);
        const parts = numericIndian.formatToParts(gregorian);
        return {...date, ...Object.fromEntries(parts.filter(({type}) => Object.hasOwn(dateLimits, type))
          .map(({type, value}) => [type, Number(value)]))};
      },
      serializeDate(date) {
        if (indian) return indianDateToISO(date);
        return [String(date.year).padStart(4, '0'), String(date.month).padStart(2, '0'), String(date.day).padStart(2, '0')].join('-');
      },
      empty: korean ? '비어 있음' : 'Empty',
      label(type) {
        if (dateLabels) return dateLabels.of(type);
        return korean ? {hour: '시', minute: '분', second: '초', dayPeriod: '오전/오후'}[type]
          : {hour: 'hour', minute: 'minute', second: 'second', dayPeriod: 'AM/PM'}[type];
      },
      messages: isDate
        ? (korean
          ? {required: '날짜를 입력하세요.', incomplete: '날짜를 끝까지 입력하세요.', range: '허용 범위의 날짜를 입력하세요.'}
          : {required: 'Enter a date.', incomplete: 'Enter a complete date.', range: 'Enter a date within the allowed range.'})
        : (korean
          ? {required: '시간을 입력하세요.', incomplete: '시간을 끝까지 입력하세요.', range: '허용 범위의 시간을 입력하세요.'}
          : {required: 'Enter a time.', incomplete: 'Enter a complete time.', range: 'Enter a time within the allowed range.'}),
      parseDigits: value => digits.reduce((text, digit, index) => text.replaceAll(digit, String(index)), value),
      describeHour: hour => spokenHour.format(timeAt(hour)),
      describeMonth: month => longMonth.format(indian ? new Date(indianDateToISO({year: 1948, month, day: 1})) : new Date(Date.UTC(2000, month - 1, 1))),
      prompt(type) {
        return (datePlaceholders[language] || datePlaceholders.en)[type] ?? '––';
      },
      display(type, value) {
        if (type === 'dayPeriod') return period[value];
        const padded = type === 'minute' || type === 'second' || (type !== 'year'
          && (leadingZeros === 'true' || (leadingZeros !== 'false' && resolved[type] === '2-digit')));
        return Array.from(String(value).padStart(padded ? 2 : 1, '0'), digit => digits[Number(digit)]).join('');
      },
    };
  }

  function flag(element, name, enabled) {
    if (!element) return;
    if (enabled && element.getAttribute(name) !== 'true') element.setAttribute(name, 'true');
    else if (!enabled) element.removeAttribute(name);
  }

  function connectInput(field, input, stored, template, onRender) {

    const group = input.closest('[data-slot="date-input-group"]');
    const label = field.querySelector(':scope > [data-slot="label"]');
    const description = field.querySelector(':scope > [data-slot="description"]');
    const error = field.querySelector(':scope > [data-slot="field-error"]');
    const labelText = (input.getAttribute('aria-labelledby') ?? '').split(/\s+/)
      .map(id => document.getElementById(id)?.textContent.trim()).filter(Boolean).join(' ')
      || input.getAttribute('aria-label');
    const externalDescription = (input.getAttribute('aria-describedby') ?? '').split(/\s+/)
      .filter(id => id && id !== description?.id && id !== error?.id);
    const defaultValue = stored.defaultValue;
    const isDate = field.dataset.slot !== 'time-field';
    const isRequired = () => field.dataset.required === 'true';
    const ariaValidation = () => field.dataset.validationBehavior === 'aria';
    let formatter;
    let segments;
    let values;
    let underlying;
    let placeholder;
    let showValidation = false;
    let showIncomplete = false;
    let valueOnFocus;
    let entered = '';
    let message = '';

    function splitValue(value) {
      let date;
      if (isDate) {
        const today = new Date();
        date = formatter.dateParts(parseDate(value || '') ??
          {year: today.getFullYear(), month: today.getMonth() + 1, day: today.getDate(), time: '00:00:00'});
      }
      const [hour, minute, second = 0] = (date?.time || value || '00:00:00').split(':').map(Number);
      return {...date, hour, minute, second};
    }

    function displayValues({time, hour, ...parts}) {
      const hourLimit = formatter.is12Hour ? 12 : 24;
      return {
        ...parts,
        hour: hour % hourLimit || (formatter.hourMin === 1 ? hourLimit : 0),
        dayPeriod: hour >= 12 ? 1 : 0,
      };
    }

    function setValue(value, notify = false) {
      underlying = splitValue(value || field.dataset.placeholderValue);
      values = value ? displayValues(underlying) : {};
      entered = '';
      if (notify && ariaValidation()) showValidation = true;
      render(notify);
    }

    function configure() {
      let value = stored.value;
      if (isDate && value.length === 10 && underlying) {
        const {hour, minute, second} = underlying;
        value += 'T' + [hour, minute, second].map(part => String(part).padStart(2, '0')).join(':');
      }
      formatter = formatField(field, isDate);
      placeholder = displayValues(splitValue(field.dataset.placeholderValue));
      const focusedType = input.contains(document.activeElement) ? document.activeElement.dataset.type : null;
      segments = new Map();
      const nodes = formatter.parts.map(({type, value}) => {
        if (type === 'literal') {
          const literal = document.createElement('span');
          literal.className = 'jds-date-input-group__segment';
          literal.dataset.slot = 'date-input-group-segment';
          literal.dataset.type = 'literal';
          literal.setAttribute('aria-hidden', 'true');
          literal.textContent = value;
          return literal;
        }
        const segment = template.content.firstElementChild.cloneNode(true);
        if (segment.id) segment.id += '-' + type;
        segment.dataset.type = type;
        segment.setAttribute('role', 'spinbutton');
        segment.spellcheck = false;
        segment.setAttribute('autocorrect', 'off');
        segment.enterKeyHint = 'next';
        if (type !== 'dayPeriod') segment.inputMode = 'numeric';
        segments.set(type, segment);
        return segment;
      });
      input.replaceChildren(...nodes, template);
      setValue(value);
      if (focusedType) (segments.get(focusedType) ?? segments.values().next().value)?.focus();
    }

    function draftValue() {
      const parts = [...segments.keys()];
      if (parts.every(type => values[type] === undefined)) return '';
      if (parts.some(type => values[type] === undefined) || values.hour < formatter.hourMin) return null;
      let date = '';
      if (isDate) {
        const {year, month, day} = values;
        if (year < 1 || month < 1 || day < 1 || day > formatter.daysInMonth(year, month)) return null;
        date = formatter.serializeDate({year, month, day});
        if (date.length !== 10) return null;
        if (!formatter.hasTime) return date;
      }
      const hour = formatter.is12Hour ? values.hour % 12 + values.dayPeriod * 12 : values.hour % 24;
      const time = [hour, values.minute ?? underlying.minute, values.second ?? underlying.second]
        .map(value => String(value).padStart(2, '0')).join(':');
      return isDate ? date + 'T' + time : time;
    }

    function limits(type) {
      if (type === 'hour') return [formatter.hourMin, formatter.hourMax];
      if (type === 'year') return [1, formatter.maxYear];
      return dateLimits[type] ?? (type === 'dayPeriod' ? [0, 1] : [0, 59]);
    }

    function rangeBound(value) {
      if (!value || !isDate) return value;
      if (!formatter.hasTime) return value.slice(0, 10);
      return value.length === 10 ? value + 'T00:00:00' : value;
    }

    function render(notify = false) {
      const draft = draftValue();
      const value = draft ?? stored.value;
      const changed = stored.value !== value;
      if (changed) stored.value = value;
      if (draft !== null) showIncomplete = false;
      stored.required = isRequired() && !ariaValidation();
      stored.disabled = field.dataset.disabled === 'true';
      stored.readOnly = field.dataset.readonly === 'true';
      const disabled = stored.matches(':disabled');
      const minValue = rangeBound(field.dataset.min);
      const maxValue = rangeBound(field.dataset.max);
      const rangeError = value && ((minValue && value < minValue) || (maxValue && value > maxValue));
      const messages = formatter.messages;
      message = '';
      if (!disabled && !stored.readOnly) {
        if (draft === null) message = messages.incomplete;
        else if (rangeError) message = messages.range;
        else if (!value && isRequired()) message = messages.required;
      }
      flag(input, 'aria-disabled', disabled);
      flag(group, 'data-disabled', disabled);
      flag(group, 'data-readonly', stored.readOnly);

      for (const [type, segment] of segments) {
        const current = values[type];
        const isPlaceholder = current === undefined;
        const text = isPlaceholder && type !== 'dayPeriod' ? formatter.prompt(type) : formatter.display(type, current ?? placeholder[type]);
        if (segment.textContent !== text) segment.textContent = text;
        const [min, max] = limits(type);
        segment.setAttribute('aria-valuemin', String(min));
        segment.setAttribute('aria-valuemax', String(max));
        if (isPlaceholder) segment.removeAttribute('aria-valuenow');
        else segment.setAttribute('aria-valuenow', String(current));
        let spoken = text;
        if (!isPlaceholder && type === 'hour') {
          const hour24 = formatter.is12Hour ? current % 12 + (values.dayPeriod ?? 0) * 12 : current % 24;
          spoken = formatter.describeHour(hour24);
        } else if (!isPlaceholder && type === 'month') {
          const month = formatter.describeMonth(current || placeholder.month);
          if (month !== text) spoken = text + ' – ' + month;
        }
        segment.setAttribute('aria-valuetext', isPlaceholder ? formatter.empty : spoken);
        if (!segment.hasAttribute('aria-label')) {
          const partLabel = formatter.label(type);
          segment.setAttribute('aria-label', labelText ? partLabel + ', ' + labelText : partLabel);
        }
        flag(segment, 'data-placeholder', isPlaceholder);
        flag(segment, 'data-disabled', disabled);
        flag(segment, 'aria-disabled', disabled);
        flag(segment, 'aria-required', isRequired());
        flag(segment, 'aria-readonly', stored.readOnly);
        segment.tabIndex = disabled ? -1 : 0;
        segment.contentEditable = disabled || stored.readOnly ? 'false' : 'true';
      }

      onRender(notify && changed);
    }

    function describe(invalid) {
      flag(group, 'data-invalid', invalid);
      flag(input, 'aria-invalid', invalid);
      const active = invalid ? error : description;
      const references = active?.id && !active.hidden && active.textContent.trim()
        ? [...externalDescription, active.id] : externalDescription;
      const descriptionIds = references.join(' ');
      if (descriptionIds) input.setAttribute('aria-describedby', descriptionIds);
      else input.removeAttribute('aria-describedby');
      const firstSegment = segments.values().next().value;
      for (const segment of segments.values()) {
        if (descriptionIds && (segment === firstSegment || invalid)) segment.setAttribute('aria-describedby', descriptionIds);
        else segment.removeAttribute('aria-describedby');
        flag(segment, 'data-invalid', invalid);
        flag(segment, 'aria-invalid', invalid);
      }
    }

    function focusFrom(type, offset) {
      const order = [...segments.keys()];
      const next = segments.get(order[order.indexOf(type) + offset]);
      if (next) {
        next.focus();
      } else if (field.dataset.slot === 'date-range-picker') {
        const inputs = [...group.querySelectorAll(inputSelector)];
        const adjacent = inputs[inputs.indexOf(input) + offset];
        const adjacentSegments = adjacent?.querySelectorAll(segmentSelector);
        adjacentSegments?.[offset > 0 ? 0 : adjacentSegments.length - 1]?.focus();
      }
    }

    function setSegment(type, value) {
      values[type] = value;
      if (type === 'hour' && formatter.is12Hour) values.dayPeriod ??= placeholder.dayPeriod;
      if (ariaValidation()) showValidation = true;
      render(true);
    }

    function erase(type) {
      if (values[type] === undefined) {
        focusFrom(type, -1);
        return;
      }
      const shorter = type === 'dayPeriod' ? 0 : Math.trunc(values[type] / 10);
      if (shorter) values[type] = shorter;
      else delete values[type];
      entered = shorter ? String(shorter) : '';
      render(true);
      if (type === 'dayPeriod') focusFrom(type, -1);
    }

    function insert(type, text) {
      if (type === 'dayPeriod') {
        const key = text.toLowerCase();
        const index = formatter.period.findIndex((period, index) => period.toLowerCase().startsWith(key) || key === ['a', 'p'][index]);
        if (index < 0) return;
        setSegment(type, index);
        focusFrom(type, 1);
        return;
      }
      const digit = formatter.parseDigits(text);
      if (!/^\d$/.test(digit)) return;
      const [, max] = limits(type);
      const typed = entered + digit;
      const value = Number(typed) <= max ? Number(typed) : Number(digit);
      setSegment(type, value);
      if (Number(typed + '0') > max || typed.length >= String(max).length) {
        entered = '';
        focusFrom(type, 1);
      } else entered = typed;
    }

    function editKey(event) {
      const segment = event.target.closest(segmentSelector);
      if (!segment || !input.contains(segment) || event.isComposing || event.ctrlKey || event.metaKey || event.altKey || stored.matches(':disabled')) return;
      const {type} = segment.dataset;
      const {key} = event;
      if (key === 'ArrowLeft' || key === 'ArrowRight') {
        const rtl = getComputedStyle(input).direction === 'rtl';
        focusFrom(type, (key === 'ArrowLeft') !== rtl ? -1 : 1);
        event.preventDefault();
        return;
      }
      if (stored.readOnly) return;
      const [min, max] = limits(type);
      const page = pageSteps[type] ?? 1;
      const offset = {ArrowUp: 1, ArrowDown: -1, PageUp: page, PageDown: -page}[key];
      if (offset) {
        const length = max - min + 1;
        const current = values[type];
        let next;
        if (current === undefined && type !== 'dayPeriod') {
          next = placeholder[type];
          if (type === 'hour' && formatter.is12Hour) values.dayPeriod = placeholder.dayPeriod;
        } else if (type === 'year') {
          const step = Math.abs(offset);
          const adjusted = offset > 0 ? (Math.floor(current / step) + 1) * step : (Math.ceil(current / step) - 1) * step;
          next = adjusted > max ? min : Math.max(min, adjusted);
        } else if (Math.abs(offset) === 15) {
          const step = offset > 0 ? Math.floor(current / page) + 1 : Math.ceil(current / page) - 1;
          next = (step * page + length) % length;
        } else {
          next = ((current ?? 0) - min + offset + length) % length + min;
        }
        setSegment(type, next);
      } else if (key === 'Home' || key === 'End') {
        const wrapsAtTwelve = type === 'hour' && formatter.is12Hour && min === 1;
        setSegment(type, key === 'Home' ? (wrapsAtTwelve ? max : min) : (wrapsAtTwelve ? max - 1 : max));
      } else if (key === 'Backspace' || key === 'Delete') {
        erase(type);
      } else return;
      entered = key === 'Backspace' || key === 'Delete' ? entered : '';
      event.preventDefault();
    }

    function segmentInput(event) {
      const segment = event.target.closest(segmentSelector);
      if (!segment) return;
      event.preventDefault();
      if (stored.matches(':disabled') || stored.readOnly || event.isComposing) return;
      if (event.inputType.startsWith('deleteContent')) erase(segment.dataset.type);
      else if (event.data) insert(segment.dataset.type, event.data);
    }

    function focusState(target, previous) {
      const within = target instanceof Element && group?.contains(target);
      flag(group, 'data-focus-within', Boolean(within));
      const visible = Boolean(within && target.matches(':focus-visible'));
      flag(field, 'data-focus-visible', visible);
      if (previous?.matches(segmentSelector)) {
        flag(previous, 'data-focused', false);
        flag(previous, 'data-focus-visible', false);
      }
      if (within && target.matches(segmentSelector)) {
        flag(target, 'data-focused', true);
        flag(target, 'data-focus-visible', visible);
      }
    }

    input.addEventListener('keydown', editKey);
    input.addEventListener('beforeinput', segmentInput);
    input.addEventListener('compositionend', event => {
      const segment = event.target.closest(segmentSelector);
      if (!segment) return;
      if (event.data && !stored.matches(':disabled') && !stored.readOnly) insert(segment.dataset.type, event.data);
      render();
    });
    input.addEventListener('paste', event => {
      const text = event.clipboardData?.getData('text/plain').trim();
      if (stored.readOnly || stored.matches(':disabled') || !text) return;
      event.preventDefault();
      if (isDate ? parseDate(text) : timePattern.test(text)) setValue(text, true);
      else if (event.target.matches(segmentSelector)) insert(event.target.dataset.type, text);
    });
    field.addEventListener('focusin', event => {
      if (input.contains(event.target) && !input.contains(event.relatedTarget)) valueOnFocus = stored.value;
      entered = '';
      focusState(event.target);
    });
    field.addEventListener('focusout', event => {
      focusState(event.relatedTarget, event.target);
      if (!input.contains(event.target) || input.contains(event.relatedTarget)) return;
      if ([...segments.keys()].every(type => values[type] !== undefined) && draftValue() === null) {
        if (values.hour < formatter.hourMin) values.hour = formatter.hourMax;
        if (isDate) {
          values.year = Math.max(1, values.year);
          values.month = Math.max(1, values.month);
          values.day = Math.max(1, Math.min(values.day, formatter.daysInMonth(values.year, values.month)));
        }
        render(true);
      }
      if (stored.value !== valueOnFocus) {
        showValidation = true;
        render();
      }
    });
    field.addEventListener('click', event => {
      if (stored.dataset.jdsDateRangePickerValue === 'end' || stored.matches(':disabled')
        || event.target.closest('button, a[href], input, [role="spinbutton"]')) return;
      if (label?.contains(event.target) || group?.contains(event.target)) segments.values().next().value?.focus();
    });
    stored.addEventListener('invalid', event => {
      showValidation = true;
      showIncomplete = true;
      render();
      if (!stored.form || [...stored.form.elements].find(element => element.willValidate && !element.validity.valid) === stored) {
        segments.values().next().value?.focus({focusVisible: true});
      }
      event.preventDefault();
    });

    return {
      stored, configure, setValue, describe,
      validValue: value => typeof value === 'string' && (isDate ? parseDate(value) : timePattern.test(value)),
      get validationMessage() { return message; },
      get revealError() { return message && draftValue() === null ? showIncomplete : showValidation; },
      sync: () => render(),
      reset() {
        showValidation = false;
        showIncomplete = false;
        setValue(defaultValue);
      },
    };
  }

  function connect(field) {
    if (instances.has(field)) return;
    const range = field.dataset.slot === 'date-range-picker';
    const keys = range ? ['start', 'end'] : [null];
    const controls = keys.map(key => {
      const input = field.querySelector(inputSelector + (key ? '[slot="' + key + '"]' : ''));
      const stored = field.querySelector(':scope > ' + (key ? '[data-jds-date-range-picker-value="' + key + '"]' : ':is(' + valueSelector + ')'));
      return {input, stored, template: input?.querySelector('template[data-jds-date-input-segment]')};
    });
    if (controls.some(({input, stored, template}) => !input || !stored || !template)) return;
    const error = field.querySelector(':scope > [data-slot="field-error"][data-jds-validation-message]');
    const korean = (field.dataset.locale || document.documentElement.lang).toLowerCase().startsWith('ko');
    const parts = [];
    let batching = true;
    let lastValue;

    const getValue = () => {
      const [start, end] = parts.map(part => part.stored.value || null);
      return range ? (start && end ? {start, end} : null) : start;
    };

    function refresh(notify = false) {
      if (batching) return;
      const value = getValue();
      const messages = parts.map(part => part.validationMessage);
      if (range && !parts[0].stored.matches(':disabled') && !parts[0].stored.readOnly) {
        const [start, end] = parts.map(part => part.stored.value);
        if (value && start > end) messages[1] ||= korean ? '종료 날짜는 시작 날짜 이후여야 합니다.' : 'End date must be on or after the start date.';
        else if (Boolean(start) !== Boolean(end)) {
          messages[start ? 1 : 0] ||= korean ? '시작 날짜와 종료 날짜를 모두 입력하세요.' : 'Enter both dates.';
        }
      }
      const invalid = field.dataset.jdsForcedInvalid === 'true'
        || messages.some((message, index) => message && (parts[index].revealError || (range && parts.some(part => part.revealError))));
      flag(field, 'data-invalid', invalid);
      if (error && error.textContent !== (messages.find(Boolean) || '')) error.textContent = messages.find(Boolean) || '';
      parts.forEach((part, index) => {
        part.stored.setCustomValidity(field.dataset.validationBehavior === 'aria' ? '' : messages[index]);
        part.describe(invalid);
      });
      const serialized = JSON.stringify(value);
      if (notify && serialized !== lastValue) {
        lastValue = serialized;
        field.dispatchEvent(range ? new CustomEvent('change', {bubbles: true, detail: value}) : new Event('change', {bubbles: true}));
      } else lastValue = serialized;
    }

    for (const {input, stored, template} of controls) parts.push(connectInput(field, input, stored, template, refresh));
    const batch = (action, notify = false) => {
      batching = true;
      parts.forEach(action);
      batching = false;
      refresh(notify);
    };
    Object.defineProperty(field, 'value', {
      configurable: true,
      get: getValue,
      set(value) {
        const next = range && value !== null ? keys.map(key => value?.[key]) : keys.map(() => value);
        if (next.some((part, index) => part !== null && part !== '' && !parts[index].validValue(part))) return;
        if (range && value !== null && (next.some(part => !part) || next[0] > next[1])) return;
        batch((part, index) => part.setValue(next[index], true), true);
      },
    });
    instances.set(field, {
      configure: () => batch(part => part.configure()),
      sync: () => batch(part => part.sync()),
      reset: () => batch(part => part.reset()),
    });
    instances.get(field).configure();
    if (field.dataset.autofocus === 'true' && !controls[0].stored.matches(':disabled')) {
      controls[0].input.querySelector(segmentSelector)?.focus();
    }
  }

  document.addEventListener('reset', event => {
    if (!(event.target instanceof HTMLFormElement)) return;
    const fields = new Set([...event.target.elements].filter(element => element.matches(valueSelector))
      .map(element => element.closest(fieldSelector)));
    queueMicrotask(() => {
      if (!event.defaultPrevented) {
        for (const field of fields) instances.get(field)?.reset();
      }
    });
  });
  document.querySelectorAll(fieldSelector).forEach(connect);
  new MutationObserver(records => {
    const changed = new Map();
    for (const record of records) {
      if (record.type === 'attributes') {
        if (record.target.matches(fieldSelector)) {
          const needsLayout = formatOptions.includes(record.attributeName);
          changed.set(record.target, needsLayout || changed.get(record.target));
        } else if (record.target.matches('fieldset') && record.attributeName === 'disabled') {
          record.target.querySelectorAll(fieldSelector).forEach(field => changed.set(field, changed.get(field) ?? false));
        }
      }
      for (const node of record.addedNodes) {
        if (!(node instanceof Element)) continue;
        if (node.matches(fieldSelector)) connect(node);
        node.querySelectorAll(fieldSelector).forEach(connect);
      }
    }
    for (const [field, needsLayout] of changed) {
      if (needsLayout) instances.get(field)?.configure();
      else instances.get(field)?.sync();
    }
  }).observe(document.documentElement, {
    subtree: true, childList: true, attributes: true,
    attributeFilter: ['disabled', ...formatOptions, ...stateOptions],
  });
})();
