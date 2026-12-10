(() => {
  const formSelector = '[data-slot="prompt-input"]';
  const editorSelector = '[data-slot="prompt-input-token-input"]';
  const menuSelector = '[data-slot="prompt-input-token-suggestions"]';
  const tokenSelector = '[data-slot="prompt-input-token"]';
  const optionSelector = '[data-slot="prompt-input-token-option"]';
  const controllers = new WeakMap();

  function parse(value, otherwise = null) {
    try { return JSON.parse(value); } catch { return otherwise; }
  }

  function makeToken(text, value) {
    const token = document.createElement('span');
    token.className = 'jds-prompt-input__token';
    token.dataset.slot = 'prompt-input-token';
    token.contentEditable = 'false';
    token.textContent = text;
    if (value !== undefined && value !== null) token.dataset.tokenValue = JSON.stringify(value);
    return token;
  }

  function readSegments(editor) {
    const parts = [];
    function add(text) {
      text = text.replaceAll('\u200b', '');
      if (!text) return;
      const last = parts.at(-1);
      if (last?.type === 'text') last.text += text;
      else parts.push({type: 'text', text});
    }
    function visit(node) {
      if (node instanceof Text) add(node.data);
      else if (node.matches?.(tokenSelector)) {
        parts.push({type: 'token', text: node.textContent, value: parse(node.dataset.tokenValue)});
      } else if (node.nodeName === 'BR') add('\n');
      else if (node instanceof Element) {
        if (node !== editor && node.matches('div,p') && node.previousSibling) add('\n');
        node.childNodes.forEach(visit);
      }
    }
    visit(editor);
    return parts;
  }

  function selectedRange(editor) {
    const selection = editor.ownerDocument.getSelection();
    const range = selection?.rangeCount ? selection.getRangeAt(0) : null;
    return range && editor.contains(range.startContainer) && editor.contains(range.endContainer) ? range : null;
  }

  function findMatch(editor, triggers) {
    const range = selectedRange(editor);
    if (!range?.collapsed || !editor.isContentEditable) return null;
    const before = range.cloneRange();
    before.setStart(editor, 0);
    const prefix = before.cloneContents();
    for (const token of prefix.querySelectorAll(tokenSelector)) {
      token.textContent = '\ufffc'.repeat(token.textContent.length);
    }
    for (const br of prefix.querySelectorAll('br')) br.replaceWith(document.createTextNode('\ufeff'));
    const text = prefix.textContent;
    const allowsSpaces = editor.dataset.allowsSpaces === 'true';
    for (let index = text.length - 1; index >= 0; index--) {
      const trigger = triggers.find(entry => entry && text.startsWith(entry, index));
      if (!trigger || (index && !/[\s([{\ufffc\ufeff]/u.test(text[index - 1]))) continue;
      const query = text.slice(index + trigger.length);
      if (/[\ufffc\ufeff\n\r]/u.test(query) || (!allowsSpaces && /\s/u.test(query))) return null;
      const replacement = range.cloneRange();
      let skip = trigger.length + query.length;
      const walker = document.createTreeWalker(editor, NodeFilter.SHOW_TEXT);
      const pieces = [];
      while (walker.nextNode()) {
        const node = walker.currentNode;
        if (range.comparePoint(node, 0) > 0) break;
        pieces.push([node, node === range.startContainer ? range.startOffset : node.length]);
        if (node === range.startContainer) break;
      }
      for (const [node, end] of pieces.reverse()) {
        if (skip <= end) {
          replacement.setStart(node, end - skip);
          return {range, replacement, trigger, query, key: index + ':' + trigger};
        }
        skip -= end;
      }
      return null;
    }
    return null;
  }

  function position(editor, menu, match) {
    const vp = window.visualViewport ?? {offsetLeft: 0, offsetTop: 0, width: innerWidth, height: innerHeight};
    const editorBounds = editor.getBoundingClientRect();
    const caret = match.range.getBoundingClientRect();
    const line = Number.parseFloat(getComputedStyle(editor).lineHeight) || 20;
    const x = caret.height ? caret.x : editorBounds.x + 12;
    const y = caret.height ? caret.y : editorBounds.y + 12;
    const left = vp.offsetLeft + 12;
    const right = vp.offsetLeft + vp.width - 12;
    const top = vp.offsetTop + 12;
    const bottom = vp.offsetTop + vp.height - 12;
    const offset = Number(menu.dataset.offset) || 0;
    let above = menu.dataset.placement?.startsWith('top') ?? false;
    const availableAbove = y - top - offset;
    const availableBelow = bottom - y - line - offset;
    const enough = Math.min(menu.scrollHeight, 240);
    if (above && availableAbove < enough && availableBelow > availableAbove) above = false;
    if (!above && availableBelow < enough && availableAbove > availableBelow) above = true;
    menu.style.maxHeight = Math.max(1, Math.min(320, above ? availableAbove : availableBelow)) + 'px';
    const rtl = getComputedStyle(editor).direction === 'rtl';
    const alignEnd = menu.dataset.placement?.endsWith('end');
    const start = (alignEnd ? !rtl : rtl) ? x - menu.offsetWidth : x;
    menu.style.left = Math.max(left, Math.min(start, right - menu.offsetWidth)) + 'px';
    menu.style.top = (above ? y - menu.offsetHeight - offset : y + line + offset) + 'px';
    menu.dataset.placementResolved = above ? 'top' : 'bottom';
  }

  function setup(editor) {
    if (controllers.has(editor)) return;
    const form = editor.closest(formSelector);
    if (!form) return;
    const menu = form.querySelector(menuSelector);
    const supported = menu && typeof menu.showPopover === 'function';
    const triggers = parse(editor.dataset.triggerCharacters, ['@', '/']);
    let match, dismissed, activeOption, options = [];
    let composing = false;

    function close() {
      if (!supported) return;
      if (menu.matches(':popover-open')) menu.hidePopover();
      editor.setAttribute('aria-expanded', 'false');
      editor.removeAttribute('aria-activedescendant');
      if (activeOption) activeOption.setAttribute('aria-selected', 'false');
      activeOption = null;
    }

    function highlight(option, scroll = false) {
      if (!option) return;
      if (activeOption && activeOption !== option) activeOption.setAttribute('aria-selected', 'false');
      activeOption = option;
      option.setAttribute('aria-selected', 'true');
      editor.setAttribute('aria-activedescendant', option.id);
      if (scroll) option.scrollIntoView({block: 'nearest'});
    }

    function refresh() {
      if (!supported || composing) return;
      if (document.activeElement !== editor) {
        match = null;
        dismissed = null;
        close();
        return;
      }
      const selection = selectedRange(editor);
      for (const token of editor.querySelectorAll(tokenSelector)) {
        token.toggleAttribute('data-selected', !!selection && !selection.collapsed && selection.intersectsNode(token));
      }
      match = findMatch(editor, Array.isArray(triggers) ? triggers : ['@', '/']);
      if (match?.key !== dismissed) dismissed = null;
      if (!match || dismissed) {
        close();
        return;
      }
      const query = match.query.toLocaleLowerCase();
      options = [...menu.querySelectorAll(optionSelector)].filter(option => {
        const text = option.dataset.tokenText ?? '';
        const trigger = option.dataset.trigger ?? triggers.find(prefix => text.startsWith(prefix));
        const searchable = [text, option.dataset.keywords, option.textContent].filter(Boolean).join(' ').toLocaleLowerCase();
        const visible = trigger === match.trigger && searchable.includes(query) && option.getAttribute('aria-disabled') !== 'true';
        option.hidden = !visible;
        return visible;
      });
      if (!options.length) {
        close();
        return;
      }
      if (!menu.matches(':popover-open')) menu.showPopover();
      editor.setAttribute('aria-expanded', 'true');
      highlight(options.includes(activeOption) ? activeOption : options[0]);
      position(editor, menu, match);
    }

    function insertToken(text, {value, appendSpace = true} = {}) {
      if (!editor.isContentEditable || !String(text ?? '')) return false;
      const current = findMatch(editor, Array.isArray(triggers) ? triggers : ['@', '/']);
      let range = current?.replacement ?? selectedRange(editor);
      if (!range) {
        range = document.createRange();
        range.selectNodeContents(editor);
        range.collapse(false);
      }
      range.deleteContents();
      const token = makeToken(String(text), value);
      const tail = document.createTextNode(appendSpace ? ' ' : '\u200b');
      const fragment = document.createDocumentFragment();
      fragment.append(token, tail);
      range.insertNode(fragment);
      editor.focus({preventScroll: true});
      const next = document.createRange();
      next.setStart(tail, tail.length);
      next.collapse(true);
      const selection = document.getSelection();
      selection.removeAllRanges();
      selection.addRange(next);
      close();
      editor.dispatchEvent(new InputEvent('input', {bubbles: true, inputType: 'insertReplacementText', data: String(text)}));
      return true;
    }

    function choose(option) {
      if (!options.includes(option)) return;
      insertToken(option.dataset.tokenText, {value: parse(option.dataset.tokenValue)});
    }

    Object.defineProperties(form, {
      tokens: {
        configurable: true,
        get: () => readSegments(editor),
        set: segments => {
          if (!Array.isArray(segments)) return;
          editor.replaceChildren(...segments.map(segment => segment.type === 'token'
            ? makeToken(String(segment.text ?? ''), segment.value)
            : document.createTextNode(String(segment.text ?? ''))));
          editor.dispatchEvent(new InputEvent('input', {bubbles: true, inputType: 'insertReplacementText'}));
        },
      },
      insertToken: {configurable: true, value: insertToken},
      closeTokenSuggestions: {configurable: true, value: close},
    });

    if (supported) {
      editor.setAttribute('role', 'combobox');
      editor.setAttribute('aria-autocomplete', 'list');
      editor.setAttribute('aria-haspopup', 'listbox');
      editor.setAttribute('aria-controls', menu.id);
      editor.setAttribute('aria-expanded', 'false');
      menu.addEventListener('pointerdown', event => {
        if (event.target.closest(optionSelector)) event.preventDefault();
      });
      menu.addEventListener('click', event => {
        const option = event.target.closest(optionSelector);
        if (option) choose(option);
      });
      menu.addEventListener('pointerover', event => {
        const option = event.target.closest(optionSelector);
        if (options.includes(option)) highlight(option);
      });
    }

    editor.addEventListener('compositionstart', () => { composing = true; close(); });
    editor.addEventListener('compositionend', () => { composing = false; refresh(); });
    editor.addEventListener('focus', refresh);
    editor.addEventListener('blur', close);
    editor.addEventListener('input', refresh);
    editor.addEventListener('keydown', event => {
      if (event.defaultPrevented || event.isComposing || composing || event.keyCode === 229) return;
      if (event.key === 'Enter' && event.shiftKey && editor.dataset.allowsNewlines === 'false') {
        event.preventDefault();
        return;
      }
      if (!supported || !menu.matches(':popover-open')) return;
      if (event.key === 'Escape') {
        dismissed = match?.key;
        event.preventDefault();
        close();
      } else if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
        event.preventDefault();
        const delta = event.key === 'ArrowDown' ? 1 : -1;
        highlight(options[(options.indexOf(activeOption) + delta + options.length) % options.length], true);
      } else if (event.key === 'Enter' && !event.shiftKey && activeOption) {
        event.preventDefault();
        choose(activeOption);
      }
    });

    controllers.set(editor, {refresh, reposition: () => {
      if (match && supported && menu.matches(':popover-open')) position(editor, menu, match);
    }});
  }

  function scan(node) {
    if (node.matches?.(editorSelector)) setup(node);
    node.querySelectorAll?.(editorSelector).forEach(setup);
  }

  document.addEventListener('selectionchange', () => controllers.get(document.activeElement)?.refresh());
  window.addEventListener('scroll', () => controllers.get(document.activeElement)?.reposition(), true);
  window.addEventListener('resize', () => controllers.get(document.activeElement)?.reposition());
  scan(document);
  new MutationObserver(records => {
    for (const {addedNodes} of records) for (const node of addedNodes) scan(node);
  }).observe(document.documentElement, {childList: true, subtree: true});
})();
