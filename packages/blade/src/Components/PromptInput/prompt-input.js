(() => {
  const selector = 'form[data-slot="prompt-input"]';
  const editorSelector = '[data-slot="prompt-input-textarea"], [data-slot="prompt-input-token-input"]';
  const sendSelector = '[data-slot="prompt-input-send"]';
  const allowed = new Set(['ready', 'submitted', 'streaming', 'error']);
  const controllers = new WeakMap();
  const textSizes = new WeakMap();

  function owned(form, query) {
    return [...form.querySelectorAll(query)].filter(element => element.closest(selector) === form);
  }

  function textValue(editor) {
    if (!editor) return '';
    if (editor instanceof HTMLTextAreaElement) return editor.value;
    return editor.innerText.replaceAll('\u200b', '');
  }

  function hasFiles(form) {
    return owned(form, 'input[type="file"]').some(input => input.files?.length)
      || owned(form, '[data-slot="prompt-input-attachments"] [data-slot="chat-attachment"]').some(row => !row.hidden);
  }

  function setFlag(element, attribute, enabled) {
    if (enabled) element.setAttribute(attribute, 'true');
    else element.removeAttribute(attribute);
  }

  function sizeEditor(form, editor, attachments) {
    if (!editor) return;
    const shell = editor.closest('[data-slot="prompt-input-shell"]');
    if (!shell || !shell.clientWidth || !editor.checkVisibility()) return;
    const isTextarea = editor instanceof HTMLTextAreaElement;
    const auto = isTextarea && editor.dataset.disableAutosize !== 'true';
    const style = getComputedStyle(editor);
    const lineHeight = Number.parseFloat(style.lineHeight) || 20;
    const layout = form.dataset.layout;
    const text = textValue(editor);

    if (layout === 'compact') {
      const start = shell.querySelector('[data-slot="prompt-input-toolbar-start"]');
      const end = shell.querySelector('[data-slot="prompt-input-toolbar-end"]');
      let record = textSizes.get(editor);
      if (!record) {
        record = {canvas: document.createElement('canvas').getContext('2d')};
        textSizes.set(editor, record);
      }
      const canvas = record.canvas;
      canvas.font = [style.fontStyle, style.fontWeight, style.fontSize, style.fontFamily].join(' ');
      const width = shell.clientWidth - (start?.offsetWidth ?? 0) - (end?.offsetWidth ?? 0)
        - (form.hasAttribute('data-expanded') ? 32 : 16);
      const wraps = text.includes('\n') || canvas.measureText(text).width > Math.max(0, width)
        || (!isTextarea && editor.scrollHeight - parseFloat(style.paddingTop) - parseFloat(style.paddingBottom) > lineHeight * 1.5);
      setFlag(form, 'data-expanded', attachments || wraps);
    }

    const padding = parseFloat(style.paddingTop) + parseFloat(style.paddingBottom);
    let height = editor.scrollHeight;
    if (auto) {
      const {height: previousHeight, transition} = editor.style;
      editor.style.transition = 'none';
      editor.style.height = '0px';
      height = editor.scrollHeight;
      editor.style.height = previousHeight;
      editor.getBoundingClientRect();
      editor.style.transition = transition;
      editor.style.height = `${height}px`;
    }

    if (layout === 'inline') {
      setFlag(form, 'data-expanded', attachments || height - padding > lineHeight * 1.5);
    }
  }

  function setup(form) {
    if (controllers.has(form)) return;
    const baseDisabled = new WeakMap();
    const state = {editor: null, frame: 0, hasContent: false};
    controllers.set(form, state);
    const running = () => form.status === 'submitted' || form.status === 'streaming';
    const canSubmit = () => !form.isDisabled && state.hasContent
      && (!running() || form.dataset.allowSubmitWhileRunning === 'true');
    const canStop = () => !form.isDisabled && running() && !canSubmit() && form.dataset.stoppable !== 'false';

    function getEditor() {
      const editor = owned(form, editorSelector)[0];
      if (editor === state.editor) return editor;
      state.editor = editor;
      if (editor) {
        const shell = editor.closest('[data-slot="prompt-input-shell"]');
        if (shell) resize.observe(shell);
        if (!(editor instanceof HTMLTextAreaElement)) state.initialTokens = [...editor.childNodes].map(node => node.cloneNode(true));
      }
      return editor;
    }

    function scheduleResize() {
      if (state.frame) return;
      state.frame = requestAnimationFrame(() => {
        state.frame = 0;
        sizeEditor(form, getEditor(), hasFiles(form));
      });
    }

    function sync() {
      const editor = getEditor();
      const text = textValue(editor);
      state.hasContent = text.trim() !== '';
      setFlag(form, 'data-pending', running());
      const disabled = form.isDisabled;
      const locked = running() && form.dataset.lockInput !== 'false';
      if (editor) {
        const inputDisabled = disabled || editor.dataset.partDisabled === 'true';
        const readOnly = locked || editor.dataset.partReadonly === 'true';
        if (editor instanceof HTMLTextAreaElement) {
          editor.disabled = inputDisabled;
          editor.readOnly = readOnly;
        } else {
          editor.contentEditable = inputDisabled || readOnly ? 'false' : 'plaintext-only';
          editor.setAttribute('aria-disabled', String(inputDisabled));
          editor.setAttribute('aria-readonly', String(readOnly));
          editor.tabIndex = inputDisabled ? -1 : Number(editor.dataset.partTabindex ?? 0);
          editor.toggleAttribute('data-empty', text === '');
          owned(form, '[data-prompt-input-token-value]').forEach(input => {
            input.value = text;
            input.disabled = inputDisabled;
          });
        }
      }
      for (const part of owned(form, `button, input[type="file"]`)) {
        if (part.matches(sendSelector)) {
          const stopping = canStop();
          const submit = canSubmit();
          const explicit = part.dataset.partDisabled;
          part.disabled = disabled || explicit === 'true' || (!stopping && !submit && (explicit !== 'false' || running()));
          part.type = stopping ? 'button' : 'submit';
          part.dataset.status = form.status;
          part.dataset.sendState = running() && submit ? 'ready' : form.status;
          part.setAttribute('aria-label', stopping ? part.dataset.stopLabel : part.dataset.sendLabel);
        } else {
          if (part.matches('[data-slot="prompt-input-action"], [data-slot^="prompt-input-queue-item-"]')) {
            const inactiveHandle = part.dataset.slot === 'prompt-input-queue-item-handle'
              && part.closest('[data-slot="prompt-input-queue-list"]')?.dataset.reorderable !== 'true';
            part.disabled = disabled || part.dataset.partDisabled === 'true' || inactiveHandle;
          } else if (disabled) {
            if (!baseDisabled.has(part)) baseDisabled.set(part, part.disabled);
            part.disabled = true;
          } else if (baseDisabled.has(part)) {
            part.disabled = baseDisabled.get(part);
            baseDisabled.delete(part);
          }
        }
        setFlag(part, 'data-disabled', part.disabled);
      }
      scheduleResize();
    }

    const resize = new ResizeObserver(entries => {
      const width = entries.at(-1)?.contentRect.width;
      if (width === state.width) return;
      state.width = width;
      scheduleResize();
    });

    Object.defineProperties(form, {
      value: {
        configurable: true,
        get: () => textValue(getEditor()),
        set: value => {
          const editor = getEditor();
          if (!editor) return;
          if (editor instanceof HTMLTextAreaElement) editor.value = String(value ?? '');
          else editor.textContent = String(value ?? '');
          sync();
        },
      },
      status: {
        configurable: true,
        get: () => allowed.has(form.dataset.status) ? form.dataset.status : 'ready',
        set: status => {
          if (!allowed.has(status)) return;
          form.dataset.status = status;
          sync();
        },
      },
      isDisabled: {
        configurable: true,
        get: () => form.dataset.disabled === 'true',
        set: disabled => {
          setFlag(form, 'data-disabled', Boolean(disabled));
          sync();
        },
      },
    });

    form.addEventListener('input', sync);
    form.addEventListener('change', sync);
    form.addEventListener('chat-attachment:change', sync);

    form.addEventListener('submit', event => {
      sync();
      if (!canSubmit()) {
        event.preventDefault();
        event.stopImmediatePropagation();
      }
    }, true);

    form.addEventListener('keydown', event => {
      const editor = getEditor();
      if (event.target !== editor || event.defaultPrevented || event.isComposing || event.keyCode === 229
        || event.key !== 'Enter' || event.shiftKey || event.ctrlKey || event.metaKey || event.altKey) return;
      event.preventDefault();
      if (event.repeat || !canSubmit()) return;
      const submitter = owned(form, sendSelector).find(button => button.type === 'submit' && !button.disabled);
      if (submitter) form.requestSubmit(submitter);
      else form.requestSubmit();
    });

    form.addEventListener('click', event => {
      if (event.defaultPrevented) return;
      const button = event.target.closest(sendSelector);
      if (button && !button.disabled && canStop()) {
        form.dispatchEvent(new Event('stop', {bubbles: true}));
        form.dispatchEvent(new Event('prompt-input:stop', {bubbles: true}));
        return;
      }
      const shell = event.target.closest('[data-slot="prompt-input-shell"]');
      if (!shell || form.isDisabled || event.target.closest('button, a, input, select, textarea, [contenteditable], [role="button"], [data-slot="prompt-input-toolbar"]')) return;
      getEditor()?.focus();
    });

    form.addEventListener('reset', event => queueMicrotask(() => {
      if (event.defaultPrevented) return;
      const editor = getEditor();
      if (editor && !(editor instanceof HTMLTextAreaElement)) {
        editor.replaceChildren(...state.initialTokens.map(node => node.cloneNode(true)));
      }
      sync();
    }));

    new MutationObserver(records => {
      // Text edits redraw on the input event. Child element changes can add attachments or controls.
      if (records.some(record => !record.target.closest?.('[data-slot="prompt-input-token-input"]'))) sync();
    }).observe(form, {childList: true, subtree: true});

    sync();
  }

  function scan(node) {
    if (node.matches?.(selector)) setup(node);
    node.querySelectorAll?.(selector).forEach(setup);
  }

  scan(document);
  new MutationObserver(records => {
    for (const {addedNodes} of records) for (const node of addedNodes) scan(node);
  }).observe(document.documentElement, {childList: true, subtree: true});
})();
