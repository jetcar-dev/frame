(() => {
  const initialized = new WeakSet();
  function connect(root) {
    if (initialized.has(root)) return;
    initialized.add(root);
    let value = '';
    Object.defineProperty(root, 'value', {configurable: true, get: () => value, set: next => { value = String(next ?? ''); }});
    root.addEventListener('click', event => {
      const item = event.target.closest('[data-slot="prompt-suggestion-item"]');
      if (!item || item.closest('[data-slot="prompt-suggestion"]') !== root || item.disabled || item.getAttribute('aria-disabled') === 'true') return;
      value = item.dataset.value ?? item.querySelector('[data-slot="prompt-suggestion-item-title"]')?.textContent.trim() ?? item.querySelector('.jds-prompt-suggestion__item-label')?.textContent.trim() ?? item.textContent.trim();
      root.dispatchEvent(new Event('change', {bubbles: true}));
    });
  }
  function scan(node) {
    if (!(node instanceof Element || node instanceof Document)) return;
    if (node instanceof Element && node.matches('[data-slot="prompt-suggestion"]')) connect(node);
    node.querySelectorAll('[data-slot="prompt-suggestion"]').forEach(connect);
  }
  const start = () => { scan(document); new MutationObserver(records => records.forEach(record => record.addedNodes.forEach(scan))).observe(document.documentElement, {childList: true, subtree: true}); };
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, {once: true}); else start();
})();
