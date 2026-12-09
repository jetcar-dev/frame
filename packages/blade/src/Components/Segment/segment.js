(() => {
  const selector = '[data-slot="segment"]';
  const itemSelector = '[data-slot="segment-item"]';
  const disabled = ':disabled, [aria-disabled="true"], [hidden]';
  const groups = new WeakMap();
  const motion = matchMedia('(prefers-reduced-motion: reduce)');
  const items = group => [...group.querySelectorAll(':scope > ' + itemSelector)];
  const enabled = group => items(group).filter(item => !item.matches(disabled));

  const resize = new ResizeObserver(entries => {
    const changed = new Set(entries.map(({target}) => target.closest(selector)));
    for (const group of changed) if (group?.isConnected) groups.get(group)?.position();
  });

  function initialize(group) {
    if (groups.has(group)) return;
    const indicator = group.querySelector(':scope > [data-slot="segment-indicator"]');
    if (!indicator) return;
    let selected;
    let tabStop;

    function setTabStop(target) {
      const choices = group.dataset.disabled === 'true' ? [] : enabled(group);
      tabStop = [target, selected, choices[0]].find(item => choices.includes(item));
      for (const item of items(group)) item.tabIndex = item === tabStop ? 0 : -1;
    }

    function geometry(box, groupBox) {
      return {
        left: box.left - groupBox.left - group.clientLeft + group.scrollLeft,
        top: box.top - groupBox.top - group.clientTop + group.scrollTop,
        width: box.width,
        height: box.height,
      };
    }

    function applyGeometry(box) {
      for (const [key, value] of Object.entries(box)) {
        const px = value + 'px';
        if (indicator.style[key] !== px) indicator.style[key] = px;
      }
    }

    function position() {
      if (selected?.isConnected && selected.getClientRects().length) {
        applyGeometry(geometry(selected.getBoundingClientRect(), group.getBoundingClientRect()));
        indicator.toggleAttribute('data-disabled', selected.matches(disabled));
        if (indicator.hidden) indicator.hidden = false;
      } else if (!indicator.hidden) indicator.hidden = true;
    }

    function select(key, animate = true) {
      const prior = selected;
      const next = key === null || key === undefined ? null : items(group).find(item => item.dataset.key === String(key));
      const before = animate && prior && next !== prior && !indicator.hidden
        && !motion.matches && !group.closest('[data-reduce-motion="true"]')
        ? indicator.getBoundingClientRect() : null;
      const previousGroup = before ? group.getBoundingClientRect() : null;
      if (prior && prior !== next) resize.unobserve(prior);
      selected = next;
      for (const item of items(group)) {
        const active = item === selected;
        item.setAttribute('aria-checked', String(active));
        if (active) item.dataset.selected = 'true';
        else delete item.dataset.selected;
      }
      if (selected) group.dataset.selectedKey = selected.dataset.key;
      else delete group.dataset.selectedKey;
      setTabStop(group.contains(document.activeElement) ? document.activeElement : selected);
      const groupBox = before ? group.getBoundingClientRect() : null;
      if (before && (groupBox.left !== previousGroup.left || groupBox.top !== previousGroup.top)) {
        indicator.style.transition = 'none';
        applyGeometry(geometry(before, groupBox));
        void indicator.offsetWidth;
        indicator.style.removeProperty('transition');
      }
      position();
      if (selected && selected !== prior) resize.observe(selected);
    }

    const initial = group.selectedKey ?? group.dataset.selectedKey;
    const getValue = () => selected?.dataset.key ?? null;
    Object.defineProperties(group, {
      selectedKey: {
        configurable: true,
        get: getValue,
        set: value => select(value),
      },
      value: {
        configurable: true,
        get: getValue,
        set: value => {
          if (value === null) select(null);
          else if (items(group).some(item => item.dataset.key === String(value))) select(value);
        },
      },
      onChange: {
        configurable: true,
        value(listener) {
          const handleChange = event => {
            if (event.target === group) listener(event.detail.selectedKey);
          };
          group.addEventListener('selectionchange', handleChange);
          return () => group.removeEventListener('selectionchange', handleChange);
        },
      },
    });
    groups.set(group, {position, refresh: () => select(group.selectedKey, false)});
    select(initial, false);
    group.setAttribute('data-indicator-ready', '');
    resize.observe(group);

    group.addEventListener('focusin', event => {
      if (event.target.matches(itemSelector) && event.target.parentElement === group) setTabStop(event.target);
    });
    group.addEventListener('focusout', event => {
      if (!group.contains(event.relatedTarget)) setTabStop(selected);
    });
    group.addEventListener('click', event => {
      const item = event.target.closest?.(itemSelector);
      if (item?.parentElement !== group || event.defaultPrevented || group.dataset.disabled === 'true'
        || item.matches(disabled) || item === selected) return;
      const selectedKey = item.dataset.key;
      if (group.dataset.controlled !== 'true') select(selectedKey);
      group.dispatchEvent(new CustomEvent('selectionchange', {bubbles: true, detail: {selectedKey}}));
    });
    group.addEventListener('keydown', event => {
      if (!event.target.matches(itemSelector) || event.target.parentElement !== group || event.defaultPrevented
        || event.altKey || event.ctrlKey || event.metaKey || group.dataset.disabled === 'true') return;
      const choices = enabled(group);
      const step = getComputedStyle(group).direction === 'rtl' ? -1 : 1;
      const index = choices.indexOf(event.target);
      const target = {
        ArrowRight: () => choices[index + step],
        ArrowLeft: () => choices[index - step],
        Home: () => choices[0],
        End: () => choices.at(-1),
      }[event.key];
      if (!target) return;
      event.preventDefault();
      target()?.focus();
    });
  }

  function visit(node, callback) {
    if (!(node instanceof Element)) return;
    if (node.matches(selector)) callback(node);
    node.querySelectorAll(selector).forEach(callback);
  }

  visit(document.documentElement, initialize);
  new MutationObserver(records => {
    const changed = new Set();
    for (const {type, target, addedNodes, removedNodes} of records) {
      if (type === 'attributes' && !target.matches(selector + ', ' + itemSelector)) continue;
      addedNodes.forEach(node => visit(node, group => {
        initialize(group);
        resize.observe(group);
        const selected = items(group).find(item => item.dataset.selected === 'true');
        if (selected) resize.observe(selected);
      }));
      removedNodes.forEach(node => visit(node, group => {
        if (group.isConnected) return;
        resize.unobserve(group);
        for (const item of items(group)) resize.unobserve(item);
      }));
      const group = target.matches?.(selector) ? target : target.parentElement;
      if (group?.matches(selector)) changed.add(group);
    }
    for (const group of changed) groups.get(group)?.refresh();
  }).observe(document.documentElement, {
    subtree: true,
    childList: true,
    attributeFilter: ['disabled', 'aria-disabled', 'hidden', 'data-key'],
  });
})();
