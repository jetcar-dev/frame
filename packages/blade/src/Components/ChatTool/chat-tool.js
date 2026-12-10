(() => {
  const selector = '[data-slot="chat-tool"]';
  const decisionSelector = 'button:is([data-slot="chat-tool-approve"], [data-slot="chat-tool-reject"])';
  const modifiers = new Map([
    ['input-streaming', 'streaming'],
    ['input-available', 'running'],
    ['output-available', 'complete'],
    ['output-error', 'error'],
    ['requires-action', 'requires-action'],
  ]);

  function connect(root) {
    if (Object.hasOwn(root, 'status')) return;
    Object.defineProperties(root, {
      value: {
        configurable: true,
        get: () => root.dataset.decision ?? '',
      },
      status: {
        configurable: true,
        get: () => root.dataset.state,
        set: status => {
          if (!modifiers.has(status) || status === root.dataset.state) return;
          const focus = root.ownerDocument.activeElement;
          if (status !== 'requires-action' && focus?.closest('[data-slot="chat-tool-approval"]')?.closest(selector) === root) {
            root.querySelector(':scope > summary')?.focus({preventScroll: true});
          }
          root.classList.remove(...Array.from(modifiers.values(), value => 'jds-chat-tool--' + value));
          root.classList.add('jds-chat-tool--' + modifiers.get(status));
          root.dataset.state = status;
          if (status === 'requires-action') delete root.dataset.decision;
          if (status === 'input-streaming' || status === 'input-available') root.dataset.active = 'true';
          else delete root.dataset.active;
        },
      },
    });
  }

  document.addEventListener('click', event => {
    const button = event.target.closest?.(decisionSelector);
    const root = button?.closest(selector);
    if (event.defaultPrevented || root?.status !== 'requires-action' || button.disabled) return;
    root.dataset.decision = button.value;
    root.dispatchEvent(new Event('change', {bubbles: true}));
  });

  function visit(node) {
    if (!(node instanceof Element)) return;
    if (node.matches(selector)) connect(node);
    node.querySelectorAll(selector).forEach(connect);
  }

  function start() {
    visit(document.documentElement);
    new MutationObserver(records => {
      for (const record of records) record.addedNodes.forEach(visit);
    }).observe(document.documentElement, {childList: true, subtree: true});
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, {once: true});
  else start();
})();
