(() => {
  const rootSelector = '[data-slot="select"].jds-select, [data-slot="autocomplete"].jds-autocomplete, [data-slot="combo-box"].jds-combo-box';
  const itemSelector = '[data-slot="list-box-item"][role="option"]';
  const slot = name => '[data-slot="' + name + '"]';
  const instances = new WeakMap();
  let openSelect;

  function flag(element, name, enabled) {
    if (!element) return;
    if (enabled) {
      if (element.getAttribute(name) !== 'true') element.setAttribute(name, 'true');
    } else element.removeAttribute(name);
  }

  function connect(root) {
    if (instances.has(root)) return;
    const kind = root.dataset.slot;
    const combo = kind === 'combo-box';
    const comboInput = combo ? root.querySelector(slot('input')) : null;
    const toggle = root.querySelector(slot(kind + '-trigger'));
    const trigger = toggle || comboInput;
    const control = comboInput || trigger;
    const anchorElement = comboInput?.closest(slot('combo-box-input-group')) || trigger;
    const popover = root.querySelector(slot(kind + '-popover'));
    const list = popover?.querySelector(slot('list-box'));
    const native = root.querySelector(':scope > [data-jds-select-native]');
    if (!trigger || !list || !native || (combo && !comboInput)) return;
    const value = (combo ? root : trigger).querySelector(slot(kind + '-value'));
    const valueContent = value?.querySelector('[data-jds-select-value-content]');
    const valueTemplate = value?.querySelector('template[data-jds-select-value-template]');
    const clear = (kind === 'autocomplete' ? root : trigger).querySelector(slot(kind + '-clear-button'));
    const indicator = trigger.querySelector('.jds-' + kind + '__indicator');
    const filter = popover.querySelector(slot('autocomplete-filter'));
    const searchInput = comboInput || filter?.querySelector(slot('search-field-input'));
    const searchField = filter?.querySelector(slot('search-field'));
    const searchClear = filter?.querySelector(slot('search-field-clear-button'));
    const emptyState = (filter || popover).querySelector(slot('empty-state'));
    const activeOwner = searchInput || list;
    const collator = searchInput && new Intl.Collator(searchInput.lang || document.documentElement.lang || undefined,
      {usage: 'search', sensitivity: 'base'});
    if (searchInput) {
      popover.id ||= list.id + '-popover';
      searchInput.setAttribute('role', 'combobox');
      searchInput.setAttribute('aria-autocomplete', 'list');
      searchInput.setAttribute('aria-controls', list.id);
      searchInput.setAttribute('aria-expanded', 'false');
    }
    const label = root.querySelector(':scope > [data-slot="label"]');
    const description = root.querySelector(':scope > [data-slot="description"]');
    const error = root.querySelector(':scope > [data-slot="field-error"]');
    const descriptionIds = (control.getAttribute('aria-describedby') ?? '').split(/\s+/)
      .filter(id => id && id !== description?.id && id !== error?.id);
    const originalName = control.getAttribute('aria-label') || list.getAttribute('aria-label');
    const labelId = label?.id || list.getAttribute('aria-labelledby');
    const defaultValues = JSON.parse(root.dataset.jdsDefaultValue || '[]');
    popover.dataset.preferredPlacement ||= popover.dataset.placement || 'bottom';
    const motion = matchMedia('(prefers-reduced-motion: reduce)');
    const reduceMotion = () => motion.matches || popover.closest('[data-reduce-motion="true"]');
    const emit = (name, detail) => root.dispatchEvent(new CustomEvent(name, {bubbles: true, detail}));
    const ariaValidation = () => root.dataset.validationBehavior === 'aria';
    const manualFilter = () => (combo ? root : filter)?.hasAttribute('data-manual-filter');
    const allowsCustomText = combo && root.dataset.allowCustomValue === 'true';
    const textSubmission = combo && root.dataset.formValue === 'text';
    const defaultOptions = new Map();
    let items = [];
    let selected = defaultValues;
    let active = null;
    let open = false;
    let filterDraft = false;
    let committedText = comboInput?.value ?? '';
    let showValidation = false;
    let typeBuffer = '';
    let lastKeystroke = 0;
    let animationRevision = 0;

    if (labelId) {
      list.setAttribute('aria-labelledby', labelId);
      popover.setAttribute('aria-labelledby', labelId);
      if (combo && !originalName) control.setAttribute('aria-labelledby', labelId);
      else if (value?.id && !originalName) trigger.setAttribute('aria-labelledby', [value.id, labelId].join(' '));
    } else for (const element of [list, popover]) {
      element.setAttribute('aria-label', originalName || 'Options');
    }

    const disabled = () => root.dataset.disabled === 'true' || native.matches(':disabled');
    const readOnly = () => combo && (root.dataset.readonly === 'true' || comboInput.readOnly);
    const contains = target => root.contains(target) || (target instanceof Element && root.id
      && target.closest('[aria-controls]')?.getAttribute('aria-controls') === root.id);
    const enabledItems = () => items.filter(item => item.dataset.disabled !== 'true' && !item.hidden);
    const canShowSuggestions = () => root.dataset.allowsEmptyCollection === 'true' || items.some(item => !item.hidden);
    const key = item => item.dataset.key;
    const text = item => item.dataset.textValue;
    const itemNamed = name => items.find(item => key(item) === name);

    function filterOptions() {
      if (!searchInput) return;
      const query = searchInput.value.normalize().trim();
      const length = [...query].length;
      const shouldFilter = !manualFilter() && (!combo || filterDraft);
      let hasResults = false;
      for (const item of items) {
        const characters = [...text(item).normalize()];
        item.hidden = shouldFilter && length > 0 && !characters.some((_, index) => (
          collator.compare(characters.slice(index, index + length).join(''), query) === 0
        ));
        hasResults ||= !item.hidden;
      }
      for (const section of list.querySelectorAll(slot('list-box-section'))) {
        section.hidden = !section.querySelector(itemSelector + ':not([hidden])');
      }
      if (emptyState) emptyState.hidden = hasResults;
      if (searchClear) {
        const empty = searchInput.value === '';
        searchClear.disabled = empty;
        searchClear.tabIndex = empty ? -1 : 0;
        flag(searchClear, 'aria-hidden', empty);
        flag(searchClear, 'data-disabled', empty);
      }
      if (active?.hidden) setActive(null, false);
    }

    searchInput?.addEventListener('input', event => {
      if (event.isComposing) return;
      if (combo) {
        filterDraft = true;
        if (!native.multiple && !comboInput.value) {
          committedText = '';
          setSelection([], true, false);
        }
        if (textSubmission) validate();
      }
      filterOptions();
      list.scrollTop = 0;
      setActive(null, false);
      emit('filterchange', searchInput.value);
      if (combo) syncSuggestions();
      if (open) position();
    });
    searchClear?.addEventListener('click', () => {
      searchInput.focus({preventScroll: true});
      searchInput.value = '';
      searchInput.dispatchEvent(new Event('input', {bubbles: true}));
    });
    function validate() {
      const empty = textSubmission ? !comboInput.value : selected.length === 0;
      const required = root.dataset.required === 'true';
      native.required = required && !ariaValidation() && !textSubmission;
      if (textSubmission) comboInput.required = required && !ariaValidation();
      flag(list, 'aria-required', required);
      if (combo) flag(control, 'aria-required', required);
      const invalid = root.dataset.jdsForcedInvalid === 'true' || (showValidation && empty && required && !disabled());
      flag(control, 'aria-invalid', invalid);
      flag(root, 'data-invalid', invalid);
      if (error?.hasAttribute('data-jds-validation-message')) {
        const message = invalid && empty && required ? ((textSubmission ? comboInput : native).validationMessage || 'Select an option.') : '';
        if (error.textContent !== message) error.textContent = message;
      }
      const hint = invalid ? error : description;
      const references = [...descriptionIds, ...(hint?.id && !hint.hidden && hint.textContent.trim() ? [hint.id] : [])];
      if (references.length) control.setAttribute('aria-describedby', references.join(' '));
      else control.removeAttribute('aria-describedby');
    }

    function syncSuggestions() {
      if (!combo || !filterDraft || document.activeElement !== comboInput) return;
      const hasSuggestions = canShowSuggestions();
      if (open && !hasSuggestions) setOpen(false);
      else if (!open && root.dataset.menuTrigger !== 'manual' && hasSuggestions) {
        setOpen(true, {move: false});
      }
    }

    function renderSelection() {
      const nativeOptions = new Map(Array.from(native.options, option => [option.value, option]));
      const picked = selected.map(name => nativeOptions.get(name)).filter(Boolean);
      const labels = picked.map(option => option.textContent);
      for (const item of items) {
        const checked = selected.includes(key(item));
        flag(item, 'data-selected', checked);
        item.setAttribute('aria-selected', String(checked));
      }
      for (const option of native.options) {
        const checked = selected.includes(option.value) || (!native.multiple && !picked.length && !option.value);
        if (option.selected !== checked) option.selected = checked;
      }
      if (valueContent) {
        if (picked.length && valueTemplate) {
          const fragments = picked.flatMap((option, index) => {
            const content = valueTemplate.content.cloneNode(true);
            for (const node of content.querySelectorAll('[data-select-text]')) node.textContent = option.textContent;
            for (const node of content.querySelectorAll('[data-select-key]')) node.textContent = option.value;
            return [...(index ? [document.createTextNode(', ')] : []), content];
          });
          valueContent.replaceChildren(...fragments);
        } else if (picked.length) {
          const locale = value.closest('[lang]')?.lang || undefined;
          valueContent.textContent = value.dataset.jdsSelectListFormat === 'true' && typeof Intl.ListFormat === 'function'
            ? new Intl.ListFormat(locale).format(labels)
            : labels.join(', ');
        } else {
          valueContent.textContent = value.dataset.placeholderText ?? root.dataset.placeholder;
        }
        flag(value, 'data-placeholder', !picked.length);
      }
      if (!combo && originalName && trigger.hasAttribute('aria-label')) {
        trigger.setAttribute('aria-label', originalName + (picked.length ? ', ' + labels.join(', ') : ''));
      }
      flag(clear, 'data-empty', !picked.length);
      if (clear instanceof HTMLButtonElement) {
        clear.disabled = !picked.length || disabled();
        clear.tabIndex = clear.disabled ? -1 : 0;
        flag(clear, 'aria-hidden', !picked.length);
      }
      validate();
    }

    function syncInput() {
      if (!combo) return;
      const option = [...native.options].find(option => option.value === selected[0]);
      committedText = native.multiple ? '' : option?.textContent ?? '';
      comboInput.value = committedText;
      filterDraft = false;
      if (!open || native.multiple) filterOptions();
    }

    function commitInput() {
      if (!combo || !filterDraft) return;
      const match = !native.multiple && items.find(item => item.dataset.disabled !== 'true'
        && collator.compare(text(item), comboInput.value) === 0);
      if (match) {
        setSelection([key(match)]);
        syncInput();
      } else if (allowsCustomText && !native.multiple) {
        committedText = comboInput.value;
        setSelection([], true, false);
      } else {
        comboInput.value = native.multiple ? '' : committedText;
      }
      filterDraft = false;
      if (!open) filterOptions();
      validate();
    }

    function setSelection(next, notify = true, updateInput = true) {
      const keepRemoteSelection = manualFilter();
      const nativeOptions = keepRemoteSelection ? [...native.options] : [];
      const values = [...new Set(next)].filter(name => itemNamed(name)
        || (name && nativeOptions.some(option => option.value === name)));
      const normalized = native.multiple ? values : values.slice(0, 1);
      if (JSON.stringify(normalized) === JSON.stringify(selected)) return;
      selected = normalized;
      for (const option of nativeOptions) {
        if (option.value && !itemNamed(option.value) && !selected.includes(option.value)) option.remove();
      }
      if (updateInput) syncInput();
      if (notify && ariaValidation()) showValidation = true;
      renderSelection();
      if (notify) emit('change', root.value);
    }

    function refreshOptions() {
      const blocked = JSON.parse(root.dataset.disabledKeys || '[]');
      items = [...list.querySelectorAll(itemSelector)];
      const nativeOptions = new Map(Array.from(native.options, option => [option.value, option]));
      const empty = native.multiple ? [] : [nativeOptions.get('') ?? new Option('', '')];
      const seen = new Set();
      items = items.filter(item => {
        const value = key(item);
        if (!value || seen.has(value)) return false;
        seen.add(value);
        return true;
      });
      const options = items.map(item => {
        if (!item.id) item.id = list.id + '-option-' + encodeURIComponent(key(item));
        const option = nativeOptions.get(key(item)) ?? new Option();
        option.text = text(item);
        option.value = key(item);
        option.disabled = item.dataset.jdsItemDisabled === 'true' || blocked.includes(key(item));
        option.defaultSelected = defaultValues.includes(option.value);
        flag(item, 'data-disabled', option.disabled);
        flag(item, 'aria-disabled', option.disabled);
        item.tabIndex = -1;
        item.dataset.selectionMode = native.multiple ? 'multiple' : 'single';
        return option;
      });
      const remote = manualFilter();
      // Keep the submitted option and its label even if the search results no longer include it.
      const retained = remote ? selected.filter(name => !seen.has(name))
        .map(name => nativeOptions.get(name)).filter(Boolean) : [];
      if (remote) {
        for (const option of options) {
          if (option.defaultSelected) defaultOptions.set(option.value, option);
        }
      }
      native.replaceChildren(...empty, ...options, ...retained);
      filterOptions();
      for (const [index, section] of [...list.querySelectorAll(slot('list-box-section'))].entries()) {
        const title = section.querySelector(':scope > [data-slot="header"]');
        if (!title) continue;
        if (!title.id) title.id = list.id + '-section-' + (index + 1);
        section.setAttribute('aria-labelledby', title.id);
      }
      if (active && !enabledItems().includes(active)) setActive(null, false);
      if (selected.some(name => !itemNamed(name) && !retained.some(option => option.value === name))) {
        setSelection(selected);
      } else renderSelection();
      if (combo && !filterDraft && selected.length && !committedText && root.dataset.initialInput === undefined) syncInput();
      if (combo) syncSuggestions();
      if (open) position();
    }

    function setActive(item, keyboard, scroll = keyboard, hovered = !keyboard) {
      if (active && active !== item) {
        flag(active, 'data-focused', false);
        flag(active, 'data-focus-visible', false);
        flag(active, 'data-hovered', false);
      }
      active = item;
      if (!active) {
        activeOwner.removeAttribute('aria-activedescendant');
        return;
      }
      activeOwner.setAttribute('aria-activedescendant', active.id);
      flag(active, 'data-focused', true);
      flag(active, 'data-focus-visible', keyboard);
      flag(active, 'data-hovered', hovered);
      if (scroll) active.scrollIntoView({block: 'nearest'});
    }

    function position() {
      const anchor = anchorElement.getBoundingClientRect();
      const gap = Number(popover.dataset.offset) || 0;
      const margin = 12;
      const viewport = window.visualViewport;
      const left = viewport?.offsetLeft ?? 0;
      const top = viewport?.offsetTop ?? 0;
      const width = viewport?.width ?? innerWidth;
      const height = viewport?.height ?? innerHeight;
      const right = left + width;
      const bottom = top + height;
      const below = bottom - anchor.bottom - gap - margin;
      const above = anchor.top - top - gap - margin;
      const inline = root.classList.contains('jds-inline-select');
      popover.style.setProperty('--trigger-width', Math.min(anchor.width, width - 2 * margin) + 'px');
      if (inline) popover.style.removeProperty('--jds-inline-select-available-width');
      const natural = filter
        ? Math.min(320, list.scrollHeight) + (searchField?.offsetHeight ?? 0) + parseFloat(getComputedStyle(popover).paddingTop)
          + (emptyState?.hidden === false ? emptyState.offsetHeight : 0)
        : list.scrollHeight;
      const [side, align] = popover.dataset.preferredPlacement.split(' ');
      let placement = side === 'top' ? 'top' : 'bottom';
      if (placement === 'top' && natural > above && below > above) placement = 'bottom';
      if (placement === 'bottom' && natural > below && above > below) placement = 'top';
      let horizontal = side === 'left' || side === 'right';
      if (horizontal) {
        placement = side;
        if (inline) {
          const before = anchor.left - left - gap - margin;
          const after = right - anchor.right - gap - margin;
          const desired = popover.offsetWidth;
          const shouldFlip = side === 'left' ? desired > before && after > before : desired > after && before > after;
          if (shouldFlip) placement = side === 'left' ? 'right' : 'left';
          const space = placement === 'left' ? before : after;
          const minimum = Math.min(desired, 8 * parseFloat(getComputedStyle(document.documentElement).fontSize));
          if (space < minimum) {
            placement = above > below ? 'top' : 'bottom';
            horizontal = false;
          } else {
            popover.style.setProperty('--jds-inline-select-available-width', space + 'px');
          }
        }
      }
      const maxHeight = horizontal ? height - 2 * margin : placement === 'bottom' ? below : above;
      popover.style.maxHeight = Math.max(0, maxHeight) + 'px';
      popover.dataset.placement = placement;
      const {offsetWidth, offsetHeight} = popover;
      const rtl = getComputedStyle(root).direction === 'rtl';
      const center = anchor.left + (anchor.width - offsetWidth) / 2;
      const start = rtl ? anchor.right - offsetWidth : anchor.left;
      let x = align === 'start' ? start : align === 'end' ? anchor.left + anchor.right - start - offsetWidth : center;
      let y = placement === 'top' ? anchor.top - gap - offsetHeight : anchor.bottom + gap;
      if (horizontal) {
        x = placement === 'left' ? anchor.left - gap - offsetWidth : anchor.right + gap;
        y = align === 'start' || align === 'top' ? anchor.top
          : align === 'end' || align === 'bottom' ? anchor.bottom - offsetHeight : anchor.top + (anchor.height - offsetHeight) / 2;
      }
      x = Math.max(left + margin, Math.min(x, right - margin - offsetWidth));
      y = Math.max(top + margin, Math.min(y, bottom - margin - offsetHeight));
      popover.style.left = x + 'px';
      popover.style.top = y + 'px';
      popover.style.setProperty('--trigger-anchor-point', horizontal
        ? (placement === 'left' ? 'right center' : 'left center')
        : anchor.left + anchor.width / 2 - x + 'px ' + (placement === 'top' ? 'bottom' : 'top'));
    }

    function animatePopover(state, name, finish) {
      if (reduceMotion()) {
        finish();
        return;
      }

      const revision = animationRevision;
      flag(popover, state, true);
      const complete = () => {
        if (revision !== animationRevision) return;
        flag(popover, state, false);
        finish();
      };
      const waitForAnimation = () => {
        const animation = popover.getAnimations().find(animation => animation.animationName === name);
        if (!animation) return false;
        animation.finished.then(complete, complete);
        return true;
      };
      if (!waitForAnimation()) requestAnimationFrame(() => {
        if (revision === animationRevision && !waitForAnimation()) complete();
      });
    }

    function finishClosing() {
      if (popover.hidePopover && popover.matches(':popover-open')) popover.hidePopover();
      popover.hidden = true;
      setActive(null, false);
      if (combo) {
        filterOptions();
        list.scrollTop = 0;
        return;
      }
      if (!searchInput) return;
      const previousQuery = searchInput.value;
      searchInput.value = '';
      filterOptions();
      list.scrollTop = 0;
      if (previousQuery && manualFilter()) emit('filterchange', '');
    }

    function setOpen(next, {restore = false, move = true, initial = null} = {}) {
      if (next === open || (next && (disabled() || readOnly() || (combo && !canShowSuggestions())
        || (filter && !items.length && root.dataset.allowsEmptyCollection !== 'true')))) return;
      const interrupted = popover.hasAttribute('data-entering') || popover.hasAttribute('data-exiting');
      if (interrupted) {
        const {opacity, transform} = getComputedStyle(popover);
        popover.style.setProperty('--jds-picker-from-opacity', opacity);
        popover.style.setProperty('--jds-picker-from-transform', transform);
      } else {
        popover.style.removeProperty('--jds-picker-from-opacity');
        popover.style.removeProperty('--jds-picker-from-transform');
      }
      animationRevision++;
      flag(popover, 'data-entering', false);
      flag(popover, 'data-exiting', false);
      open = next;
      trigger.setAttribute('aria-expanded', String(open));
      flag(root, 'data-open', open);
      flag(trigger, 'data-open', open);
      flag(indicator, 'data-open', open);
      if (open) {
        const keyboard = move && trigger.matches(':focus-visible');
        openSelect?.close();
        openSelect = controller;
        popover.hidden = false;
        popover.inert = false;
        popover.removeAttribute('aria-hidden');
        trigger.setAttribute('aria-controls', combo || !searchInput ? list.id : popover.id);
        if (popover.showPopover && !popover.matches(':popover-open')) popover.showPopover();
        position();
        if (searchInput) {
          searchInput.setAttribute('aria-expanded', 'true');
          if (move) searchInput.focus({preventScroll: true});
        } else if (move) list.focus({preventScroll: true});
        const candidates = enabledItems();
        const activeItem = candidates.find(item => selected.includes(key(item)))
          ?? ((!combo && searchInput) || initial === null ? null : (initial === 'last' ? candidates.at(-1) : candidates[0]));
        setActive(activeItem || null, keyboard, true, false);
        animatePopover('data-entering', 'jds-select-enter', () => {});
      } else {
        openSelect = null;
        if (restore) control.focus({preventScroll: true});
        trigger.removeAttribute('aria-controls');
        popover.inert = true;
        popover.setAttribute('aria-hidden', 'true');
        activeOwner.removeAttribute('aria-activedescendant');
        searchInput?.setAttribute('aria-expanded', 'false');
        animatePopover('data-exiting', 'jds-select-exit', finishClosing);
      }
      emit('openchange', open);
    }

    function choose(item) {
      if (!item || item.hidden || disabled() || readOnly() || item.dataset.disabled === 'true') return;
      const name = key(item);
      setSelection(native.multiple ? (selected.includes(name) ? selected.filter(item => item !== name) : [...selected, name]) : [name]);
      if (combo) syncInput();
      if (!native.multiple) setOpen(false, {restore: true});
    }

    function clearSelection() {
      if (disabled() || !selected.length) return;
      setSelection([]);
      emit('clear', root.value);
    }

    function search(character, candidates, from) {
      const now = performance.now();
      typeBuffer = now - lastKeystroke > 500 ? character : typeBuffer + character;
      lastKeystroke = now;
      const term = (/^(.)\1+$/iu.test(typeBuffer) ? character : typeBuffer).toLocaleLowerCase();
      const offset = Math.max(0, candidates.indexOf(from) + (term.length === 1 ? 1 : 0));
      return [...candidates.slice(offset), ...candidates.slice(0, offset)]
        .find(item => text(item).toLocaleLowerCase().startsWith(term));
    }

    toggle?.addEventListener('click', event => {
      if (clear?.contains(event.target)) clearSelection();
      else if (combo && !open) {
        filterDraft = false;
        filterOptions();
        setOpen(true);
      } else {
        if (combo) commitInput();
        setOpen(!open, {restore: true});
      }
    });
    if (combo) {
      toggle?.addEventListener('pointerdown', event => event.preventDefault());
      comboInput.addEventListener('focus', event => {
        if (root.dataset.menuTrigger === 'focus' && !contains(event.relatedTarget) && !open) {
          filterDraft = false;
          filterOptions();
          setOpen(true, {move: false});
        }
      });
    }
    if (clear instanceof HTMLButtonElement) clear.addEventListener('click', () => {
      trigger.focus({preventScroll: true});
      clearSelection();
    });
    label?.addEventListener('click', () => {
      if (!disabled()) control.focus({preventScroll: true});
    });
    if (!combo) trigger.addEventListener('keydown', event => {
      if (event.ctrlKey || event.metaKey || event.altKey || disabled()) return;
      const {key: pressed} = event;
      if (pressed === 'ArrowDown' || pressed === 'ArrowUp' || pressed === 'Enter' || pressed === ' ') {
        event.preventDefault();
        setOpen(!open, {restore: true, initial: pressed === 'ArrowUp' ? 'last' : 'first'});
      } else if (clear && (pressed === 'Backspace' || pressed === 'Delete')) {
        event.preventDefault();
        clearSelection();
      } else if (pressed.length === 1 && !native.multiple && !searchInput) {
        const match = search(pressed, enabledItems(), itemNamed(selected[0]));
        if (match) {
          event.preventDefault();
          setSelection([key(match)]);
        }
      }
    });
    list.addEventListener('pointermove', event => {
      const item = event.target.closest(itemSelector);
      if (event.pointerType === 'mouse' && item && item.dataset.disabled !== 'true') setActive(item, false);
    });
    list.addEventListener('pointerleave', () => {
      if (active?.dataset.hovered) setActive(null, false);
    });
    list.addEventListener('pointerdown', event => {
      if (searchInput && event.pointerType === 'mouse' && event.target.closest(itemSelector)) event.preventDefault();
    });
    list.addEventListener('click', event => {
      const item = event.target.closest(itemSelector);
      choose(item);
      if (searchInput && native.multiple && item) searchInput.focus({preventScroll: true});
    });
    (comboInput || (searchInput ? popover : list)).addEventListener('keydown', event => {
      if (event.ctrlKey || event.metaKey || event.altKey || event.isComposing) return;
      const {key: pressed} = event;
      if (combo && !open) {
        if (pressed === 'ArrowDown' || pressed === 'ArrowUp') {
          event.preventDefault();
          filterDraft = false;
          filterOptions();
          setOpen(true, {initial: pressed === 'ArrowUp' ? 'last' : 'first', move: false});
        } else if (pressed === 'Enter') commitInput();
        return;
      }
      if (pressed === 'Escape') {
        event.preventDefault();
        event.stopPropagation();
        if (combo) {
          comboInput.value = native.multiple ? '' : committedText;
          filterDraft = false;
        }
        setOpen(false, {restore: true});
      } else if (pressed === 'Tab') {
        if (searchClear && !searchClear.disabled && !event.shiftKey && event.target === searchInput) return;
        if (combo) commitInput();
        else trigger.focus({preventScroll: true});
        setOpen(false);
      } else if ((pressed === 'Enter' && event.target !== searchClear) || (pressed === ' ' && !searchInput)) {
        event.preventDefault();
        if (active) choose(active);
        else if (combo) {
          commitInput();
          setOpen(false);
        }
      } else {
        const candidates = enabledItems();
        const cursor = candidates.indexOf(active);
        let next;
        switch (pressed) {
          case 'ArrowDown': next = candidates[Math.min(cursor + 1, candidates.length - 1)]; break;
          case 'ArrowUp': next = cursor === -1 ? candidates.at(-1) : candidates[Math.max(0, cursor - 1)]; break;
          case 'Home': if (!searchInput) next = candidates[0]; break;
          case 'End': if (!searchInput) next = candidates.at(-1); break;
          case 'PageDown':
          case 'PageUp': {
            const pageSize = Math.max(1, Math.floor((searchInput ? list : popover).clientHeight / 40));
            next = pressed === 'PageDown' ? candidates[Math.min(cursor + pageSize, candidates.length - 1)]
              : candidates[Math.max(0, cursor - pageSize)];
            break;
          }
          default: if (pressed.length === 1 && !searchInput) next = search(pressed, candidates, active);
        }
        if (next) {
          event.preventDefault();
          setActive(next, true);
        }
      }
    });
    root.addEventListener('focusout', event => {
      if (contains(event.relatedTarget)) return;
      queueMicrotask(() => {
        if (combo && !contains(document.activeElement)) commitInput();
        if (open && !contains(document.activeElement)) setOpen(false);
        if (ariaValidation() && !contains(document.activeElement)) {
          showValidation = true;
          validate();
        }
      });
    });
    (textSubmission ? comboInput : native).addEventListener('invalid', event => {
      event.preventDefault();
      showValidation = true;
      validate();
      const invalidControl = event.currentTarget;
      if (!invalidControl.form || [...invalidControl.form.elements].find(element => element.willValidate && !element.validity.valid) === invalidControl) {
        control.focus();
      }
    });
    native.addEventListener('change', event => {
      event.stopPropagation();
      setSelection([...native.selectedOptions].map(option => option.value).filter(Boolean));
    });

    const earlyValue = root.value;
    const earlyOpen = root.isOpen;
    const earlyDisabled = root.disabled;
    const earlyRequired = root.required;
    const earlyInputValue = root.inputValue;
    Object.defineProperties(root, {
      value: {
        configurable: true, get: () => native.multiple ? [...selected] : selected[0] ?? null,
        set(value) {
          if (value === null || typeof value === 'string') setSelection(value ? [value] : []);
          else if (native.multiple && Array.isArray(value)) setSelection(value);
        },
      },
      selectedOptions: {configurable: true, get: () => native.selectedOptions},
      disabled: {
        configurable: true,
        get: () => native.disabled,
        set: value => {
          flag(root, 'data-disabled', Boolean(value));
          controller.sync();
        },
      },
      required: {
        configurable: true,
        get: () => root.dataset.required === 'true',
        set: value => {
          flag(root, 'data-required', Boolean(value));
          controller.sync();
        },
      },
      isOpen: {configurable: true, get: () => open, set: value => setOpen(Boolean(value), {restore: !value && root.contains(document.activeElement)})},
    });
    if (root.classList.contains('jds-inline-select')) {
      Object.defineProperty(root, 'placement', {
        configurable: true,
        get: () => popover.dataset.preferredPlacement,
        set: value => {
          if (typeof value !== 'string' || !/^(?:(?:top|bottom)(?: (?:start|end))?|(?:left|right)(?: (?:top|bottom|start|end))?)$/.test(value)) return;
          popover.dataset.preferredPlacement = value;
          if (open) position();
        },
      });
    }
    if (combo) Object.defineProperty(root, 'inputValue', {
      configurable: true,
      get: () => comboInput.value,
      set(value) {
        if (typeof value !== 'string' || value === comboInput.value) return;
        comboInput.value = value;
        comboInput.dispatchEvent(new Event('input', {bubbles: true}));
      },
    });
    const controller = {
      root, native, contains, position,
      close() {
        if (combo) commitInput();
        setOpen(false);
      },
      sync() {
        if (root.dataset.disabled === 'true' && open) setOpen(false);
        native.disabled = root.dataset.disabled === 'true';
        control.disabled = disabled();
        if (toggle) {
          toggle.disabled = disabled() || readOnly();
          flag(toggle, 'data-disabled', toggle.disabled);
        }
        if (combo) {
          comboInput.readOnly = root.dataset.readonly === 'true' || comboInput.hasAttribute('readonly');
          if (open && readOnly()) setOpen(false);
        }
        const variant = ['secondary', ...(combo ? [] : ['outline'])].includes(root.dataset.variant) ? root.dataset.variant : 'primary';
        for (const name of ['primary', 'secondary', 'outline']) {
          root.classList.toggle('jds-' + kind + '--' + name, name === variant);
        }
        refreshOptions();
      },
      reset() {
        setOpen(false);
        showValidation = false;
        if (manualFilter()) {
          for (const [name, option] of defaultOptions) {
            if (!itemNamed(name) && option.parentElement !== native) native.append(option);
          }
        }
        setSelection(defaultValues, false);
        if (combo) {
          syncInput();
          if (root.dataset.initialInput !== undefined) comboInput.value = committedText = root.dataset.initialInput;
        }
        renderSelection();
      },
    };
    instances.set(root, controller);
    controller.sync();
    if (earlyDisabled !== undefined) root.disabled = earlyDisabled;
    if (earlyRequired !== undefined) root.required = earlyRequired;
    if (earlyValue !== undefined) root.value = earlyValue;
    if (combo && earlyInputValue !== undefined) root.inputValue = earlyInputValue;
    if (earlyOpen ?? root.dataset.defaultOpen === 'true') setOpen(true, {move: root.dataset.autofocus === 'true'});
    else if (root.dataset.autofocus === 'true' && !disabled()) control.focus();
    new MutationObserver(refreshOptions).observe(list, {childList: true, subtree: true});
  }

  document.addEventListener('pointerdown', event => {
    if (openSelect && !openSelect.contains(event.target)) openSelect.close();
  }, true);
  window.addEventListener('resize', () => openSelect?.position());
  window.visualViewport?.addEventListener('resize', () => openSelect?.position());
  document.addEventListener('scroll', event => {
    if (openSelect && !openSelect.root.contains(event.target)) openSelect.position();
  }, true);
  document.addEventListener('reset', event => {
    if (!(event.target instanceof HTMLFormElement)) return;
    queueMicrotask(() => {
      if (event.defaultPrevented) return;
      for (const root of document.querySelectorAll(rootSelector)) {
        const instance = instances.get(root);
        if (instance?.native.form === event.target) instance.reset();
      }
    });
  });
  document.querySelectorAll(rootSelector).forEach(connect);
  new MutationObserver(records => {
    if (openSelect && !openSelect.root.isConnected) openSelect.close();
    for (const record of records) {
      if (record.type === 'attributes') {
        if (record.target.matches(rootSelector)) instances.get(record.target)?.sync();
        else if (record.target.matches('fieldset')) record.target.querySelectorAll(rootSelector).forEach(root => instances.get(root)?.sync());
      }
      for (const node of record.addedNodes) {
        if (!(node instanceof Element)) continue;
        if (node.matches(rootSelector)) connect(node);
        node.querySelectorAll(rootSelector).forEach(connect);
      }
    }
  }).observe(document.documentElement, {childList: true, subtree: true, attributes: true,
    attributeFilter: ['disabled', 'data-required', 'data-disabled', 'data-disabled-keys', 'data-jds-forced-invalid', 'data-variant', 'data-placeholder']});
})();
