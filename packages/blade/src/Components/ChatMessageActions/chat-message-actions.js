(() => {
  const selector = 'button[data-slot="chat-message-action"][data-chat-action="copy"]';
  const copiedTimers = new WeakMap();
  const copyRequests = new WeakMap();

  function setCopied(button, value) {
    clearTimeout(copiedTimers.get(button));
    copiedTimers.delete(button);
    if (value) {
      button.dataset.copied = 'true';
    } else {
      delete button.dataset.copied;
    }
  }

  function setup(button) {
    if (Object.hasOwn(button, 'copied')) return;
    Object.defineProperty(button, 'copied', {
      configurable: true,
      get: () => button.dataset.copied === 'true',
      set: value => {
        copyRequests.delete(button);
        setCopied(button, Boolean(value));
      },
    });
  }

  function scan(node) {
    if (node.matches?.(selector)) setup(node);
    node.querySelectorAll?.(selector).forEach(setup);
  }

  async function writeText(button, text) {
    const policy = document.permissionsPolicy ?? document.featurePolicy;
    if (policy?.allowsFeature('clipboard-write') !== false && navigator.clipboard?.writeText) {
      try {
        await navigator.clipboard.writeText(text);
        return true;
      } catch {
        // A sandbox may only allow copying selected text.
      }
    }

    const input = document.createElement('textarea');
    input.value = text;
    input.readOnly = true;
    input.style.cssText = 'position:fixed;inset:0 auto auto 0;width:1px;height:1px;opacity:0';
    const previous = document.activeElement;
    const selection = window.getSelection();
    const ranges = Array.from({length: selection?.rangeCount ?? 0}, (_, index) => selection.getRangeAt(index).cloneRange());
    const container = button.closest(':popover-open, dialog[open]') ?? document.body;
    container.append(input);
    try {
      input.select();
      return document.execCommand('copy');
    } finally {
      input.remove();
      previous?.focus({preventScroll: true});
      if (selection && ranges.length) {
        selection.removeAllRanges();
        ranges.forEach(range => selection.addRange(range));
      }
    }
  }

  document.addEventListener('click', async event => {
    const button = event.target.closest?.(selector);
    if (!button || event.defaultPrevented || button.matches(':disabled, [aria-disabled="true"]')) return;

    const target = button.dataset.copyTarget && document.getElementById(button.dataset.copyTarget);
    const text = button.dataset.copyText ?? (target ? (target.value ?? target.innerText) : undefined);
    const status = button.querySelector('[data-copy-status]');
    const request = Symbol();
    copyRequests.set(button, request);

    if (text !== undefined) {
      if (status) status.textContent = '';
      try {
        if (!await writeText(button, text)) throw new Error('Clipboard write failed');
      } catch {
        if (status && copyRequests.get(button) === request) status.textContent = '복사하지 못했습니다.';
        return;
      }
      if (copyRequests.get(button) !== request || !button.isConnected) return;
      if (status) status.textContent = '복사했습니다.';
    } else if (button.dataset.copyTarget) {
      if (status) status.textContent = '복사할 내용을 찾을 수 없습니다.';
      return;
    }

    if (button.dataset.copyControlled === 'true') return;
    setCopied(button, true);
    copiedTimers.set(button, setTimeout(() => {
      setCopied(button, false);
      if (status) status.textContent = '';
    }, 2000));
  });

  scan(document);
  new MutationObserver(records => {
    for (const {addedNodes} of records) for (const node of addedNodes) scan(node);
  }).observe(document.documentElement, {childList: true, subtree: true});
})();
