(() => {
  const rootSelector = '[data-slot="chat-list-view"]';
  const itemSelector = '[data-slot="chat-list-view-item"]';
  const controlFor = item => item.querySelector(':scope > [role="gridcell"] > :is(a, button)') ?? item;

  function initialize(root) {
    const items = () => Array.from(root.querySelectorAll(itemSelector))
      .filter(item => item.closest(rootSelector) === root);
    const available = () => items().filter(item => item.getAttribute('aria-disabled') !== 'true');
    let active;
    let prefix = '';
    let lastKeyAt = 0;

    function select(value, notify = false) {
      const previous = root.dataset.value ?? '';
      const selected = value === '' ? null : available().find(item => item.dataset.value === value);
      if (selected) root.dataset.value = value;
      else delete root.dataset.value;

      for (const item of items()) {
        const control = controlFor(item);
        if (item === selected) {
          item.dataset.selected = 'true';
          control.setAttribute('aria-current', control.tagName === 'A' ? 'page' : 'true');
        } else {
          delete item.dataset.selected;
          control.removeAttribute('aria-current');
        }
      }

      if (notify && previous !== (root.dataset.value ?? '')) {
        root.dispatchEvent(new Event('change', {bubbles: true}));
      }
    }

    Object.defineProperty(root, 'value', {
      configurable: true,
      get: () => root.dataset.value ?? '',
      set: value => select(String(value ?? '')),
    });

    function setActive(next, focus = false) {
      active = next;
      root.tabIndex = active ? -1 : 0;
      for (const item of available()) controlFor(item).tabIndex = item === next ? 0 : -1;
      if (focus) controlFor(next).focus();
    }

    root.addEventListener('focusin', event => {
      const item = event.target.closest(itemSelector);
      if (!available().includes(item)) return;
      setActive(item);
      if (event.target.matches(':focus-visible')) item.dataset.focusVisible = 'true';
    });

    root.addEventListener('focusout', event => {
      const item = event.target.closest(itemSelector);
      if (item?.closest(rootSelector) === root) delete item.dataset.focusVisible;
    });

    root.addEventListener('click', event => {
      if (event.defaultPrevented) return;
      const item = event.target.closest(itemSelector);
      if (available().includes(item) && controlFor(item).tagName === 'BUTTON') {
        select(item.dataset.value, true);
      }
    });

    root.addEventListener('keydown', event => {
      if (event.defaultPrevented || event.isComposing || event.altKey || event.ctrlKey || event.metaKey) return;
      const item = event.target.closest(itemSelector);
      const enabled = available();
      const index = enabled.indexOf(item);
      if (index < 0 && event.target !== root) return;
      let next;
      switch (event.key) {
        case 'ArrowDown': next = enabled[index + 1]; break;
        case 'ArrowUp': next = index === -1 ? enabled.at(-1) : enabled[index - 1]; break;
        case 'Home': next = enabled[0]; break;
        case 'End': next = enabled.at(-1); break;
        default: {
          if (event.key.length !== 1 || event.key === ' ') return;
          const key = event.key.toLocaleLowerCase();
          prefix = event.timeStamp - lastKeyAt < 500 ? prefix + key : key;
          lastKeyAt = event.timeStamp;
          const query = [...prefix].every(letter => letter === key) ? key : prefix;
          const start = Math.max(index, 0);
          next = [...enabled.slice(start), ...enabled.slice(0, start)].find(row => {
            const name = row.dataset.textValue ?? row.querySelector('[data-slot="chat-list-view-title"]')?.textContent ?? '';
            return name.trim().toLocaleLowerCase().startsWith(query);
          });
          if (!next) return;
        }
      }
      event.preventDefault();
      if (next) setActive(next, true);
    });

    function refresh() {
      const enabled = available();
      select(root.value);
      if (!enabled.includes(active)) {
        setActive(enabled.find(item => item.dataset.selected === 'true') ?? enabled[0]);
      }
    }

    refresh();
    new MutationObserver(refresh).observe(root, {childList: true, subtree: true});
  }

  function connect(node) {
    if (!(node instanceof Element)) return;
    const roots = node.matches(rootSelector) ? [node] : node.querySelectorAll(rootSelector);
    for (const root of roots) {
      if (!Object.hasOwn(root, 'value')) initialize(root);
    }
  }

  function start() {
    connect(document.documentElement);
    new MutationObserver(records => {
      for (const record of records) record.addedNodes.forEach(connect);
    }).observe(document.documentElement, {childList: true, subtree: true});
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, {once: true});
  else start();
})();
