(() => {
  const selector = '[data-slot="chat-attachment-input"]';
  const rowSelector = '[data-slot="chat-attachment"]';
  const triggerSelector = '[data-chat-attachment-trigger]';
  const removeSelector = '[data-slot="chat-attachment-remove"]';
  const controllers = new WeakMap();
  const slot = (root, name) => root.querySelector('[data-slot="chat-attachment-' + name + '"]');

  function accepts(file, accept) {
    const rules = accept.toLowerCase().split(',').map(rule => rule.trim()).filter(Boolean);
    const type = file.type.toLowerCase();
    return !rules.length || rules.some(rule => rule.startsWith('.') ? file.name.toLowerCase().endsWith(rule)
      : rule.endsWith('/*') ? type.startsWith(rule.slice(0, -1)) : rule === type);
  }

  function format(size) {
    for (const unit of ['B', 'KB', 'MB', 'GB']) {
      if (size < 1024 || unit === 'GB') return Number(size.toFixed(unit === 'B' || unit === 'KB' ? 0 : 1)) + ' ' + unit;
      size /= 1024;
    }
  }

  function init(root) {
    if (controllers.has(root)) return;
    const input = root.querySelector(':scope > [data-chat-attachment-file]');
    if (!input) return;
    const list = root.querySelector('[data-chat-attachment-list]');
    const template = root.querySelector('template[data-chat-attachment-item-template]').content;
    const icons = root.querySelector('template[data-chat-attachment-icon-template]').content;
    const types = JSON.parse(root.dataset.formats);
    const entries = new Map();
    let depth = 0;

    function kind(file) {
      const prefix = file.type.split('/')[0];
      if (['image', 'audio', 'video'].includes(prefix)) return prefix;
      const extension = file.name.includes('.') ? file.name.split('.').pop().toLowerCase() : '';
      return Object.keys(types).find(type => types[type].includes(extension))
        ?? (file.type === 'application/pdf' ? 'pdf' : prefix === 'text' ? 'document' : 'file');
    }

    function addRow(file) {
      const row = list ? template.firstElementChild.cloneNode(true) : null;
      const entry = {row, url: null};
      entries.set(file, entry);
      if (!row) return;
      const fileKind = kind(file);
      const preview = slot(row, 'preview');
      const name = slot(row, 'name');
      const size = slot(row, 'size');
      const remove = slot(row, 'remove');
      function showIcon() {
        if (entry.url) URL.revokeObjectURL(entry.url);
        entry.url = null;
        row.dataset.variant = 'file';
        preview.replaceChildren(icons.querySelector('[data-file-kind="' + fileKind + '"]').cloneNode(true));
      }
      if (fileKind === 'image' || fileKind === 'video') {
        const video = fileKind === 'video';
        const media = document.createElement(video ? 'video' : 'img');
        media.className = 'jds-chat-attachment__preview-' + fileKind;
        media.dataset.slot = 'chat-attachment-preview-' + fileKind;
        if (video) {
          media.muted = true;
          media.playsInline = true;
          media.preload = 'metadata';
          media.setAttribute('aria-hidden', 'true');
        } else media.alt = '';
        media.addEventListener('error', () => { if (entries.has(file)) showIcon(); }, {once: true});
        entry.url = URL.createObjectURL(file);
        media.src = entry.url;
        row.dataset.variant = 'media';
        preview.replaceChildren(media);
      } else showIcon();
      name.title = name.textContent = file.name;
      size.textContent = format(file.size);
      size.hidden = false;
      remove.setAttribute('aria-label', remove.dataset.removeLabel + ': ' + file.name);
      list.append(row);
    }

    function removeRow(file) {
      const entry = entries.get(file);
      if (entry.url) URL.revokeObjectURL(entry.url);
      entry.row?.remove();
      entries.delete(file);
    }

    function update(files, rejected = []) {
      for (const file of entries.keys()) if (!files.includes(file)) removeRow(file);
      for (const file of files) if (!entries.has(file)) addRow(file);
      const transfer = new DataTransfer();
      for (const file of files) transfer.items.add(file);
      input.files = transfer.files;
      root.dispatchEvent(new CustomEvent('change', {bubbles: true, detail: {rejected}}));
      root.dispatchEvent(new CustomEvent('chat-attachment:change', {bubbles: true, detail: {files: [...files], rejected}}));
    }

    function choose(incoming) {
      const allowed = incoming.filter(file => accepts(file, input.accept));
      const rejected = incoming.filter(file => !allowed.includes(file));
      const current = [...entries.keys()];
      const next = input.multiple ? [...current] : allowed.length ? [] : current;
      for (const file of input.multiple ? allowed : allowed.slice(0, 1)) {
        if (!next.some(item => item.name === file.name && item.size === file.size && item.lastModified === file.lastModified)) next.push(file);
      }
      update(next, rejected);
    }

    function endDrag() {
      depth = 0;
      root.querySelectorAll('[data-chat-attachment-dropzone][data-drop-target]').forEach(area => delete area.dataset.dropTarget);
    }
    const controller = {
      dispose() { for (const file of entries.keys()) removeRow(file); input.value = ''; endDrag(); },
    };
    controllers.set(root, controller);
    const currentFiles = () => [...entries.keys()];
    Object.defineProperties(root, {
      value: {configurable: true, get: currentFiles},
      files: {configurable: true, get: currentFiles},
      clear: {configurable: true, value: () => update([])},
      openPicker: {configurable: true, value: () => { if (!input.disabled) input.click(); }},
      onChange: {configurable: true, value(listener) {
        const handler = event => { if (event.target === root) listener(event.detail); };
        root.addEventListener('chat-attachment:change', handler);
        return () => root.removeEventListener('chat-attachment:change', handler);
      }},
    });
    if (input.disabled) root.querySelectorAll(triggerSelector).forEach(button => { button.disabled = true; });
    input.addEventListener('change', event => {
      event.stopPropagation();
      choose([...input.files]);
    });
    root.addEventListener('click', event => {
      if (event.defaultPrevented || event.target.closest(selector) !== root) return;
      const trigger = event.target.closest(triggerSelector);
      if (trigger && !trigger.disabled) root.openPicker();
      const button = event.target.closest(removeSelector);
      const row = button?.closest(rowSelector);
      if (!row) return;
      const file = [...entries].find(([, entry]) => entry.row === row)?.[0];
      if (!file || input.disabled) return;
      const focused = document.activeElement === button;
      const next = row.nextElementSibling ?? row.previousElementSibling;
      update([...entries.keys()].filter(item => item !== file));
      if (focused) (next?.querySelector(removeSelector) ?? root.querySelector(triggerSelector))?.focus({preventScroll: true});
    });
    for (const type of ['dragenter', 'dragover', 'dragleave', 'drop', 'dragend']) {
      root.addEventListener(type, event => {
        if (type === 'dragend') return endDrag();
        const area = event.target.closest('[data-chat-attachment-dropzone]');
        if (!area || area.closest(selector) !== root) return;
        if (!event.dataTransfer?.types.includes('Files') && !event.dataTransfer?.files.length) return;
        event.preventDefault();
        if (input.disabled) {
          event.dataTransfer.dropEffect = 'none';
          return;
        }
        if (type === 'dragenter') { depth += 1; area.dataset.dropTarget = 'true'; }
        if (type === 'dragleave' && --depth <= 0) endDrag();
        if (type === 'dragover') { area.dataset.dropTarget = 'true'; event.dataTransfer.dropEffect = 'copy'; }
        if (type === 'drop') { endDrag(); choose([...event.dataTransfer.files]); }
      });
    }
  }

  function visit(node, callback) {
    if (!(node instanceof Element)) return;
    if (node.matches(selector)) callback(node);
    node.querySelectorAll(selector).forEach(callback);
  }
  visit(document.documentElement, init);
  new MutationObserver(records => {
    for (const record of records) {
      record.removedNodes.forEach(node => visit(node, root => {
        if (!root.isConnected) controllers.get(root)?.dispose();
      }));
      record.addedNodes.forEach(node => visit(node, init));
    }
  }).observe(document.documentElement, {childList: true, subtree: true});

  document.addEventListener('reset', event => queueMicrotask(() => {
    if (!event.defaultPrevented && event.target instanceof HTMLFormElement) {
      event.target.querySelectorAll(selector).forEach(root => root.clear?.());
    }
  }));

  document.addEventListener('click', event => {
    const button = event.target.closest(removeSelector);
    const row = button?.closest(rowSelector);
    if (!row || row.closest(selector) || event.defaultPrevented) return;
    if (!row.dispatchEvent(new CustomEvent('chat-attachment:remove', {bubbles: true, cancelable: true}))) return;
    const next = row.nextElementSibling ?? row.previousElementSibling;
    if (document.activeElement === button) next?.querySelector(removeSelector)?.focus({preventScroll: true});
    row.remove();
  });
})();
