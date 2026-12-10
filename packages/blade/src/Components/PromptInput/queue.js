(() => {
  const listSelector = '[data-slot="prompt-input-queue-list"]';
  const rowSelector = '[data-slot="prompt-input-queue-item"]';
  const handleSelector = '[data-slot="prompt-input-queue-item-handle"]';
  const removeSelector = '[data-slot="prompt-input-queue-item-remove"]';
  const motions = new WeakMap();
  let drag = null;

  function items(list) {
    return [...list.querySelector('.jds-prompt-input__queue-list-items').children].filter(row => row.matches(rowSelector));
  }

  function value(row) { return row.dataset.queueValue ?? row.id; }

  function reduceMotion(list) {
    return list.closest('[data-reduce-motion="true"]') || matchMedia('(prefers-reduced-motion: reduce)').matches;
  }

  function moveVisually(row, x, y) {
    motions.get(row)?.cancel();
    motions.set(row, row.animate(
      [{transform: `translate(${x}px, ${y}px)`}, {transform: 'none'}],
      {duration: 180, easing: 'cubic-bezier(0.2, 0.75, 0.25, 1)'},
    ));
  }

  function fireChange(list, action, row) {
    const rows = items(list);
    const status = list.querySelector('[role="status"]');
    if (status) status.textContent = action === 'remove' ? '대기 메시지를 삭제했습니다.' : `대기 메시지를 ${rows.indexOf(row) + 1}번째로 옮겼습니다.`;
    list.dispatchEvent(new CustomEvent('change', {
      bubbles: true, detail: {action, value: value(row), order: rows.map(value)},
    }));
  }

  function updateRow(list, row, index) {
    const rows = items(list);
    const from = rows.indexOf(row);
    if (index < 0 || index >= rows.length || index === from) return false;
    for (const item of rows) motions.get(item)?.cancel();
    const before = reduceMotion(list) ? null : new Map(rows.map(item => [item, item.getBoundingClientRect()]));
    const focused = row.contains(document.activeElement) ? document.activeElement : null;
    const parent = row.parentElement;
    parent.insertBefore(row, from < index ? rows[index].nextElementSibling : rows[index]);
    focused?.focus({preventScroll: true});
    if (before) {
      for (const item of rows) {
        if (item === drag?.row) continue;
        const prior = before.get(item);
        const after = item.getBoundingClientRect();
        const x = prior.x - after.x;
        const y = prior.y - after.y;
        if (!x && !y) continue;
        moveVisually(item, x, y);
      }
    }
    return true;
  }

  function setup(list) {
    if (Object.hasOwn(list, 'order')) return;
    const container = list.querySelector('.jds-prompt-input__queue-list-items');
    let knownRows = new Set(items(list));
    new MutationObserver(() => {
      const rows = items(list);
      const reduce = reduceMotion(list);
      const horizontal = list.dataset.axis === 'x';
      const sign = horizontal && getComputedStyle(list).direction === 'rtl' ? 1 : -1;
      let shift = 0;
      for (const row of rows) {
        if (!knownRows.has(row)) shift += horizontal ? row.offsetWidth : row.offsetHeight;
        else if (!reduce && shift) moveVisually(row, horizontal ? shift * sign : 0, horizontal ? 0 : -shift);
      }
      knownRows = new Set(rows);
    }).observe(container, {childList: true});
    Object.defineProperty(list, 'order', {
      configurable: true,
      get: () => items(list).map(value),
      set: order => {
        if (!Array.isArray(order)) return;
        const rows = new Map(items(list).map(row => [value(row), row]));
        [...new Set(order.map(String))].forEach((key, index) => {
          const row = rows.get(key);
          if (row) updateRow(list, row, index);
        });
      },
    });
  }

  function handleFor(event) {
    const handle = event.target.closest?.(handleSelector);
    const row = handle?.closest(rowSelector);
    const list = row?.closest(listSelector);
    if (!handle || handle.disabled || list?.dataset.reorderable !== 'true') return null;
    return {handle, row, list, horizontal: list.dataset.axis === 'x', rtl: getComputedStyle(list).direction === 'rtl'};
  }

  document.addEventListener('keydown', event => {
    if (event.defaultPrevented || event.isComposing || event.altKey || event.ctrlKey || event.metaKey) return;
    const state = handleFor(event);
    if (!state) return;
    const {row, list, horizontal, rtl} = state;
    const backward = horizontal ? (rtl ? 'ArrowRight' : 'ArrowLeft') : 'ArrowUp';
    const forward = horizontal ? (rtl ? 'ArrowLeft' : 'ArrowRight') : 'ArrowDown';
    if (![backward, forward].includes(event.key)) return;
    event.preventDefault();
    const target = items(list).indexOf(row) + (event.key === backward ? -1 : 1);
    if (updateRow(list, row, target)) fireChange(list, 'reorder', row);
  });

  document.addEventListener('pointerdown', event => {
    if (event.button !== 0 || event.defaultPrevented || drag) return;
    const state = handleFor(event);
    if (!state) return;
    const {row, list, horizontal} = state;
    const startingIndex = items(list).indexOf(row);
    drag = {...state, id: event.pointerId, startingIndex, origin: horizontal ? event.clientX : event.clientY};
    list.setPointerCapture?.(event.pointerId);
  });

  document.addEventListener('pointermove', event => {
    if (drag?.id !== event.pointerId) return;
    const {row, list, horizontal, rtl, origin} = drag;
    const point = horizontal ? event.clientX : event.clientY;
    if (!drag.active && Math.abs(point - origin) < 4) return;
    drag.active = true;
    row.dataset.dragging = 'true';
    const rows = items(list);
    const current = rows.indexOf(row);
    const coordinates = rows.map(item => {
      motions.get(item)?.finish();
      const rect = item.getBoundingClientRect();
      return horizontal ? (rect.left + rect.right) / 2 : (rect.top + rect.bottom) / 2;
    });
    const sign = horizontal && rtl ? -1 : 1;
    let target = current;
    while (target > 0 && sign * (point - coordinates[target - 1]) < 0) target -= 1;
    while (target < rows.length - 1 && sign * (point - coordinates[target + 1]) > 0) target += 1;
    updateRow(list, row, target);
    const bounds = list.getBoundingClientRect();
    const viewportStart = horizontal ? bounds.left : bounds.top;
    const viewportEnd = horizontal ? bounds.right : bounds.bottom;
    const scrollBy = point < viewportStart + 16 ? -12 : point > viewportEnd - 16 ? 12 : 0;
    if (scrollBy) list.scrollBy(horizontal ? scrollBy : 0, horizontal ? 0 : scrollBy);
  });

  function endDrag(event, cancelled) {
    if (drag?.id !== event.pointerId) return;
    const {row, list, startingIndex, id, active} = drag;
    drag = null;
    delete row.dataset.dragging;
    if (list.hasPointerCapture?.(id)) list.releasePointerCapture(id);
    if (!active || !row.isConnected) return;
    if (cancelled) updateRow(list, row, startingIndex);
    else if (items(list).indexOf(row) !== startingIndex) fireChange(list, 'reorder', row);
  }

  document.addEventListener('pointerup', event => endDrag(event, false));
  document.addEventListener('pointercancel', event => endDrag(event, true));
  document.addEventListener('lostpointercapture', event => endDrag(event, true));

  document.addEventListener('click', event => {
    const button = event.target.closest?.(removeSelector);
    const row = button?.closest(rowSelector);
    const list = row?.closest(listSelector);
    if (!list || button.disabled || event.defaultPrevented) return;
    const adjacent = row.nextElementSibling ?? row.previousElementSibling;
    const focused = row.contains(document.activeElement);
    row.remove();
    if (focused) {
      (adjacent?.querySelector(handleSelector + ':not(:disabled), ' + removeSelector + ':not(:disabled)')
        ?? list.closest('[data-slot="prompt-input"]')?.querySelector('[data-slot="prompt-input-textarea"], [data-slot="prompt-input-token-input"]'))?.focus({preventScroll: true});
    }
    fireChange(list, 'remove', row);
  });

  function scan(node) {
    if (node.matches?.(listSelector)) setup(node);
    node.querySelectorAll?.(listSelector).forEach(setup);
  }

  scan(document);
  new MutationObserver(records => {
    for (const {addedNodes} of records) for (const node of addedNodes) scan(node);
  }).observe(document.documentElement, {childList: true, subtree: true});
})();
