(() => {
  const rootSelector = '[data-slot="rating"]';
  const inputSelector = '[data-slot="rating-input"]';
  const controls = group => [...group.querySelectorAll(inputSelector)];
  const decode = value => value == null || value === '' ? null : Number(value);
  const read = group => decode(group.dataset.value);

  function set(group, value) {
    const inputs = controls(group);
    if (value !== null && !inputs.some(input => Number(input.value) === value)) return;
    for (const input of inputs) {
      const number = Number(input.value);
      input.checked = value === number;
      const item = input.closest('[data-slot="rating-item"]');
      if (input.checked) item.dataset.selected = 'true';
      else delete item.dataset.selected;
      if (value !== null && value >= number) item.dataset.active = 'true';
      else delete item.dataset.active;
    }
    if (value !== null) group.dataset.value = String(value);
    else delete group.dataset.value;
  }

  function init(group) {
    if (Object.hasOwn(group, 'value') || group.dataset.readonly === 'true') return;
    Object.defineProperty(group, 'value', {
      configurable: true,
      get: () => read(group),
      set: value => set(group, decode(value)),
    });
    group.onValueChange = callback => {
      const handler = event => {
        if (event.target === group) callback(event.detail.value);
      };
      group.addEventListener('ratingchange', handler);
      return () => group.removeEventListener('ratingchange', handler);
    };
  }

  document.addEventListener('change', event => {
    const input = event.target;
    if (!input.matches?.(inputSelector) || !input.checked) return;
    const group = input.closest(rootSelector);
    init(group);
    const value = Number(input.value);
    if (group.dataset.controlled === 'true') set(group, read(group));
    else set(group, value);
    group.dispatchEvent(new CustomEvent('ratingchange', {bubbles: true, detail: {value}}));
  }, true);

  document.addEventListener('keydown', event => {
    const input = event.target;
    if (event.key !== ' ' || !input.matches?.(inputSelector) || input.matches(':disabled')) return;
    input.closest('[data-slot="rating-item"]').dataset.pressed = 'true';
  });

  function clearPressed(event) {
    const input = event.target;
    if (input.matches?.(inputSelector)) delete input.closest('[data-slot="rating-item"]').dataset.pressed;
  }

  document.addEventListener('keyup', clearPressed);
  document.addEventListener('focusout', clearPressed);

  document.addEventListener('reset', event => {
    const groups = new Set([...event.target.elements].filter(input => input.matches(inputSelector)).map(input => input.closest(rootSelector)));
    queueMicrotask(() => {
      if (event.defaultPrevented) return;
      for (const group of groups) {
        const value = group.dataset.controlled === 'true'
          ? read(group)
          : decode(controls(group).find(input => input.checked)?.value);
        set(group, value);
      }
    });
  });

  function inspect(node = document) {
    if (node.matches?.(rootSelector)) init(node);
    node.querySelectorAll?.(rootSelector).forEach(init);
  }

  inspect();
  new MutationObserver(records => {
    for (const record of records) for (const node of record.addedNodes) inspect(node);
  }).observe(document.documentElement, {childList: true, subtree: true});
})();
