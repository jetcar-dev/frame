(() => {
  const groupSelector = '[data-slot="tag-group"]';
  const listSelector = '[data-slot="tag-group-list"]';
  const tagSelector = '[data-slot="tag"]';
  const removeSelector = 'button[data-slot="tag-remove-button"]';
  const disabledSelector = '[data-disabled="true"], [aria-disabled="true"], [hidden]';
  const groups = new WeakMap();
  let keyboard = false;
  let nextId = 0;

  document.addEventListener('keydown', event => {
    if (event.metaKey || event.ctrlKey || event.altKey || ['Shift', 'Control', 'Alt', 'Meta'].includes(event.key)) return;
    keyboard = true;
    const tag = document.activeElement;
    if (tag?.matches(tagSelector)) tag.dataset.focusVisible = 'true';
  }, true);
  document.addEventListener('pointerdown', event => {
    keyboard = false;
    const group = event.target.closest?.(groupSelector);
    if (group) {
      for (const tag of group.querySelectorAll('[data-slot="tag"][data-focus-visible]')) delete tag.dataset.focusVisible;
    }
  }, true);

  function connect(group) {
    if (groups.has(group)) return groups.get(group);
    const list = group.querySelector(listSelector);
    if (!list || list.closest(groupSelector) !== group) return;
    const mode = group.dataset.selectionMode;
    const removable = group.dataset.allowsRemoving === 'true';
    let selected = [];
    let active;
    let errorDescriptionId;

    const tags = () => [...list.querySelectorAll(tagSelector)].filter(tag => tag.closest(listSelector) === list);
    const enabled = () => tags().filter(tag => !tag.matches(disabledSelector) && !tag.closest('[inert], [hidden]'));
    const labelOf = tag => {
      if (tag.dataset.textValue) return tag.dataset.textValue;
      const content = tag.querySelector('[role="gridcell"]')?.cloneNode(true);
      content?.querySelectorAll('button, [aria-hidden="true"], svg').forEach(node => node.remove());
      return content?.textContent.trim() || tag.dataset.key;
    };

    function refresh() {
      const all = tags();
      const options = enabled();
      if (!options.includes(active)) active = options.find(tag => selected.includes(tag.dataset.key)) ?? options[0];
      list.tabIndex = active ? -1 : 0;
      list.setAttribute('role', all.length ? 'grid' : 'group');

      for (const tag of all) {
        const isSelected = selected.includes(tag.dataset.key);
        const label = tag.getAttribute('aria-label') || labelOf(tag);
        const remove = tag.querySelector(removeSelector);
        if (!tag.hasAttribute('aria-label')) tag.setAttribute('aria-label', label);
        tag.tabIndex = tag === active ? 0 : -1;
        if (mode !== 'none') tag.setAttribute('aria-selected', String(isSelected));
        if (isSelected) tag.dataset.selected = 'true';
        else delete tag.dataset.selected;
        if (remove) {
          if (!remove.hasAttribute('aria-labelledby') && ['Close', null].includes(remove.getAttribute('aria-label'))) {
            remove.setAttribute('aria-label', 'Remove ' + label);
          }
          if (tag.matches(disabledSelector)) remove.disabled = true;
          remove.tabIndex = tag === active && !remove.disabled ? 0 : -1;
        }
      }
    }

    function setSelected(keys) {
      const present = new Set(tags().map(tag => tag.dataset.key));
      selected = [...new Set(Array.from(keys ?? [], String))].filter(key => present.has(key));
      if (mode === 'none') selected = [];
      if (mode === 'single') selected.splice(1);
      refresh();
    }

    function change(keys) {
      if (!keys.length && group.dataset.disallowEmptySelection === 'true') return;
      if (keys.length === selected.length && keys.every(key => selected.includes(key))) return;
      if (group.dataset.controlled !== 'true') setSelected(keys);
      group.dispatchEvent(new CustomEvent('selectionchange', {bubbles: true, detail: {selectedKeys: keys}}));
    }

    function toggle(tag) {
      if (mode === 'none') return;
      const key = tag.dataset.key;
      if (selected.includes(key)) change(selected.filter(value => value !== key));
      else change(mode === 'single' ? [key] : [...selected, key]);
    }

    function removeTags(tag, includeSelection) {
      if (!removable) return;
      const options = enabled();
      const keys = includeSelection && selected.includes(tag.dataset.key) ? selected : [tag.dataset.key];
      const removed = options.filter(item => keys.includes(item.dataset.key));
      if (!removed.length) return;
      const removedKeys = removed.map(item => item.dataset.key);
      if (!group.dispatchEvent(new CustomEvent('remove', {bubbles: true, cancelable: true, detail: {keys: removedKeys}}))) return;
      const index = options.indexOf(tag);
      const focus = options.slice(index + 1).find(item => !removed.includes(item) && item.isConnected)
        ?? options.slice(0, index).reverse().find(item => !removed.includes(item) && item.isConnected);
      removed.forEach(item => item.remove());
      const remaining = selected.filter(key => !removedKeys.includes(key));
      const selectionChanged = remaining.length !== selected.length;
      setSelected(remaining);
      if (selectionChanged) group.dispatchEvent(new CustomEvent('selectionchange', {bubbles: true, detail: {selectedKeys: remaining}}));
      (focus ?? active ?? list).focus({preventScroll: true});
    }

    function navigateVertically(options, tag, direction) {
      const current = tag.getBoundingClientRect();
      const center = rect => rect.left + rect.width / 2;
      const rows = options.map(item => ({item, rect: item.getBoundingClientRect()}))
        .filter(({rect}) => direction * (rect.top - current.top) > 1)
        .sort((a, b) => direction * (a.rect.top - b.rect.top)
          || Math.abs(center(a.rect) - center(current)) - Math.abs(center(b.rect) - center(current)));
      return rows[0]?.item;
    }

    const initial = group.selectedKeys ?? JSON.parse(group.dataset.selectedKeys || '[]');
    Object.defineProperty(group, 'selectedKeys', {
      configurable: true,
      get: () => [...selected],
      set: setSelected,
    });
    const find = target => {
      const tag = target.closest(tagSelector);
      return tag?.closest(listSelector) === list ? tag : null;
    };
    list.addEventListener('focusin', event => {
      list.setAttribute('aria-live', 'polite');
      const tag = find(event.target);
      if (!tag) return;
      active = tag;
      tag.dataset.focused = 'true';
      if (keyboard && event.target === tag) tag.dataset.focusVisible = 'true';
      refresh();
    });
    list.addEventListener('focusout', event => {
      const tag = find(event.target);
      if (tag && !tag.contains(event.relatedTarget)) {
        delete tag.dataset.focused;
        delete tag.dataset.pressed;
      }
      if (tag && event.target === tag) delete tag.dataset.focusVisible;
      if (!list.contains(event.relatedTarget)) list.setAttribute('aria-live', 'off');
    });
    list.addEventListener('click', event => {
      const tag = find(event.target);
      if (!tag || tag.matches(disabledSelector) || event.defaultPrevented) return;
      if (event.target.closest(removeSelector)) {
        removeTags(tag, false);
        return;
      }
      tag.focus({preventScroll: true});
      if (!event.detail || event.pointerType !== 'mouse') toggle(tag);
    });
    list.addEventListener('pointerover', event => {
      const tag = find(event.target);
      if (event.pointerType !== 'touch' && tag && !tag.matches(disabledSelector)) tag.dataset.hovered = 'true';
    });
    list.addEventListener('pointerout', event => {
      const tag = find(event.target);
      if (tag && !tag.contains(event.relatedTarget)) {
        delete tag.dataset.hovered;
        delete tag.dataset.pressed;
      }
    });
    list.addEventListener('pointerdown', event => {
      const tag = find(event.target);
      if (event.button !== 0 || !event.isPrimary || !tag || tag.matches(disabledSelector) || event.target.closest(removeSelector)) return;
      tag.dataset.pressed = 'true';
      if (event.pointerType === 'mouse' && !event.defaultPrevented) {
        tag.focus({preventScroll: true});
        toggle(tag);
      }
    });
    for (const type of ['pointerup', 'pointercancel']) {
      list.addEventListener(type, event => {
        const tag = find(event.target);
        if (tag) delete tag.dataset.pressed;
      });
    }
    list.addEventListener('keyup', event => {
      if (event.key === ' ' || event.key === 'Enter') {
        const tag = find(event.target);
        if (tag) delete tag.dataset.pressed;
      }
    });
    list.addEventListener('keydown', event => {
      if (event.defaultPrevented || event.altKey || event.target.matches('input, textarea, select, [contenteditable]')) return;
      const options = enabled();
      const tag = find(event.target);
      if (!options.length || tag?.matches(disabledSelector)) return;
      const index = options.indexOf(tag);
      const rtl = getComputedStyle(list).direction === 'rtl';
      const {key} = event;
      let next;
      if ((event.ctrlKey || event.metaKey) && key.toLowerCase() === 'a' && mode === 'multiple') {
        change(options.map(item => item.dataset.key));
      } else if (event.ctrlKey || event.metaKey) return;
      else if (key === 'Home' || key === 'End') next = key === 'Home' ? options[0] : options.at(-1);
      else if (key === 'ArrowLeft' || key === 'ArrowRight') {
        const step = (key === 'ArrowRight') !== rtl ? 1 : -1;
        next = options[index < 0 && step < 0 ? options.length - 1 : (index + step + options.length) % options.length];
      } else if (key === 'ArrowUp' || key === 'ArrowDown') {
        next = tag ? navigateVertically(options, tag, key === 'ArrowDown' ? 1 : -1) : options[0];
      } else if ((key === 'Delete' || key === 'Backspace') && tag && removable) {
        removeTags(tag, true);
      } else if ((key === 'Enter' || key === ' ') && tag && event.target === tag && mode !== 'none') {
        if (!event.repeat) {
          tag.dataset.pressed = 'true';
          toggle(tag);
        }
      } else return;
      event.preventDefault();
      event.stopPropagation();
      next?.focus();
    });
    const sync = () => {
      for (const [selector, attribute] of [['[data-slot="label"]', 'aria-labelledby'],
        ['[data-slot="description"]', 'aria-describedby'], ['[data-slot="field-error"]', 'aria-errormessage']]) {
        if (list.hasAttribute(attribute) || attribute === 'aria-labelledby' && list.hasAttribute('aria-label')) continue;
        const part = group.querySelector(selector);
        if (!part || part.closest(groupSelector) !== group || list.contains(part)) continue;
        part.id ||= 'jds-tag-group-help-' + ++nextId;
        list.setAttribute(attribute, part.id);
      }
      const error = [...group.querySelectorAll('[data-slot="error-message"]')]
        .find(part => part.closest(groupSelector) === group && !list.contains(part));
      const current = list.getAttribute('aria-describedby');
      const references = new Set(current?.split(/\s+/).filter(Boolean));
      if (errorDescriptionId) references.delete(errorDescriptionId);
      errorDescriptionId = undefined;
      if (error && !error.hidden && error.textContent.trim()) {
        error.id ||= 'jds-tag-group-help-' + ++nextId;
        errorDescriptionId = error.id;
        references.add(errorDescriptionId);
      }
      const describedBy = references.size ? [...references].join(' ') : null;
      if (describedBy !== current) {
        if (describedBy) list.setAttribute('aria-describedby', describedBy);
        else list.removeAttribute('aria-describedby');
      }
      setSelected(selected);
    };
    groups.set(group, sync);
    setSelected(initial);
    sync();
    return sync;
  }

  function scan(node) {
    if (!(node instanceof Element)) return;
    if (node.matches(groupSelector)) connect(node);
    node.querySelectorAll(groupSelector).forEach(connect);
  }

  scan(document.documentElement);
  new MutationObserver(records => {
    for (const {target, addedNodes} of records) {
      addedNodes.forEach(scan);
      const group = target.closest?.(groupSelector);
      if (group) (groups.get(group) ?? connect(group))?.();
    }
  }).observe(document.documentElement, {childList: true, subtree: true, attributes: true, attributeFilter: ['hidden']});
})();
