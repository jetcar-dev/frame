(() => {
  const buttons = new WeakMap();
  const buttonSelector = '[data-slot="code-block-copy-button"]';

  function legacyCopy(button, text) {
    const input = document.createElement('textarea');
    input.value = text;
    input.readOnly = true;
    input.tabIndex = -1;
    input.style.cssText = 'position:fixed;inset:0 auto auto 0;width:1px;height:1px;opacity:0';
    const previous = document.activeElement;
    const selection = window.getSelection();
    const ranges = selection ? Array.from({length: selection.rangeCount}, (_, i) => selection.getRangeAt(i).cloneRange()) : [];
    const container = button.closest(':popover-open, dialog[open]') ?? document.body;
    container.append(input);
    try {
      input.focus({preventScroll: true});
      input.select();
      return document.execCommand('copy');
    } finally {
      input.remove();
      previous?.focus({preventScroll: true});
      if (selection && ranges.length) {
        selection.removeAllRanges();
        for (const range of ranges) selection.addRange(range);
      }
    }
  }

  async function write(button, text) {
    const policy = document.permissionsPolicy ?? document.featurePolicy;
    if (policy?.allowsFeature('clipboard-write') !== false && typeof navigator.clipboard?.writeText === 'function') {
      try {
        await navigator.clipboard.writeText(text);
        return true;
      } catch {
        // Sandboxed previews and restricted browsers can still allow a selected-text copy.
      }
    }
    try { return legacyCopy(button, text); } catch { return false; }
  }

  document.addEventListener('click', async event => {
    const button = event.target.closest?.(buttonSelector);
    if (!button || event.defaultPrevented || button.matches(':disabled, [aria-disabled="true"]')) return;
    const root = button.closest('[data-slot="code-block"]');
    const code = button.dataset.copyCode;
    let content = root?.querySelector('[data-slot="code-block-code"] pre > code')?.textContent;
    if (typeof code === 'string') {
      try { content = JSON.parse(code); } catch { return; }
    }
    if (typeof content !== 'string') return;

    const status = button.nextElementSibling?.matches('[data-code-copy-status]') ? button.nextElementSibling : null;
    const state = buttons.get(button) ?? {};
    buttons.set(button, state);
    clearTimeout(state.timer);
    const request = state.request = Symbol();
    if (status) status.textContent = '';
    const copied = await write(button, content);
    if (state.request !== request || !button.isConnected) return;
    button.dataset.copyState = copied ? 'copied' : 'error';
    if (status) status.textContent = copied ? '코드를 복사했습니다.' : '복사하지 못했습니다. 코드를 선택해 복사하세요.';
    button.dispatchEvent(new CustomEvent('jds:code-block-copy', {bubbles: true, detail: {copied}}));
    state.timer = setTimeout(() => {
      delete button.dataset.copyState;
      if (status) status.textContent = '';
    }, 2000);
  });
})();
