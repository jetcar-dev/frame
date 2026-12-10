;(() => {
  const roots = '.jds-data-grid[data-data-grid]';
  const handleSelector = '[data-data-grid-drag-handle]';
  const rowSelector = '[data-slot="table-row"]';
  const indicatorSelector = '[data-data-grid-indicator]';
  const interactive = [
    'a[href]', 'button', 'input', 'textarea', 'select', 'label', 'summary', '[draggable="false"]',
    '[contenteditable]:not([contenteditable="false"])', '[role="button"]', '[role="link"]', '[role="checkbox"]', '[role="switch"]',
  ].join(',');
  const mounted = new WeakMap();
  const savedViews = new WeakMap();

  function makeIndicator(columns) {
    const row = document.createElement('tr');
    row.className = 'jds-data-grid__drop-indicator';
    row.dataset.dataGridIndicator = '';
    row.setAttribute('aria-hidden', 'true');
    row.insertCell().colSpan = columns;
    return row;
  }

  function mount(root) {
    if (mounted.has(root)) return;
    const scroller = root.querySelector(':scope > .jds-data-grid__scroll-container');
    const table = scroller?.querySelector(':scope > .jds-data-grid__content');
    if (!table) return;
    const head = table.tHead;
    const status = root.querySelector(':scope > [data-data-grid-status]');
    const hasPinnedColumns = Boolean(head?.querySelector('[data-pinned]'));
    const rows = () => [...(table.tBodies[0]?.rows ?? [])].filter(row => row.matches(rowSelector));
    const visible = () => rows().filter(row => !row.hidden && row.dataset.tableCollapsed !== 'true');
    const available = () => visible().filter(row => row.getAttribute('aria-disabled') !== 'true');
    let drag;
    let pending;
    const abort = new AbortController();
    const listen = (type, fn, capture = false) => table.addEventListener(type, fn, {signal: abort.signal, capture});
    const listenDocument = (type, fn) => status && document.addEventListener(type, fn, {signal: abort.signal});

    // View state is opt-in. Native table.rows and consumer-managed async or
    // virtualized rows keep their existing behavior until a view setter is used.
    const initialView = savedViews.get(table) ?? Object.fromEntries(['search', 'filters', 'page', 'pageSize', 'visibleColumns']
      .filter(key => Object.hasOwn(Object.getOwnPropertyDescriptor(table, key) ?? {}, 'value'))
      .map(key => [key, table[key]]));
    let viewActive = false;
    let search = '';
    let filters = {};
    let page = 1;
    let pageSize = 0;
    let columnSelection;
    const headers = () => [...(head?.rows[0]?.cells ?? [])].filter(cell => cell.dataset.columnKey);
    const normalized = value => String(value ?? '').trim().toLocaleLowerCase();
    const positiveInteger = (value, minimum) => {
      if (!Number.isInteger(value) || value < minimum) throw new TypeError(`Expected an integer >= ${minimum}.`);
      return value;
    };
    function cellValue(row, header) {
      const cell = row.cells[header.cellIndex];
      const control = cell?.querySelector('.jds-select, input, textarea');
      if (control) return control.type === 'checkbox' ? control.checked : control.value;
      return cell?.dataset.sortValue ?? cell?.textContent ?? '';
    }
    function matchingRows() {
      const columns = headers();
      const query = normalized(search);
      return rows().filter(row => {
        const matches = Object.entries(filters).every(([key, value]) => {
          if (value === null || value === undefined || value === '') return true;
          const column = columns.find(header => header.dataset.columnKey === key);
          const allowed = Array.isArray(value) ? value : [value];
          return !!column && allowed.some(item => normalized(item) === normalized(cellValue(row, column)));
        });
        return matches && (!query || columns.some(column => normalized(cellValue(row, column)).includes(query)));
      });
    }
    const totalPages = () => pageSize ? Math.max(1, Math.ceil(matchingRows().length / pageSize)) : 1;
    function applyView() {
      const matching = matchingRows();
      page = Math.min(page, pageSize ? Math.max(1, Math.ceil(matching.length / pageSize)) : 1);
      const shown = new Set(pageSize ? matching.slice((page - 1) * pageSize, page * pageSize) : matching);
      for (const row of rows()) row.hidden = !shown.has(row);
      table.dispatchEvent(new CustomEvent('viewchange', {bubbles: true, detail: {
        search, filters: structuredClone(filters), page, pageSize,
        rowCount: rows().length, filteredRowCount: matching.length,
        visibleRowCount: shown.size, totalPages: totalPages(),
      }}));
    }
    function changeView(update) {
      if (table.hasAttribute('data-tree-column')) throw new TypeError('Search, filters and pagination require a flat DataGrid.');
      update();
      viewActive = true;
      if (drag) finish(false);
      applyView();
    }
    function applyColumns() {
      if (!columnSelection) return;
      for (const header of headers()) {
        const index = header.cellIndex;
        for (const row of [head.rows[0], ...rows()]) if (row.cells[index]) row.cells[index].hidden = !columnSelection.includes(header.dataset.columnKey);
      }
      const focused = document.activeElement?.closest('td, th');
      if (focused?.closest('table') === table && focused.hidden) {
        const next = [...focused.parentElement.cells].find(cell => !cell.hidden);
        (next ?? table).focus({preventScroll: true});
      }
      if (hasPinnedColumns) pinColumns();
    }
    Object.defineProperties(table, {
      search: {configurable: true, get: () => search, set: value => changeView(() => { search = String(value ?? ''); page = 1; })},
      filters: {configurable: true, get: () => structuredClone(filters), set: value => {
        if (value === null || typeof value !== 'object' || Array.isArray(value)) throw new TypeError('filters must be an object keyed by column ID.');
        const keys = new Set(headers().map(header => header.dataset.columnKey));
        if (Object.keys(value).some(key => !keys.has(key))) throw new TypeError('Unknown DataGrid filter column.');
        const next = structuredClone(value);
        changeView(() => { filters = next; page = 1; });
      }},
      page: {configurable: true, get: () => page, set: value => {
        const next = positiveInteger(value, 1);
        changeView(() => { page = next; });
      }},
      pageSize: {configurable: true, get: () => pageSize, set: value => {
        const next = positiveInteger(value, 0);
        changeView(() => { pageSize = next; page = 1; });
      }},
      rowCount: {configurable: true, get: () => rows().length},
      filteredRowCount: {configurable: true, get: () => matchingRows().length},
      visibleRowCount: {configurable: true, get: () => visible().length},
      totalPages: {configurable: true, get: totalPages},
      visibleColumns: {configurable: true, get: () => headers().filter(cell => !cell.hidden).map(cell => cell.dataset.columnKey), set: value => {
        const columns = headers();
        const keys = value === null ? columns.map(cell => cell.dataset.columnKey) : value;
        if (!Array.isArray(keys) || keys.some(key => !columns.some(cell => cell.dataset.columnKey === key))) throw new TypeError('visibleColumns must contain known column IDs, or null for all columns.');
        columnSelection = [...keys];
        applyColumns();
        table.dispatchEvent(new CustomEvent('columnschange', {bubbles: true, detail: {visibleColumns: table.visibleColumns}}));
      }},
    });
    for (const key of ['pageSize', 'search', 'filters', 'page', 'visibleColumns']) {
      if (Object.hasOwn(initialView, key)) table[key] = initialView[key];
    }
    listen('sortchange', event => { if (event.target === table && viewActive) applyView(); });
    const viewObserver = new MutationObserver(records => {
      const changedRows = records.some(record => [...record.addedNodes, ...record.removedNodes]
        .some(node => node instanceof Element && node.matches(rowSelector)));
      if (!changedRows) return;
      applyColumns();
      if (viewActive) applyView();
    });
    viewObserver.observe(table.tBodies[0], {childList: true});

    function pinColumns() {
      const cells = [...(head?.rows[0]?.cells ?? [])];
      for (const side of ['start', 'end']) {
        const pinned = cells.filter(cell => cell.dataset.pinned === side);
        if (side === 'end') pinned.reverse();
        let offset = 0;
        pinned.forEach((header, index) => {
          const bodies = rows().map(row => row.cells[header.cellIndex]);
          for (const cell of [header, ...bodies]) {
            if (cell?.dataset.pinned !== side) continue;
            cell.style.setProperty('--jds-data-grid-pin-offset', `${offset}px`);
            if (index === pinned.length - 1) cell.dataset.pinEdge = side;
          }
          offset += header.getBoundingClientRect().width;
        });
      }
    }

    function syncHandles() {
      if (!status) return;
      const sorted = !!head?.querySelector('th[aria-sort]');
      for (const row of rows()) {
        const handle = row.querySelector(handleSelector);
        if (handle) handle.disabled = sorted || row.getAttribute('aria-disabled') === 'true';
      }
      if (drag && (sorted || !available().includes(drag.row) || (drag.target && !available().includes(drag.target)))) finish(false);
    }

    function mark(target, edge) {
      if (drag.target) delete drag.target.dataset.dataGridDrop;
      drag.activeIndicator?.removeAttribute('data-active');
      drag.target = target;
      drag.edge = edge;
      if (!target) {
        drag.activeIndicator = null;
        drag.indicator?.remove();
        return;
      }
      target.dataset.dataGridDrop = edge;
      if (drag.keyboardIndicators) {
        const index = drag.keyboardRows.indexOf(target);
        drag.activeIndicator = drag.keyboardIndicators[index + (edge === 'after' ? 1 : 0)];
      } else {
        target[edge](drag.indicator);
        drag.activeIndicator = drag.indicator;
      }
      drag.activeIndicator.dataset.active = '';
      const position = target === drag.row ? available().indexOf(target)
        : available().filter(row => row !== drag.row).indexOf(target) + (edge === 'after' ? 1 : 0);
      status.textContent = `${position + 1}번째 위치`;
    }

    function start(handle, pointer = null) {
      const row = handle.closest(rowSelector);
      if (!status || !row || handle.disabled || !available().includes(row)) return;
      drag = {handle, row, pointerId: pointer?.id ?? null, native: pointer?.native ?? false};
      if (pointer) {
        drag.indicator = makeIndicator(row.cells.length);
        if (!pointer.native) {
          drag.scrollable = [];
          for (let container = scroller; container; container = container.parentElement) {
            if (container === document.scrollingElement || /^(auto|scroll)$/.test(getComputedStyle(container).overflowY)) drag.scrollable.push(container);
          }
        }
      } else {
        drag.keyboardRows = visible();
        drag.keyboardIndicators = drag.keyboardRows.map(candidate => {
          const indicator = makeIndicator(row.cells.length);
          candidate.before(indicator);
          return indicator;
        });
        const end = makeIndicator(row.cells.length);
        drag.keyboardRows.at(-1).after(end);
        drag.keyboardIndicators.push(end);
      }
      row.dataset.dragging = 'true';
      handle.setAttribute('aria-pressed', 'true');
      if (!pointer) {
        mark(row, 'before');
        status.textContent += '. 방향키로 이동하고 Enter로 놓거나 Escape로 취소하세요.';
      }
    }

    function finish(commit, focus = true) {
      if (!drag) return;
      const {row, handle, target, edge, pointerId, native, indicator, keyboardIndicators, scrollFrame} = drag;
      drag = null;
      if (pointerId !== null && handle.hasPointerCapture(pointerId)) handle.releasePointerCapture(pointerId);
      if (native) row.removeAttribute('draggable');
      cancelAnimationFrame(scrollFrame);
      indicator?.remove();
      keyboardIndicators?.forEach(slot => slot.remove());
      if (target) delete target.dataset.dataGridDrop;
      delete row.dataset.dragging;
      handle.setAttribute('aria-pressed', 'false');
      if (commit && target && target !== row && row.parentElement === target.parentElement) {
        const before = rows().indexOf(row);
        target[edge](row);
        const index = rows().indexOf(row);
        if (index !== before) {
          const detail = {rowKey: row.dataset.rowKey, index, rowKeys: rows().map(row => row.dataset.rowKey)};
          table.dispatchEvent(new CustomEvent('reorder', {bubbles: true, detail: {...detail, rowKeys: [...detail.rowKeys]}}));
          table.dispatchEvent(new CustomEvent('jds:data-grid-reorder', {bubbles: true, detail}));
        }
        status.textContent = `${index + 1}번째 위치에 놓았습니다.`;
      } else status.textContent = commit ? '행 위치를 유지했습니다.' : '행 이동을 취소했습니다.';
      if (focus) handle.focus({preventScroll: pointerId !== null});
    }

    const ownHandle = target => {
      const handle = target.closest?.(handleSelector);
      return handle?.closest('table') === table && !handle.disabled ? handle : null;
    };
    function clearPending() {
      if (pending?.native) pending.row.removeAttribute('draggable');
      pending = null;
    }
    function placePointer(x, y) {
      const hit = document.elementFromPoint(x, y);
      if (drag.activeIndicator && hit?.closest(indicatorSelector) === drag.activeIndicator) return true;
      const row = hit?.closest(rowSelector);
      if (row?.closest('table') !== table || row.getAttribute('aria-disabled') === 'true') {
        if (drag.target) mark(null);
        return false;
      }
      const rect = row.getBoundingClientRect();
      const edge = y < rect.top + rect.height / 2 ? 'before' : 'after';
      if (row !== drag.target || edge !== drag.edge) mark(row, edge);
      return true;
    }

    function scrollDrag() {
      drag.scrollFrame = null;
      const {x, y} = drag.pointer;
      for (const container of drag.scrollable) {
        const rect = container === document.scrollingElement
          ? {left: 0, top: 0, right: innerWidth, bottom: innerHeight}
          : container.getBoundingClientRect();
        const top = Math.max(0, rect.top);
        const bottom = Math.min(innerHeight, rect.bottom);
        if (x < rect.left || x > rect.right || y < top || y > bottom) continue;
        const distance = Math.min(48, (bottom - top) / 3);
        const pressure = y < top + distance ? (y - top - distance) / distance
          : y > bottom - distance ? (y - bottom + distance) / distance : 0;
        if (!pressure) continue;
        const before = container.scrollTop;
        container.scrollTop += Math.sign(pressure) * Math.ceil(Math.abs(pressure) * 18);
        if (container.scrollTop !== before) {
          placePointer(x, y);
          drag.scrollFrame = requestAnimationFrame(scrollDrag);
          return;
        }
      }
    }
    listen('pointerdown', event => {
      if (!status || drag || pending || event.button !== 0 || !event.isPrimary) return;
      const native = event.pointerType === 'mouse';
      const row = event.target.closest?.(rowSelector);
      if (row?.closest('table') !== table) return;
      const handle = ownHandle(event.target)
        ?? (native && !event.altKey && !event.target.closest(interactive) ? row.querySelector(handleSelector) : null);
      if (!handle || handle.disabled) return;
      pending = {handle, row, native, id: event.pointerId, x: event.clientX, y: event.clientY};
      if (native) row.draggable = true;
      else handle.setPointerCapture(event.pointerId);
    });
    listen('dragstart', event => {
      if (!pending?.native || event.target !== pending.row || event.defaultPrevented || !event.dataTransfer) return;
      const pointer = pending;
      pending = null;
      start(pointer.handle, pointer);
      if (!drag) {
        pointer.row.removeAttribute('draggable');
        event.preventDefault();
        return;
      }
      event.dataTransfer.effectAllowed = 'move';
      event.dataTransfer.setData('application/x-frame-data-grid', 'row');
    });
    listenDocument('dragover', event => {
      if (!drag?.native || !placePointer(event.clientX, event.clientY)) return;
      event.preventDefault();
      event.dataTransfer.dropEffect = 'move';
    });
    listenDocument('drop', event => {
      if (!drag?.native) return;
      const valid = placePointer(event.clientX, event.clientY);
      if (valid) event.preventDefault();
      finish(valid);
    });
    listenDocument('dragend', () => { if (drag?.native) finish(false); });
    listenDocument('pointerup', event => {
      if (pending?.native && pending.id === event.pointerId) clearPending();
    });
    listen('pointermove', event => {
      if (pending && !pending.native && pending.id === event.pointerId && Math.hypot(event.clientX - pending.x, event.clientY - pending.y) >= 5) {
        const pointer = pending;
        pending = null;
        pointer.handle.focus({preventScroll: true});
        start(pointer.handle, pointer);
      }
      if (!drag || drag.native || drag.pointerId !== event.pointerId) return;
      event.preventDefault();
      const {clientX: x, clientY: y} = event;
      drag.pointer = {x, y};
      placePointer(x, y);
      if (!drag.scrollFrame) drag.scrollFrame = requestAnimationFrame(scrollDrag);
    });
    for (const type of ['pointerup', 'pointercancel', 'lostpointercapture']) listen(type, event => {
      if (type === 'lostpointercapture' && event.target !== (pending?.handle ?? drag?.handle)) return;
      if (pending?.id === event.pointerId) clearPending();
      if (drag?.pointerId === event.pointerId && !drag.native) finish(type === 'pointerup' && placePointer(event.clientX, event.clientY));
    });
    listen('click', event => {
      const handle = ownHandle(event.target);
      if (!handle || event.detail !== 0) return;
      if (!drag) start(handle);
      else if (drag.handle === handle && drag.pointerId === null) finish(true);
    });
    listen('keydown', event => {
      if (!drag || ownHandle(event.target) !== drag.handle) return;
      if (event.key === 'Escape') {
        if (drag.native) return;
        event.preventDefault();
        finish(false);
        return;
      }
      if (drag.pointerId !== null || !['ArrowUp', 'ArrowDown', 'Home', 'End'].includes(event.key)) return;
      event.preventDefault();
      const options = available();
      const originalIndex = options.indexOf(drag.row);
      const index = options.indexOf(drag.target);
      const next = event.key === 'Home' ? 0 : event.key === 'End' ? options.length - 1 : index + (event.key === 'ArrowDown' ? 1 : -1);
      if (!options[next]) return;
      mark(options[next], next > originalIndex ? 'after' : 'before');
      options[next].scrollIntoView({block: 'nearest'});
    }, true);
    listen('focusout', event => {
      if (drag && drag.pointerId === null && event.target === drag.handle) finish(false, false);
    });

    const resizeObserver = hasPinnedColumns ? new ResizeObserver(pinColumns) : null;
    if (resizeObserver) for (const column of head.rows[0]?.cells ?? []) resizeObserver.observe(column);
    const observer = hasPinnedColumns || status ? new MutationObserver(() => {
      if (hasPinnedColumns) pinColumns();
      syncHandles();
    }) : null;
    observer?.observe(table, {subtree: true, childList: true, attributes: true, attributeFilter: ['aria-sort', 'aria-disabled', 'hidden']});
    if (hasPinnedColumns) pinColumns();
    syncHandles();
    mounted.set(root, () => {
      savedViews.set(table, {
        ...(viewActive ? {search, filters: structuredClone(filters), page, pageSize} : {}),
        ...(columnSelection ? {visibleColumns: [...columnSelection]} : {}),
      });
      abort.abort(); clearPending(); finish(false, false); observer?.disconnect();
      viewObserver.disconnect(); resizeObserver?.disconnect(); mounted.delete(root);
    });
  }

  function visit(node, fn) {
    if (node instanceof Element && node.matches(roots)) fn(node);
    node.querySelectorAll?.(roots).forEach(fn);
  }
  visit(document, mount);
  new MutationObserver(records => {
    for (const record of records) {
      record.addedNodes.forEach(node => visit(node, mount));
      record.removedNodes.forEach(node => visit(node, root => { if (!root.isConnected) mounted.get(root)?.(); }));
    }
  }).observe(document.documentElement, {childList: true, subtree: true});
})();
