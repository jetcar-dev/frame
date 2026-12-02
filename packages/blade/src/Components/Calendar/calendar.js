(() => {
  const selector = ':is([data-slot="calendar"], [data-slot="range-calendar"])[data-jds-calendar]';
  const weekdays = ['sun', 'mon', 'tue', 'wed', 'thu', 'fri', 'sat'];
  const dayMs = 86400000;
  const asDate = day => new Date(day * dayMs);
  const asISO = day => asDate(day).toISOString().slice(0, 10);
  const weekday = day => asDate(day).getUTCDay();
  const instances = new WeakMap();

  function parse(value) {
    if (typeof value !== 'string' || !/^\d{4}-\d{2}-\d{2}$/.test(value)) return null;
    const day = Date.parse(value + 'T00:00:00Z') / dayMs;
    return Number.isFinite(day) && asISO(day) === value && value.slice(0, 4) !== '0000' ? day : null;
  }

  function flag(element, attribute, enabled) {
    if (enabled) {
      if (element.getAttribute(attribute) !== 'true') element.setAttribute(attribute, 'true');
    } else element.removeAttribute(attribute);
  }

  function connect(root) {
    if (instances.has(root)) return;
    const config = JSON.parse(root.dataset.jdsCalendar);
    const block = root.dataset.slot;
    const slotName = name => (name.startsWith('year-picker-') ? 'calendar' : block) + '-' + name;
    const slot = name => '[data-slot="' + slotName(name) + '"]';
    const css = name => 'jds-' + block + '__' + name;
    const pickerSlot = config.range ? 'date-range-picker' : 'date-picker';
    const picker = root.closest('[data-slot="' + pickerSlot + '-popover"]')?.closest('[data-slot="' + pickerSlot + '"]');
    if (picker) {
      const minimum = picker.dataset.min?.slice(0, 10);
      const maximum = picker.dataset.max?.slice(0, 10);
      config.min = minimum || config.min;
      config.max = maximum || config.max;
      if (config.min > config.max) {
        if (!maximum) config.max = '9999-12-31';
        if (!minimum) config.min = '0001-01-01';
      }
      config.locale ??= picker.dataset.locale;
      if (weekdays.includes(picker.dataset.firstDayOfWeek)) config.firstDay ??= picker.dataset.firstDayOfWeek;
      config.name = null;
      config.multiple = false;
      if (picker.dataset.allowsNonContiguousRanges === 'true') config.allowsNonContiguousRanges = true;
      root.querySelector('[data-jds-calendar-values]')?.replaceChildren();
    }
    const pick = name => root.querySelector(slot(name));
    const grids = [...root.querySelectorAll(slot('grid'))].map(element => ({
      element,
      header: element.tHead,
      body: element.tBodies[0],
      offset: Number(element.dataset.offset || 0),
      hidden: element.getAttribute('aria-hidden'),
    }));
    if (!grids.length) return;
    for (const grid of grids) {
      grid.headerTemplate = grid.header?.querySelector('template')?.content.firstElementChild;
      grid.cellTemplate = grid.body?.querySelector('template')?.content.firstElementChild;
    }
    const headings = [...root.querySelectorAll(slot('heading'))].map(element => ({
      element,
      offset: Number(element.dataset.offset || 0),
      format: element.dataset.format ? JSON.parse(element.dataset.format) : null,
      custom: element.hasAttribute('data-jds-custom-heading'),
    }));
    const nav = [...root.querySelectorAll(slot('nav-button'))];
    const announcement = root.querySelector('[data-jds-calendar-announcement]');
    const valueContainer = root.querySelector('[data-jds-calendar-values]');
    const trigger = pick('year-picker-trigger');
    const triggerHeading = pick('year-picker-trigger-heading');
    const yearGrid = pick('year-picker-grid');
    const yearTemplate = yearGrid?.querySelector('template')?.content.firstElementChild;
    const min = parse(config.min);
    const max = parse(config.max);
    let rangeMin = min;
    let rangeMax = max;
    let anchor = null;
    const now = new Date();
    const today = parse([String(now.getFullYear()).padStart(4, '0'), String(now.getMonth() + 1).padStart(2, '0'),
      String(now.getDate()).padStart(2, '0')].join('-'));
    const parseSelection = value => {
      if (value === null) return [];
      if (config.range) {
        const start = parse(value?.start);
        const end = parse(value?.end);
        return start !== null && end !== null && start <= end ? [value.start, value.end] : null;
      }
      const dates = config.multiple ? value : [value];
      if (!Array.isArray(dates) || dates.some(date => parse(date) === null)) return null;
      return [...new Set(dates)];
    };
    const receivedLocale = config.locale ?? (document.documentElement.lang || globalThis.navigator.language);
    let locale;
    try { locale = new Intl.Locale(receivedLocale); } catch { locale = new Intl.Locale(globalThis.navigator.language); }
    const formatters = new Map();
    const getFormatter = options => {
      const key = JSON.stringify(options);
      if (!formatters.has(key)) formatters.set(key, new Intl.DateTimeFormat(locale, {timeZone: 'UTC', ...options}));
      return formatters.get(key);
    };
    const monthLabels = getFormatter({month: 'long', year: 'numeric'});
    const calendar = monthLabels.resolvedOptions().calendar;
    const dateLabels = getFormatter({dateStyle: 'full'});
    const dayLabels = getFormatter({day: 'numeric'});
    const rangeLabels = getFormatter({month: 'long', day: 'numeric', year: 'numeric'});
    const dayNumbers = calendar === 'gregory' || calendar === 'iso8601' ? null
      : getFormatter({day: 'numeric', numberingSystem: 'latn'});
    const yearNumbers = getFormatter({year: 'numeric', numberingSystem: 'latn'});
    const yearLabels = getFormatter(yearGrid?.dataset.format ? JSON.parse(yearGrid.dataset.format) : {year: 'numeric'});
    const localeFirstDay = ((locale.getWeekInfo?.() ?? locale.weekInfo)?.firstDay
      ?? (locale.region === 'US' || ['ko', 'ja'].includes(locale.language) ? 7 : 1)) % 7;
    let firstDay = config.firstDay === null ? localeFirstDay : weekdays.indexOf(config.firstDay);
    const korean = locale.language === 'ko';
    const textInfo = locale.getTextInfo?.() ?? locale.textInfo;
    if (textInfo?.direction === 'rtl' && !root.hasAttribute('dir')) root.dir = 'rtl';
    const clamp = day => Math.min(rangeMax, Math.max(rangeMin, day));
    const dayInMonth = day => dayNumbers
      ? Number(dayNumbers.formatToParts(asDate(day)).find(part => part.type === 'day').value)
      : asDate(day).getUTCDate();
    const monthStart = day => day - dayInMonth(day) + 1;
    const weekStart = day => day - (weekday(day) - firstDay + 7) % 7;
    const monthEnd = start => {
      let next = start + 1;
      while (dayInMonth(next) !== 1) next++;
      return next - 1;
    };
    const yearParts = day => yearNumbers.formatToParts(asDate(day));
    const yearKey = day => yearNumbers.format(asDate(day));

    function yearStart(day) {
      const key = yearKey(day);
      let low = day - 430;
      let high = day;
      while (low < high) {
        const middle = Math.floor((low + high) / 2);
        if (yearKey(middle) === key) high = middle;
        else low = middle + 1;
      }
      return low;
    }

    function nextYear(day) {
      const key = yearKey(day);
      let low = day + 1;
      let high = day + 430;
      while (low < high) {
        const middle = Math.floor((low + high) / 2);
        if (yearKey(middle) === key) low = middle + 1;
        else high = middle;
      }
      return low;
    }

    function shiftMonths(day, amount) {
      if (!amount) return day;
      const number = dayInMonth(day);
      let start = monthStart(day);
      for (let index = 0; index < Math.abs(amount); index++) {
        start = amount > 0 ? monthEnd(start) + 1 : monthStart(start - 1);
      }
      return Math.min(start + number - 1, monthEnd(start));
    }

    let selected = config.selected;
    let focus = clamp(parse(config.initialFocus) ?? parse(selected[0]) ?? today);
    let unit = config.unit;
    let duration = config.duration;
    let start;
    let open = false;
    let unavailableRule = typeof root.isDateUnavailable === 'function' ? root.isDateUnavailable : undefined;
    let rendered = [];
    let years = [];
    const disabled = () => root.dataset.disabled === 'true' || Boolean(root.closest('fieldset:disabled'));
    const readOnly = () => root.dataset.readonly === 'true';
    const outOfRange = day => day < min || day > max;
    const emit = (name, detail) => root.dispatchEvent(new CustomEvent(name, {bubbles: true, detail}));
    const shift = (day, amount) => unit === 'months' ? shiftMonths(day, amount) : day + amount * (unit === 'weeks' ? 7 : 1);
    const base = day => unit === 'months' ? monthStart(day) : unit === 'weeks' || duration > 7 ? weekStart(day) : day;
    const visibleEnd = beginning => shift(beginning, duration) - 1;
    const clampStart = day => {
      const last = shift(base(max), 1 - duration);
      return Math.max(base(min), Math.min(last, day));
    };
    const aligned = day => {
      const offset = {start: 0, center: Math.floor((duration - 1) / 2), end: duration - 1}[config.alignment];
      return windowFor(day, offset);
    };
    const windowFor = (day, offset) => {
      const first = clampStart(shift(base(day), -offset));
      return day > visibleEnd(first) ? clampStart(base(day)) : first;
    };
    const unavailable = day => config.unavailableDates.includes(asISO(day))
      || config.unavailableWeekdays.includes(weekdays[weekday(day)])
      || Boolean(config.range
        ? unavailableRule?.(asISO(day), anchor === null ? null : asISO(anchor))
        : unavailableRule?.(asISO(day)));
    const externalName = (root.getAttribute('aria-labelledby') ?? '').split(/\s+/)
      .map(id => document.getElementById(id)?.textContent.trim()).filter(Boolean).join(' ');
    const name = externalName || config.label;

    function rangeFor(offset) {
      const first = shift(start, offset);
      return [first, unit === 'months' ? monthEnd(first) : visibleEnd(first)];
    }

    function heading(offset = 0, format = null) {
      const [first, last] = rangeFor(offset);
      if (format) {
        const formatter = getFormatter({month: 'long', year: 'numeric', day: unit === 'months' ? undefined : 'numeric', ...format});
        return unit === 'months' ? formatter.format(asDate(first)) : formatter.formatRange(asDate(first), asDate(last));
      }
      return unit === 'months' ? monthLabels.format(asDate(first)) : rangeLabels.formatRange(asDate(first), asDate(last));
    }

    function clone(template, tag, className, name) {
      const element = template?.cloneNode(true) ?? document.createElement(tag);
      element.classList.add(className);
      element.dataset.slot = slotName(name);
      return element;
    }

    function setText(element, text) {
      (element.querySelector('[data-jds-calendar-text]') ?? element).textContent = text;
    }

    function renderGrid(grid) {
      const [first, last] = rangeFor(grid.offset);
      const label = name + ', ' + heading(grid.offset);
      grid.element.setAttribute('aria-label', label);
      const firstCell = unit === 'months' ? weekStart(first) : first;
      let count = last - firstCell + 1;
      if (unit === 'months') count = Math.max(config.weeksInMonth || 0, Math.ceil(count / 7)) * 7;

      if (grid.header) {
        const weekdayLabels = getFormatter({weekday: grid.header.dataset.weekdayStyle || 'short'});
        const line = document.createElement('tr');
        for (let index = 0; index < (unit === 'days' ? Math.min(count, 7) : 7); index++) {
          const header = clone(grid.headerTemplate, 'th', css('header-cell'), 'header-cell');
          setText(header, weekdayLabels.format(asDate(firstCell + index)));
          line.append(header);
        }
        grid.header.replaceChildren(line);
      }
      if (!grid.body) return;
      const content = document.createDocumentFragment();
      let row;
      for (let index = 0; index < count; index++) {
        if (index % 7 === 0) {
          row = document.createElement('tr');
          row.className = css('grid-row');
          content.append(row);
        }
        const day = firstCell + index;
        const item = document.createElement('td');
        row.append(item);
        item.setAttribute('role', 'gridcell');
        const button = clone(grid.cellTemplate, 'button', css('cell'), 'cell');
        const iso = asISO(day);
        button.type = 'button';
        button.dataset.date = iso;
        if (button.id) button.id += '-' + grid.offset + '-' + iso;
        const indicator = config.indicators[iso];
        if (indicator !== undefined && !button.querySelector(slot('cell-indicator'))) {
          const dot = clone(null, 'span', css('cell-indicator'), 'cell-indicator');
          dot.setAttribute('aria-hidden', 'true');
          button.append(dot);
        }
        setText(button, dayLabels.formatToParts(asDate(day)).find(part => part.type === 'day').value);
        const label = dateLabels.format(asDate(day)) + (indicator ? ', ' + indicator : '');
        button.setAttribute('aria-label', label);
        if (day === today) button.setAttribute('aria-current', 'date');
        flag(button, 'data-today', day === today);
        const outside = day < first || day > last;
        flag(button, 'data-outside-month', unit === 'months' && outside);
        flag(button, 'data-outside-visible-range', outside);
        item.append(button);
        rendered.push({day, iso, outside, button, item, label});
      }
      grid.body.replaceChildren(content);
    }

    function renderValues() {
      if (!config.name) return;
      const values = config.range ? [selected[0] ?? '', selected[1] ?? ''] : selected.length || config.multiple ? selected : [''];
      valueContainer.replaceChildren(...values.map((value, index) => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = config.range ? config.name + (index === 0 ? '[start]' : '[end]')
          : config.multiple && !config.name.endsWith('[]') ? config.name + '[]' : config.name;
        input.value = value;
        input.disabled = disabled();
        if (config.form) input.setAttribute('form', config.form);
        return input;
      }));
    }

    function refresh() {
      for (const grid of grids) flag(grid.element, 'aria-readonly', readOnly());
      const rangeStart = anchor === null ? parse(selected[0]) : Math.min(anchor, focus);
      const rangeEnd = anchor === null ? parse(selected[1]) : Math.max(anchor, focus);
      const isRangeInvalid = config.range && anchor === null && rangeStart !== null
        && (root.dataset.invalid === 'true' || outOfRange(rangeStart) || outOfRange(rangeEnd)
          || unavailable(rangeStart) || unavailable(rangeEnd));
      for (const {day, iso, outside, button, item, label} of rendered) {
        const inactive = disabled() || day < rangeMin || day > rangeMax;
        const blocked = inactive || outside;
        const unavailableDate = !outside && unavailable(day);
        const inSelection = config.range ? rangeStart !== null && day >= rangeStart && day <= rangeEnd : selected.includes(iso);
        const isInvalid = inSelection && (config.range ? isRangeInvalid : root.dataset.invalid === 'true');
        const isSelected = !blocked && inSelection && (!unavailableDate || isInvalid);
        flag(button, 'data-disabled', blocked);
        flag(button, 'data-unavailable', unavailableDate);
        flag(button, 'data-selected', isSelected || (config.range && outside && !inactive && inSelection));
        if (config.range) {
          flag(button, 'data-selection-start', isSelected && day === rangeStart);
          flag(button, 'data-selection-end', isSelected && day === rangeEnd);
          const prompt = anchor === null ? (korean ? '범위 선택 시작' : 'Start selecting a range')
            : (korean ? '범위 선택 완료' : 'Finish selecting the range');
          if (day === focus && !blocked && !unavailableDate && !readOnly()) button.setAttribute('aria-description', prompt);
          else button.removeAttribute('aria-description');
          button.setAttribute('aria-label', isSelected ? label + (korean ? ', 선택됨' : ', selected') : label);
        }
        flag(button, 'data-invalid', isInvalid);
        flag(button, 'aria-disabled', blocked || unavailableDate);
        flag(item, 'aria-disabled', blocked || unavailableDate);
        flag(item, 'aria-selected', isSelected && !outside);
        flag(item, 'aria-invalid', isInvalid);
        button.tabIndex = !blocked && day === focus ? 0 : -1;
      }
      for (const button of nav) {
        const previous = button.getAttribute('slot') === 'previous';
        button.disabled = disabled() || open || (previous ? start <= base(rangeMin) : visibleEnd(start) >= rangeMax);
        flag(button, 'data-disabled', button.disabled);
      }
      if (trigger) trigger.disabled = disabled();
      renderValues();
    }

    function render() {
      root.classList.toggle('jds-' + block + '--day-view', unit === 'days');
      root.classList.toggle('jds-' + block + '--week-view', unit === 'weeks');
      const title = heading();
      if (announcement) announcement.textContent = name + ', ' + title;
      root.setAttribute('aria-label', name + ', ' + title);
      for (const part of headings) {
        if (!part.custom) part.element.textContent = heading(part.offset, part.format);
      }
      if (triggerHeading && !triggerHeading.hasAttribute('data-jds-custom-heading')) {
        const format = triggerHeading.dataset.format ? JSON.parse(triggerHeading.dataset.format) : null;
        triggerHeading.textContent = heading(Number(triggerHeading.dataset.offset || 0), format);
      }
      if (trigger) trigger.setAttribute('aria-label', title + (korean ? ', 연도 선택' : ', year selector'));
      rendered = [];
      for (const grid of grids) renderGrid(grid);
      refresh();
    }

    function focusCell() {
      rendered.find(item => item.day === focus && !item.outside)?.button.focus({preventScroll: true});
    }

    function setFocus(day, move = false) {
      const next = clamp(day);
      if (focus === next) {
        if (move && !open) focusCell();
        return;
      }
      focus = next;
      if (focus < start || focus > visibleEnd(start)) {
        start = windowFor(focus, focus < start ? duration - 1 : 0);
        render();
      } else refresh();
      if (move && !open) focusCell();
      emit('focuschange', asISO(focus));
    }

    function movePage(amount, move) {
      const count = amount * (config.pageBehavior === 'single' ? 1 : duration);
      const next = clampStart(shift(start, count));
      if (next === start) return;
      start = next;
      focus = clamp(Math.max(start, Math.min(visibleEnd(start), shift(focus, count))));
      render();
      if (move) focusCell();
      emit('focuschange', asISO(focus));
    }

    function updateSelection(next, notify = true) {
      if (JSON.stringify(next) === JSON.stringify(selected)) return;
      selected = next;
      refresh();
      if (notify) emit('change', root.value);
    }

    function setAnchor(day) {
      anchor = day;
      rangeMin = min;
      rangeMax = max;
      flag(root, 'data-selecting', anchor !== null);
      if (anchor === null || config.allowsNonContiguousRanges
        || !(unavailableRule || config.unavailableDates.length || config.unavailableWeekdays.length)) return;
      for (let date = anchor - 1, end = Math.max(min, shift(anchor, -duration)); date >= end; date--) {
        if (unavailable(date)) { rangeMin = date + 1; break; }
      }
      for (let date = anchor + 1, end = Math.min(max, shift(anchor, duration)); date <= end; date++) {
        if (unavailable(date)) { rangeMax = date - 1; break; }
      }
    }

    const selectable = day => day !== null && day >= rangeMin && day <= rangeMax && !unavailable(day);

    function selectRange(day, keyboard = false) {
      if (anchor === null) {
        setAnchor(day);
        const next = keyboard && [day + 1, day - 1].find(selectable);
        setFocus(next || day, true);
        refresh();
        return;
      }
      const first = Math.min(anchor, day);
      const last = Math.max(anchor, day);
      if (!config.allowsNonContiguousRanges && (unavailableRule || config.unavailableDates.length || config.unavailableWeekdays.length)) {
        for (let date = first; date <= last; date++) {
          if (unavailable(date)) return;
        }
      }
      setAnchor(null);
      setFocus(day, true);
      updateSelection([asISO(first), asISO(last)]);
      refresh();
      emit('rangecommit', {start: asISO(first), end: asISO(last)});
    }

    function showYears() {
      if (!years.length) {
        const list = document.createDocumentFragment();
        for (let day = yearStart(min); day <= max; day = nextYear(day)) {
          const element = clone(yearTemplate, 'button', 'jds-calendar-year-picker__year-cell', 'year-picker-year-cell');
          const parts = yearParts(day);
          element.dataset.year = parts.find(part => ['year', 'relatedYear', 'yearName'].includes(part.type))?.value ?? yearKey(day);
          element.dataset.yearStart = String(day);
          element.setAttribute('role', 'option');
          element.tabIndex = -1;
          const label = yearLabels.format(asDate(day));
          element.setAttribute('aria-label', label);
          setText(element, label);
          list.append(element);
          years.push(element);
        }
        yearGrid.replaceChildren(list);
      }
      const selectedYear = yearStart(focus);
      for (const element of years) {
        const matches = Number(element.dataset.yearStart) === selectedYear;
        flag(element, 'data-selected', matches);
        element.tabIndex = matches ? 0 : -1;
        element.setAttribute('aria-selected', String(matches));
      }
      const current = years.find(element => element.dataset.selected);
      const dayGrid = grids[0].element.getBoundingClientRect();
      const bounds = root.getBoundingClientRect();
      yearGrid.style.top = (dayGrid.top - bounds.top) + 'px';
      yearGrid.style.height = dayGrid.height + 'px';
      return current;
    }

    function setOpen(next, move = true, notify = true) {
      if (!trigger || !yearGrid || open === next || (next && disabled())) return;
      open = next;
      flag(trigger, 'data-open', open);
      flag(yearGrid, 'data-open', open);
      trigger.setAttribute('aria-expanded', String(open));
      yearGrid.setAttribute('aria-hidden', String(!open));
      yearGrid.inert = !open;
      for (const {element, hidden} of grids) {
        element.inert = open;
        if (open) element.setAttribute('aria-hidden', 'true');
        else if (hidden === null) element.removeAttribute('aria-hidden');
        else element.setAttribute('aria-hidden', hidden);
      }
      refresh();
      if (open) {
        const current = showYears();
        if (move) current?.focus();
        else if (current && (current.offsetTop < yearGrid.scrollTop
          || current.offsetTop + current.offsetHeight > yearGrid.scrollTop + yearGrid.clientHeight)) {
          yearGrid.scrollTop = current.offsetTop - (yearGrid.clientHeight - current.offsetHeight) / 2;
        }
      } else if (move) trigger.focus({preventScroll: true});
      if (notify) emit('yearpickeropenchange', open);
    }

    function changeYear(targetStart) {
      const currentMonth = monthStart(focus);
      let offset = 0;
      for (let month = monthStart(yearStart(focus)); month < currentMonth; month = monthEnd(month) + 1) offset++;
      const month = Math.min(shiftMonths(monthStart(targetStart), offset), monthStart(nextYear(targetStart) - 1));
      setFocus(Math.max(targetStart, Math.min(monthEnd(month), month + dayInMonth(focus) - 1)));
      setOpen(false);
    }

    const outsideCell = slot('cell') + '[data-outside-visible-range="true"]';
    root.addEventListener('mousedown', event => {
      if (event.target.closest(outsideCell)?.closest(selector) === root) event.preventDefault();
    });

    let skipRangeClick = false;
    let dragListeners;
    if (config.range) {
      const cellDate = target => {
        const cell = target instanceof Element ? target.closest(slot('cell')) : null;
        return cell && cell.closest(selector) === root && !cell.matches(outsideCell)
          && cell.getAttribute('aria-disabled') !== 'true' ? parse(cell.dataset.date) : null;
      };
      root.addEventListener('pointerover', event => {
        if (anchor === null || disabled() || readOnly() || event.pointerType === 'touch') return;
        const date = cellDate(event.target);
        if (selectable(date)) setFocus(date, document.activeElement.matches(slot('cell')) && root.contains(document.activeElement));
      });
      root.addEventListener('pointerdown', event => {
        skipRangeClick = false;
        if (event.defaultPrevented || event.button !== 0 || open || disabled() || readOnly() || dragListeners) return;
        const date = cellDate(event.target);
        if (!selectable(date)) return;
        const touch = event.pointerType === 'touch';
        const existing = anchor;
        const start = parse(selected[0]);
        const end = parse(selected[1]);
        const boundary = existing === null && root.dataset.invalid !== 'true'
          && start !== end && (date === start || date === end);
        const opposite = boundary ? (date === start ? end : start) : date;
        dragListeners = new AbortController();
        const {signal} = dragListeners;
        const hit = pointer => cellDate(touch
          ? document.elementFromPoint(pointer.clientX, pointer.clientY) : pointer.target);
        const stop = () => {
          dragListeners.abort();
          dragListeners = null;
        };
        let dragging = false;
        const begin = () => {
          if (disabled() || readOnly() || open) return;
          dragging = true;
          if (existing === null) setAnchor(opposite);
          if (focus === clamp(date)) refresh();
          setFocus(date, true);
        };
        if (touch) {
          // Give vertical scrolling priority until the user holds the date.
          const hold = setTimeout(begin, 200);
          signal.addEventListener('abort', () => clearTimeout(hold), {once: true});
          document.addEventListener('pointermove', move => {
            if (move.pointerId !== event.pointerId) return;
            if (dragging) {
              const next = hit(move);
              if (selectable(next) && next !== focus) setFocus(next, true);
            } else if (Math.hypot(move.clientX - event.clientX, move.clientY - event.clientY) > 10) {
              stop();
            }
          }, {signal});
          root.addEventListener('touchmove', move => {
            if (dragging) move.preventDefault();
          }, {passive: false, signal});
        } else begin();
        document.addEventListener('pointerup', release => {
          if (release.pointerId !== event.pointerId) return;
          stop();
          if (!dragging) return;
          const last = hit(release);
          if (!selectable(last) || disabled() || readOnly()) return;
          skipRangeClick = true;
          if (existing !== null || last !== date) selectRange(last);
          else if (boundary) {
            setAnchor(date);
            refresh();
          }
        }, {capture: true, signal});
        document.addEventListener('pointercancel', cancel => {
          if (cancel.pointerId !== event.pointerId) return;
          stop();
          if (!dragging) return;
          setAnchor(existing);
          refresh();
        }, {signal});
      });
    }

    root.addEventListener('click', event => {
      const button = event.target.closest('button');
      if (!button || button.closest(selector) !== root || disabled()) return;
      if (button === trigger) {
        setOpen(!open);
      } else if (button.matches(slot('year-picker-year-cell'))) {
        changeYear(Number(button.dataset.yearStart));
      } else if (nav.includes(button)) {
        movePage(button.getAttribute('slot') === 'previous' ? -1 : 1, false);
      } else if (button.matches(slot('cell')) && button.getAttribute('aria-disabled') !== 'true' && !readOnly()) {
        const iso = button.dataset.date;
        if (config.range) {
          if (event.detail && skipRangeClick) {
            skipRangeClick = false;
            return;
          }
          selectRange(parse(iso), !event.detail && button.matches('[data-focus-visible="true"], :focus-visible:not([data-focused])'));
          return;
        }
        setFocus(parse(iso));
        updateSelection(config.multiple ? (selected.includes(iso) ? selected.filter(value => value !== iso) : [...selected, iso]) : [iso]);
      }
    });

    root.addEventListener('keydown', event => {
      if (event.altKey || event.ctrlKey || event.metaKey || disabled()) return;
      const {key, target} = event;
      const rtl = getComputedStyle(root).direction === 'rtl';
      if (open && key === 'Escape') {
        event.preventDefault();
        event.stopPropagation();
        setOpen(false);
      } else if (anchor !== null && key === 'Escape') {
        if (!picker) {
          event.preventDefault();
          event.stopPropagation();
        }
        setAnchor(null);
        refresh();
      } else if (open && target.matches(slot('year-picker-year-cell'))) {
        const index = years.indexOf(target);
        const offset = {ArrowLeft: rtl ? 1 : -1, ArrowRight: rtl ? -1 : 1, ArrowUp: -3, ArrowDown: 3}[key];
        const next = key === 'Home' ? years[0] : key === 'End' ? years.at(-1) : years[index + offset];
        if (!next) return;
        event.preventDefault();
        target.tabIndex = -1;
        next.tabIndex = 0;
        next.focus();
      } else if (!open && target.matches(slot('cell'))) {
        const current = parse(target.dataset.date);
        const offset = {ArrowLeft: rtl ? 1 : -1, ArrowRight: rtl ? -1 : 1, ArrowUp: -7, ArrowDown: 7}[key];
        if (key === 'PageUp' || key === 'PageDown') {
          const direction = key === 'PageUp' ? -1 : 1;
          if (unit === 'days') movePage(direction, true);
          else if (event.shiftKey) setFocus(shiftMonths(current, direction * (unit === 'months' ? 12 : 1)), true);
          else setFocus(shift(current, direction), true);
        } else if (key === 'Home' || key === 'End') {
          const first = unit === 'days' ? start : unit === 'weeks' ? weekStart(current) : monthStart(current);
          const last = unit === 'days' ? visibleEnd(start) : unit === 'weeks' ? first + 6 : monthEnd(first);
          setFocus(key === 'Home' ? first : last, true);
        } else if (unit === 'days' && (key === 'ArrowUp' || key === 'ArrowDown')) {
          movePage(key === 'ArrowUp' ? -1 : 1, true);
        } else if (offset) setFocus(current + offset, true);
        else return;
        event.preventDefault();
      }
    });

    root.addEventListener('focusin', event => {
      if (!open && event.target.matches(slot('cell')) && !event.target.matches(outsideCell)) {
        setFocus(parse(event.target.dataset.date));
      }
    });

    Object.defineProperties(root, {
      value: {
        configurable: true,
        get: () => config.range ? (selected.length ? {start: selected[0], end: selected[1]} : null)
          : config.multiple ? [...selected] : selected[0] ?? null,
        set(value) {
          const next = parseSelection(value);
          if (next === null) return;
          if (anchor !== null) {
            setAnchor(null);
            refresh();
          }
          if (next.length) setFocus(parse(next[0]), root.contains(document.activeElement) && document.activeElement.matches(slot('cell')));
          updateSelection(next);
        },
      },
      focusedValue: {
        configurable: true, get: () => asISO(focus),
        set(value) {
          const date = parse(value);
          if (date !== null) setFocus(date, root.contains(document.activeElement) && document.activeElement.matches(slot('cell')));
        },
      },
      isYearPickerOpen: {configurable: true, get: () => open, set: value => setOpen(Boolean(value))},
      isDateUnavailable: {
        configurable: true, get: () => unavailableRule,
        set(value) {
          unavailableRule = typeof value === 'function' ? value : undefined;
          if (anchor !== null) {
            setAnchor(anchor);
            setFocus(focus, root.contains(document.activeElement) && document.activeElement.matches(slot('cell')));
          }
          refresh();
        },
      },
      firstDayOfWeek: {
        configurable: true, get: () => weekdays[firstDay],
        set(value) {
          if (value !== null && !weekdays.includes(value)) return;
          firstDay = value === null ? localeFirstDay : weekdays.indexOf(value);
          if (unit === 'weeks') start = aligned(focus);
          render();
          if (open) showYears();
        },
      },
      visibleDuration: {
        configurable: true, get: () => ({[unit]: duration}),
        set(value) {
          const entries = Object.entries(value ?? {});
          if (entries.length !== 1 || !['months', 'weeks', 'days'].includes(entries[0][0])
            || !Number.isInteger(entries[0][1]) || entries[0][1] < 1) return;
          [unit, duration] = entries[0];
          if (anchor !== null) setAnchor(anchor);
          start = aligned(focus);
          render();
          if (open) showYears();
        },
      },
    });
    start = aligned(focus);
    instances.set(root, {
      config,
      refresh() {
        if (open && disabled()) setOpen(false, false);
        if (anchor !== null && (disabled() || readOnly())) setAnchor(null);
        refresh();
      },
      reset() {
        setOpen(false, false, false);
        setAnchor(null);
        dragListeners?.abort();
        dragListeners = null;
        skipRangeClick = false;
        selected = config.selected;
        focus = clamp(parse(config.initialFocus) ?? parse(selected[0]) ?? today);
        start = aligned(focus);
        render();
        if (config.open) setOpen(true, false, false);
      },
    });
    render();
    if (config.open) setOpen(true, config.autoFocus, false);
    else if (config.autoFocus && !disabled()) focusCell();
    if (yearGrid) {
      const observer = new ResizeObserver(() => {
        if (!open) return;
        const bounds = root.getBoundingClientRect();
        const grid = grids[0].element.getBoundingClientRect();
        yearGrid.style.top = (grid.top - bounds.top) + 'px';
        yearGrid.style.height = grid.height + 'px';
      });
      observer.observe(grids[0].element);
    }
  }

  document.addEventListener('reset', event => {
    if (!(event.target instanceof HTMLFormElement)) return;
    queueMicrotask(() => {
      if (event.defaultPrevented) return;
      for (const root of document.querySelectorAll(selector)) {
        const instance = instances.get(root);
        if (!instance) continue;
        const form = instance.config.form ? document.getElementById(instance.config.form) : root.closest('form');
        if (form === event.target) instance.reset();
      }
    });
  });
  document.querySelectorAll(selector).forEach(connect);
  new MutationObserver(records => {
    for (const record of records) {
      if (record.type === 'attributes') {
        if (record.target.matches(selector)) instances.get(record.target)?.refresh();
        if (record.target.matches('fieldset')) record.target.querySelectorAll(selector).forEach(root => instances.get(root)?.refresh());
      }
      for (const node of record.addedNodes) {
        if (!(node instanceof Element)) continue;
        if (node.matches(selector)) connect(node);
        node.querySelectorAll(selector).forEach(connect);
      }
    }
  }).observe(document.documentElement, {childList: true, subtree: true, attributes: true,
    attributeFilter: ['disabled', 'data-disabled', 'data-readonly', 'data-invalid']});
})();
