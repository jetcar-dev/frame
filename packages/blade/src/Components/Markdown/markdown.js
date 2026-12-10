(() => {
  const instances = new WeakMap();
  const engine = globalThis.JdsMarkdownEngine;
  if (!engine) return;
  engine.marked.use({renderer: {html: () => ''}});
  function connect(root) {
    if (instances.has(root)) return;
    let value = root.dataset.markdownSource || '';
    let streaming = root.dataset.streaming === 'true';
    const template = root.querySelector('template[data-markdown-copy-button]');
    let blocks = [];
    let previousLinks = '';
    const sanitize = text => engine.DOMPurify.sanitize(text, {USE_PROFILES: {html: true}, FORBID_TAGS: ['style', 'script', 'iframe', 'form', 'button'], ALLOW_DATA_ATTR: false});
    function blockHtml(token, links) {
      const content = document.createElement('template');
      const isolated = [token]; isolated.links = links;
      content.innerHTML = sanitize(engine.marked.parser(isolated, {...engine.marked.defaults, gfm: true}));
      content.content.querySelectorAll('code').forEach(code => {
        if (code.parentElement?.localName !== 'pre') { code.className = 'jds-markdown__inline-code'; return; }
        const language = code.className.match(/language-([\w+-]+)/)?.[1] || 'plaintext';
        const source = code.textContent.replace(/\n$/, '');
        code.textContent = source;
        if (source.length <= 65536 && engine.hljs.getLanguage(language)) code.innerHTML = engine.hljs.highlight(source, {language, ignoreIllegals: true}).value;
        const pre = code.parentElement;
        const box = document.createElement('div'); box.className = 'jds-code-block'; box.dataset.slot = 'code-block';
        const header = document.createElement('div'); header.className = 'jds-code-block__header'; header.dataset.slot = 'code-block-header';
        const label = document.createElement('span'); label.className = 'jds-markdown__code-language'; label.textContent = language;
        header.append(label); if (template) header.append(template.content.cloneNode(true));
        const region = document.createElement('div'); region.className = 'jds-code-block__code'; region.dataset.slot = 'code-block-code'; region.dataset.language = language; region.dataset.codeTheme = 'auto'; region.tabIndex = 0; region.setAttribute('role', 'region'); region.setAttribute('aria-label', 'Code');
        pre.replaceWith(box); region.append(pre); box.append(header, region);
      });
      return content.content;
    }
    function render(next) {
      value = String(next ?? '');
      root.querySelector('[data-markdown-caret]')?.remove();
      const source = streaming && root.dataset.repairIncomplete === 'true' ? engine.remend(value) : value;
      const lexed = engine.marked.lexer(source, {gfm: true});
      const links = JSON.stringify(lexed.links);
      const tokens = lexed.filter(token => token.type !== 'space');
      const nextBlocks = [];
      tokens.forEach((token, index) => {
        const old = blocks[index];
        if (old?.raw === token.raw && links === previousLinks) { nextBlocks.push(old); return; }
        const node = document.createElement('div'); node.className = 'jds-markdown__block'; node.dataset.markdownBlock = '';
        node.append(blockHtml(token, lexed.links));
        const text = node.textContent;
        if (root.dataset.animated === 'true' && streaming) animateWords(node, old?.text || '');
        if (old) old.node.replaceWith(node); else root.insertBefore(node, template);
        nextBlocks.push({raw: token.raw, node, text});
      });
      blocks.slice(tokens.length).forEach(block => block.node.remove());
      blocks = nextBlocks;
      previousLinks = links;
      syncCaret();
    }
    function animateWords(node, previous) {
      const walker = document.createTreeWalker(node, NodeFilter.SHOW_TEXT);
      const texts = [];
      while (walker.nextNode()) texts.push(walker.currentNode);
      let offset = 0;
      for (const text of texts) {
        const start = offset;
        offset += text.length;
        if (text.parentElement.closest('pre,code,button,svg')) continue;
        const fragment = document.createDocumentFragment();
        let position = start;
        for (const word of text.data.split(/(\s+)/)) {
          position += word.length;
          if (!word.trim() || position <= previous.length) fragment.append(document.createTextNode(word));
          else { const span = document.createElement('span'); span.className = 'jds-markdown__word'; span.textContent = word; fragment.append(span); }
        }
        text.replaceWith(fragment);
      }
    }
    function syncCaret() {
      root.querySelector('[data-markdown-caret]')?.remove();
      if (!streaming || !root.dataset.caret || root.dataset.caret === 'none') return;
      const block = root.querySelector(':scope > [data-markdown-block]:last-of-type');
      if (!block) return;
      let target = block.lastElementChild;
      if (target?.matches('ul,ol')) target = target.lastElementChild;
      if (target?.matches('blockquote')) target = target.lastElementChild || target;
      if (target?.matches('[data-slot="code-block"]')) return;
      if (!target) return;
      const caret = document.createElement('span'); caret.className = 'jds-markdown__caret'; caret.dataset.markdownCaret = ''; caret.setAttribute('aria-hidden', 'true'); target.append(caret);
    }
    instances.set(root, true);
    Object.defineProperty(root, 'value', {configurable: true, get: () => value, set: render});
    Object.defineProperty(root, 'isStreaming', {configurable: true, get: () => streaming, set: next => { streaming = Boolean(next); if (streaming) root.dataset.streaming = 'true'; else delete root.dataset.streaming; if (root.dataset.repairIncomplete === 'true') render(value); else syncCaret(); }});
    // Keep the server-rendered, highlighted output until an actual text update.
    root.querySelectorAll(':scope > [data-markdown-block]').forEach(node => blocks.push({raw: null, node, text: node.textContent}));
    if (streaming && root.dataset.repairIncomplete === 'true') render(value);
    else syncCaret();
  }
  function scan(node) { if (!(node instanceof Element || node instanceof Document)) return; if (node instanceof Element && node.matches('[data-slot="markdown"]')) connect(node); node.querySelectorAll('[data-slot="markdown"]').forEach(connect); }
  const start = () => { scan(document); new MutationObserver(records => records.forEach(record => record.addedNodes.forEach(scan))).observe(document.documentElement, {childList: true, subtree: true}); };
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, {once: true}); else start();
})();

