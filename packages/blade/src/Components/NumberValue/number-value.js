(() => {
  const selector = '[data-slot="number-value"][data-jds-number]';
  const installed = new WeakSet();

  function setup(element) {
    if (installed.has(element)) return;
    const output = element.querySelector(':scope > [data-slot="number-value-value"]');
    if (!output) return;
    installed.add(element);
    let formatter;
    let value = Number(element.dataset.jdsNumber);
    try {
      formatter = new Intl.NumberFormat(element.dataset.jdsNumberLocale, JSON.parse(element.dataset.jdsNumberOptions));
    } catch {
      // Preserve the server-rendered output when the browser does not support an option.
    }

    Object.defineProperty(element, 'value', {
      configurable: true,
      get: () => value,
      set(next) {
        if (typeof next !== 'number' || !Number.isFinite(next)) return;
        value = next;
        element.dataset.jdsNumber = Object.is(value, -0) ? '-0' : String(value);
        output.textContent = formatter ? formatter.format(value) : String(value);
      },
    });
    if (formatter) {
      const formatted = formatter.format(value);
      if (output.textContent !== formatted) output.textContent = formatted;
    }
  }

  function scan(root) {
    if (root.nodeType === Node.ELEMENT_NODE && root.matches(selector)) setup(root);
    root.querySelectorAll?.(selector).forEach(setup);
  }

  function start() {
    scan(document);
    new MutationObserver((records) => {
      for (const record of records) {
        for (const node of record.addedNodes) scan(node);
      }
    }).observe(document.documentElement, {childList: true, subtree: true});
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, {once: true});
  else start();
})();
