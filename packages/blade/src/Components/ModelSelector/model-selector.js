(() => {
  const selector = '[data-slot="model-selector"]';
  const optionSelector = '[data-slot="model-selector-item"]';
  const connections = new WeakMap();
  const normalize = text => text.normalize('NFKC').toLocaleLowerCase().trim();
  const within = (value, min, max) => Math.max(min, Math.min(value, max));

  function connect(root) {
    if (connections.has(root)) return;
    const trigger = root.querySelector('[data-slot="model-selector-trigger"]');
    const overlay = root.querySelector(':scope > [data-slot="popover-root"]');
    const popup = root.querySelector('[data-model-selector-popover]');
    const list = root.querySelector('[data-slot="model-selector-list"]');
    if (!trigger || !overlay || !popup || !list) return;
    const abort = new AbortController();
    const eventOptions = {signal: abort.signal};
    const rows = Array.from(list.querySelectorAll(optionSelector));
    const groups = Array.from(list.querySelectorAll('[data-slot="model-selector-group"]'));
    const modelData = new Map(JSON.parse(root.dataset.models).map(model => [model.id, model]));
    const iconTemplates = new Map(Array.from(root.querySelectorAll('template[data-model-icon]'), node => [node.dataset.modelIcon, node]));
    const detailTemplates = new Map(Array.from(list.querySelectorAll('template[data-model-detail]'), node => [node.dataset.modelDetail, node]));
    const contextFormat = new Intl.NumberFormat(navigator.language, {maximumSignificantDigits: 3, notation: 'compact'});
    for (const template of detailTemplates.values()) {
      for (const node of template.content.querySelectorAll('[data-model-context]')) node.textContent = contextFormat.format(Number(node.dataset.modelContext));
    }
    const modelField = root.querySelector('[data-model-field]');
    const effortField = root.querySelector('[data-effort-field]');
    const effortSection = root.querySelector('[data-slot="model-selector-effort"]');
    const range = effortSection?.querySelector('[data-model-effort-input]');
    const hint = effortSection?.querySelector('[data-model-effort-hint]');
    const ticks = effortSection?.querySelector('[data-model-effort-ticks]');
    const effortLabel = effortSection?.querySelector('[data-model-effort-value]');
    const description = hint?.querySelector('[data-model-effort-description]');
    const search = popup.querySelector('[data-model-search-input]');
    const clear = popup.querySelector('[data-model-search-clear]');
    const searchStatus = popup.querySelector('[data-model-search-status]');
    const empty = list.querySelector('[data-slot="model-selector-empty"]');
    const detail = popup.querySelector('[data-slot="model-selector-detail"]');
    const detailBody = detail?.querySelector('[data-model-detail-body]');
    const initial = {value: root.dataset.value, effort: root.dataset.effort};
    const position = {preferred: popup.dataset.preferredPlacement, flip: popup.dataset.shouldFlip};
    const memory = new Map();
    let value = initial.value;
    let effort = initial.effort;
    let active;
    let detailRow;
    let detailTimer;
    let prefix = '';
    let lastType = 0;

    function emit(name) {
      root.dispatchEvent(new Event(name, {bubbles: true}));
    }

    function reflectModel() {
      const model = modelData.get(value);
      const icon = trigger.querySelector('[data-model-trigger-icon]');
      const name = trigger.querySelector('[data-model-trigger-name]');
      const label = trigger.dataset.modelLabel;
      root.dataset.value = value;
      modelField.value = value;
      if (name) name.textContent = model?.shortName ?? label;
      if (icon) {
        const template = iconTemplates.get(value);
        icon.replaceChildren(...(template ? [template.content.cloneNode(true)] : []));
        icon.hidden = !template;
      }
      trigger.setAttribute('aria-label', model ? label + ', ' + model.name : label);
      for (const row of rows) {
        const selected = row.dataset.modelId === value;
        row.setAttribute('aria-selected', String(selected));
        if (selected) row.dataset.selected = 'true';
        else delete row.dataset.selected;
      }
    }

    function levels() {
      return modelData.get(value)?.efforts ?? [];
    }

    function reflectEffort() {
      const options = levels();
      const index = Math.max(0, options.findIndex(level => level.id === effort));
      const level = options[index];
      const visible = options.length > 1;
      root.dataset.effort = effort;
      effortField.value = effort;
      effortField.disabled = root.dataset.disabled === 'true' || !level;
      if (!range) return;

      effortSection.hidden = !visible;
      effortSection.dataset.effort = effort;
      if (level?.tone) effortSection.dataset.tone = level.tone;
      else delete effortSection.dataset.tone;
      range.disabled = !visible || root.dataset.disabled === 'true';
      range.max = String(Math.max(options.length - 1, 1));
      range.value = String(index);
      const note = level?.description ?? '';
      const label = level?.label ?? '';
      const spoken = note && normalize(note).includes(normalize(label)) ? note : [label, note].filter(Boolean).join(', ');
      range.setAttribute('aria-valuetext', spoken);
      effortSection.style.setProperty('--model-selector-effort-progress', String(index / Math.max(1, options.length - 1)));
      if (effortLabel.textContent !== label) effortLabel.textContent = label;
      if (description.textContent !== note) description.textContent = note;
      hint.toggleAttribute('data-empty', !note);
      hint.setAttribute('aria-hidden', String(!note));
      if (ticks.childElementCount !== options.length) {
        ticks.replaceChildren(...options.map(() => document.createElement('i')));
      }
      Array.from(ticks.children).forEach((tick, step) => tick.toggleAttribute('data-filled', step <= index));
    }

    function chooseModel(next, notify, notifyFallback = true) {
      const model = modelData.get(next);
      if (!model || model.isDisabled || value === next) return;
      if (value) memory.set(value, effort);
      const previousEffort = effort;
      value = model.id;
      const valid = id => model.efforts.some(level => level.id === id);
      const remembered = memory.get(value);
      effort = valid(remembered) ? remembered : valid(effort) ? effort : model.defaultEffort ?? '';
      reflectModel();
      reflectEffort();
      if (notify) emit('change');
      if (notifyFallback && previousEffort !== effort) emit('effortchange');
    }

    function chooseEffort(next, notify) {
      if (effort === next || !levels().some(level => level.id === next)) return;
      effort = next;
      memory.set(value, effort);
      reflectEffort();
      if (notify) emit('effortchange');
    }

    function available() {
      return rows.filter(row => !row.hidden && !row.disabled);
    }

    function setActive(row, focus, show = focus) {
      active = row;
      rows.forEach(item => {
        item.tabIndex = item === row && (!search || document.activeElement !== search) ? 0 : -1;
        if (search) item.toggleAttribute('data-focus-visible', document.activeElement === search && item === row && show);
      });
      if (search) {
        if (row) search.setAttribute('aria-activedescendant', row.id);
        else search.removeAttribute('aria-activedescendant');
      }
      if (focus) row?.focus({preventScroll: true});
      if (show && row) {
        row.scrollIntoView({block: 'nearest', inline: 'nearest', behavior: 'instant'});
        showDetail(row);
      }
    }

    function filter(announce = true) {
      const query = normalize(search?.value ?? '');
      for (const row of rows) {
        const terms = normalize(row.dataset.modelName + ' ' + row.dataset.modelProvider);
        row.hidden = query !== '' && !terms.includes(query);
      }
      for (const group of groups) group.hidden = !group.querySelector(optionSelector + ':not([hidden])');
      const visible = rows.some(row => !row.hidden);
      empty.hidden = visible;
      if (clear) clear.hidden = !query;
      if (announce && searchStatus) searchStatus.textContent = visible ? '' : empty.textContent.trim();
      const enabled = available();
      setActive(enabled.find(row => row.dataset.modelId === value) ?? enabled[0], false);
      hideDetail();
      scrollShadows();
    }

    function scrollShadows() {
      list.toggleAttribute('data-scroll-start', list.scrollTop > 1);
      list.toggleAttribute('data-scroll-end', list.scrollTop + list.clientHeight < list.scrollHeight - 1);
    }

    function hideDetail() {
      clearTimeout(detailTimer);
      detailRow = null;
      if (!detail) return;
      delete detail.dataset.visible;
      delete detail.dataset.glide;
    }

    function placeDetail() {
      if (!detailRow || !popup.matches(':popover-open')) return;
      const anchor = popup.getBoundingClientRect();
      const bounds = detailRow.getBoundingClientRect();
      const listBounds = list.getBoundingClientRect();
      if (bounds.bottom < listBounds.top || bounds.top > listBounds.bottom) {
        hideDetail();
        return;
      }
      const style = getComputedStyle(detail);
      const gap = parseFloat(style.getPropertyValue('--model-selector-detail-gap')) || 8;
      const margin = parseFloat(style.getPropertyValue('--model-selector-detail-margin')) || 8;
      const nudge = parseFloat(style.getPropertyValue('--model-selector-detail-nudge')) || 5;
      const viewport = window.visualViewport;
      const left = viewport?.offsetLeft ?? 0;
      const top = viewport?.offsetTop ?? 0;
      const right = left + (viewport?.width ?? innerWidth);
      const bottom = top + (viewport?.height ?? innerHeight);
      const width = detail.offsetWidth + gap + margin;
      const rightFits = anchor.right + width <= right;
      const leftFits = anchor.left - width >= left;
      const rtl = style.direction === 'rtl';
      const side = (rtl ? leftFits : rightFits) ? 'end' : (rtl ? rightFits : leftFits) ? 'start' : 'none';
      detail.dataset.side = side;
      detail.toggleAttribute('data-visible', side !== 'none');
      detail.style.setProperty('--model-selector-detail-y', within(bounds.top - anchor.top - nudge,
        top + margin - anchor.top, bottom - margin - detail.offsetHeight - anchor.top) + 'px');
    }

    function showDetail(row) {
      clearTimeout(detailTimer);
      const template = detailTemplates.get(row.dataset.modelId);
      if (!detailBody || !template) {
        hideDetail();
        return;
      }
      if (detailRow !== row) {
        detail.toggleAttribute('data-glide', detail.hasAttribute('data-visible'));
        const content = document.createElement('div');
        content.className = 'jds-model-selector__detail-content';
        content.append(template.content.cloneNode(true));
        detailBody.replaceChildren(content);
      }
      detailRow = row;
      placeDetail();
    }

    function openOnKeyboard(event) {
      if (event.key !== 'ArrowDown' || trigger.disabled || overlay.isOpen) return;
      event.preventDefault();
      overlay.isOpen = true;
    }

    Object.defineProperties(root, {
      value: {configurable: true, get: () => value, set: next => chooseModel(String(next), false)},
      effort: {configurable: true, get: () => effort, set: next => chooseEffort(String(next), false)},
      modelLabel: {configurable: true, get: () => modelData.get(value)?.name ?? ''},
      effortLabel: {configurable: true, get: () => levels().find(level => level.id === effort)?.label ?? ''},
      open: {configurable: true, get: () => Boolean(overlay.isOpen), set: next => {
        if (!trigger.disabled) overlay.isOpen = Boolean(next);
      }},
    });

    if (search) {
      list.dataset.searchable = 'true';
      search.setAttribute('aria-controls', list.id);
      search.addEventListener('input', event => {
        event.stopPropagation();
        list.scrollTop = 0;
        filter();
      }, eventOptions);
      clear?.addEventListener('click', () => {
        search.value = '';
        search.focus();
        filter();
      }, eventOptions);
    }

    overlay.addEventListener('jds:popover-visibility', event => {
      if (event.target !== overlay) return;
      if (event.detail.open) {
        const alignment = position.preferred.split(' ').slice(1).join(' ');
        popup.dataset.preferredPlacement = [popup.dataset.placement, alignment].filter(Boolean).join(' ');
        popup.dataset.shouldFlip = 'false';
        if (search) search.setAttribute('aria-expanded', 'true');
        const initialRow = available().find(row => row.dataset.modelId === value) ?? available()[0];
        const searchFocused = search?.hasAttribute('autofocus');
        if (searchFocused) search.focus({preventScroll: true});
        setActive(initialRow, !searchFocused, false);
        scrollShadows();
      } else if (search) search.setAttribute('aria-expanded', 'false');
    }, eventOptions);

    // Preserve the rendered rows and popup geometry throughout the exit animation.
    // Clearing search on the visibility request would expand the closing list.
    overlay.addEventListener('jds:popover-settled', event => {
      if (event.target !== overlay || event.detail.open) return;
      if (search) {
        search.value = '';
        search.setAttribute('aria-expanded', 'false');
        filter(false);
        search.removeAttribute('aria-activedescendant');
        searchStatus.textContent = '';
      }
      hideDetail();
      popup.dataset.preferredPlacement = position.preferred;
      popup.dataset.shouldFlip = position.flip;
      list.scrollTop = 0;
    }, eventOptions);

    trigger.addEventListener('keydown', openOnKeyboard, eventOptions);

    popup.addEventListener('keydown', event => {
      if (event.defaultPrevented || event.isComposing || event.altKey || event.ctrlKey || event.metaKey) return;
      const row = event.target.closest(optionSelector);
      const searching = event.target === search;
      if (!row && !searching) return;
      const enabled = available();
      const index = enabled.indexOf(active);
      let next;
      switch (event.key) {
        case 'ArrowDown': next = enabled[Math.min(enabled.length - 1, index + 1)]; break;
        case 'ArrowUp': next = enabled[Math.max(0, index - 1)]; break;
        case 'Home': if (searching) return; next = enabled[0]; break;
        case 'End': if (searching) return; next = enabled.at(-1); break;
        case 'Enter':
          if (searching) {
            event.preventDefault();
            active?.click();
          }
          return;
        default: {
          if (searching || event.key.length !== 1 || event.key === ' ') return;
          const key = normalize(event.key);
          prefix = event.timeStamp - lastType < 500 ? prefix + key : key;
          lastType = event.timeStamp;
          const query = [...prefix].every(letter => letter === key) ? key : prefix;
          next = [...enabled.slice(index + 1), ...enabled.slice(0, index + 1)]
            .find(item => normalize(item.dataset.modelName).startsWith(query));
          if (!next) return;
        }
      }
      event.preventDefault();
      if (next) setActive(next, !searching, true);
    }, eventOptions);

    list.addEventListener('click', event => {
      const row = event.target.closest(optionSelector);
      if (!row || row.disabled || event.defaultPrevented) return;
      chooseModel(row.dataset.modelId, true);
      overlay.isOpen = false;
    }, eventOptions);

    list.addEventListener('focusin', event => {
      const row = event.target.closest(optionSelector);
      if (row) {
        setActive(row, false);
        if (row.matches(':focus-visible')) showDetail(row);
      }
    }, eventOptions);
    popup.addEventListener('focusin', event => {
      if (event.target.closest(optionSelector)) return;
      if (event.target === search) setActive(active, false);
      if (event.target === range) hideDetail();
    }, eventOptions);

    list.addEventListener('pointerover', event => {
      const row = event.target.closest(optionSelector);
      if (event.pointerType === 'touch' || !row || row.contains(event.relatedTarget)) return;
      row.dataset.hovered = 'true';
      showDetail(row);
    }, eventOptions);

    list.addEventListener('pointerout', event => {
      const row = event.target.closest(optionSelector);
      if (!row || row.contains(event.relatedTarget)) return;
      delete row.dataset.hovered;
      clearTimeout(detailTimer);
      detailTimer = setTimeout(hideDetail, 100);
    }, eventOptions);

    detail?.addEventListener('pointerenter', () => clearTimeout(detailTimer), eventOptions);
    detail?.addEventListener('pointerleave', () => {
      detailTimer = setTimeout(hideDetail, 100);
    }, eventOptions);
    list.addEventListener('scroll', () => {
      scrollShadows();
      placeDetail();
    }, {...eventOptions, passive: true});
    window.addEventListener('resize', placeDetail, eventOptions);

    if (range) {
      range.addEventListener('input', event => {
        event.stopPropagation();
        chooseEffort(levels()[Number(range.value)]?.id, true);
      }, eventOptions);
      range.addEventListener('change', event => event.stopPropagation(), eventOptions);
      range.addEventListener('pointerdown', event => {
        if (event.button !== 0) return;
        range.setPointerCapture(event.pointerId);
        effortSection.dataset.dragging = 'true';
      }, eventOptions);
      range.addEventListener('lostpointercapture', () => delete effortSection.dataset.dragging, eventOptions);
    }

    document.addEventListener('reset', event => {
      if (event.target !== modelField.form) return;
      queueMicrotask(() => {
        if (event.defaultPrevented) return;
        memory.clear();
        value = initial.value;
        effort = initial.effort;
        reflectModel();
        reflectEffort();
        overlay.isOpen = false;
      });
    }, eventOptions);

    const resize = new ResizeObserver(() => {
      scrollShadows();
      placeDetail();
    });
    resize.observe(list);
    if (detail) resize.observe(detail);
    connections.set(root, () => {
      abort.abort();
      hideDetail();
      resize.disconnect();
      connections.delete(root);
    });

    reflectEffort();
    filter(false);
  }

  function visit(node, callback) {
    if (!(node instanceof Element)) return;
    if (node.matches(selector)) callback(node);
    node.querySelectorAll(selector).forEach(callback);
  }

  function start() {
    visit(document.documentElement, connect);
    new MutationObserver(records => {
      for (const {addedNodes, removedNodes} of records) {
        addedNodes.forEach(node => visit(node, connect));
        removedNodes.forEach(node => visit(node, root => {
          if (!root.isConnected) connections.get(root)?.();
        }));
      }
    }).observe(document.documentElement, {childList: true, subtree: true});
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, {once: true});
  else start();
})();
