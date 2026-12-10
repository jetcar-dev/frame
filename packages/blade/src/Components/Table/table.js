(() => {
  const selector = '[data-slot="table-content"]';
  const rowSelector = '[data-slot="table-row"]';
  const resizerSelector = '[data-slot="table-column-resizer"]';
  const sentinelSelector = '[data-slot="table-load-more"]';
  const interactive = 'button, a[href], input, select, textarea, label, summary, [contenteditable]:not([contenteditable="false"]), [role="button"], [role="slider"]';
  const collator = new Intl.Collator(undefined, {numeric: true, sensitivity: 'base'});
  const instances = new WeakMap();
  const initializedRows = new WeakSet();
  const disabled = element => element.matches('[aria-disabled="true"], [data-disabled="true"], :disabled');
  const visible = row => !row.hidden && row.dataset.tableCollapsed !== 'true';
  const columns = table => Array.from(table.tHead?.rows[0]?.cells ?? []);
  const checkbox = element => element?.querySelector('[slot="selection"] input[type="checkbox"], input[type="checkbox"][slot="selection"]');

  function flag(element, attribute, state) {
    if (state) {
      if (element.getAttribute(attribute) !== 'true') element.setAttribute(attribute, 'true');
    } else if (element.hasAttribute(attribute)) element.removeAttribute(attribute);
  }

  function syncCheckbox(input, checked, mixed = false) {
    if (!input) return;
    input.checked = checked;
    input.indeterminate = mixed;
    if (input.hasAttribute('data-jds-checkbox-input')) {
      flag(input, 'data-jds-indeterminate', mixed);
      for (const element of [input.parentElement, input.closest('[data-slot="checkbox"]')]) {
        if (!element) continue;
        flag(element, 'data-selected', checked);
        flag(element, 'data-indeterminate', mixed);
      }
    }
  }

  function updateRowKeys(row, property, enabled) {
    const table = row.closest(selector);
    const key = row.dataset.rowKey;
    if (!table || key === undefined || disabled(row)) return;

    const selection = property === 'selectedKeys';
    if (selection ? table.dataset.selectionMode === 'none' : !row.hasAttribute('aria-expanded')) return;
    const keys = new Set(table[property]);
    if (enabled) {
      if (selection && table.dataset.selectionMode === 'single') keys.clear();
      keys.add(key);
    } else {
      keys.delete(key);
    }
    table[property] = [...keys];
  }

  function initializeRow(row) {
    if (initializedRows.has(row)) return;
    initializedRows.add(row);
    const {selected, expanded} = row;
    Object.defineProperties(row, {
      selected: {
        configurable: true,
        get: () => row.getAttribute('aria-selected') === 'true',
        set: value => updateRowKeys(row, 'selectedKeys', value),
      },
      expanded: {
        configurable: true,
        get: () => row.getAttribute('aria-expanded') === 'true',
        set: value => updateRowKeys(row, 'expandedKeys', value),
      },
    });
    if (selected !== undefined) row.selected = selected;
    if (expanded !== undefined) row.expanded = expanded;
  }

  function setupResizing(table, signal) {
    let widths;
    let colgroup;
    let drag;
    const handles = () => columns(table).flatMap(column => Array.from(column.querySelectorAll(resizerSelector)));

    function limits(handle) {
      const column = handle.closest('th');
      const min = Number(column.dataset.minWidth ?? 48);
      return [min, Math.max(min, Number(column.dataset.maxWidth ?? 2000))];
    }

    function update(handle, width) {
      const [min, max] = limits(handle);
      handle.setAttribute('aria-valuemin', min);
      handle.setAttribute('aria-valuemax', max);
      handle.setAttribute('aria-valuenow', Math.round(Math.max(min, Math.min(max, width))));
    }

    function resize(handle, desired) {
      const headers = columns(table);
      if (!widths) {
        widths = headers.map(column => column.getBoundingClientRect().width);
        colgroup = document.createElement('colgroup');
        colgroup.replaceChildren(...widths.map(() => document.createElement('col')));
        table.insertBefore(colgroup, table.tHead);
        table.style.tableLayout = 'fixed';
      }
      const index = handle.closest('th').cellIndex;
      const [min, max] = limits(handle);
      widths[index] = Math.max(min, Math.min(max, desired));
      widths.forEach((width, i) => { colgroup.children[i].style.width = width + 'px'; });
      table.style.width = widths.reduce((total, width) => total + width, 0) + 'px';
      handles().forEach(item => update(item, widths[item.closest('th').cellIndex]));
    }

    const direction = () => table.matches(':dir(rtl)') ? -1 : 1;
    const target = event => {
      const handle = event.target.closest?.(resizerSelector);
      return handle?.closest(selector) === table ? handle : null;
    };

    table.addEventListener('pointerdown', event => {
      const handle = target(event);
      if (!handle || event.button !== 0 || !event.isPrimary) return;
      event.preventDefault();
      handle.focus({preventScroll: true});
      handle.setPointerCapture(event.pointerId);
      drag = {handle, id: event.pointerId, start: event.clientX, width: handle.closest('th').getBoundingClientRect().width};
      flag(handle, 'data-resizing', true);
    }, {signal});
    table.addEventListener('pointermove', event => {
      if (drag?.id === event.pointerId) resize(drag.handle, drag.width + (event.clientX - drag.start) * direction());
    }, {signal});
    table.addEventListener('lostpointercapture', event => {
      if (drag?.id !== event.pointerId) return;
      flag(drag.handle, 'data-resizing', false);
      drag = null;
    }, {signal});
    table.addEventListener('keydown', event => {
      const handle = target(event);
      if (!handle || !['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
      event.preventDefault();
      const width = handle.closest('th').getBoundingClientRect().width;
      const steps = (event.key === 'ArrowRight' ? 1 : -1) * direction() * (event.shiftKey ? 25 : 10);
      resize(handle, event.key === 'Home' ? limits(handle)[0] : event.key === 'End' ? limits(handle)[1] : width + steps);
    }, {signal});

    const observer = new ResizeObserver(() => {
      handles().forEach(handle => update(handle, handle.closest('th').getBoundingClientRect().width));
    });
    observer.observe(table);
    return () => observer.disconnect();
  }

  function connect(table) {
    if (instances.has(table)) return;
    const controller = new AbortController();
    const {signal} = controller;
    const mode = table.dataset.selectionMode;
    let selected = new Set(Array.from(table.selectedKeys ?? JSON.parse(table.dataset.selectedKeys ?? '[]'), String));
    let expanded = new Set(Array.from(table.expandedKeys ?? JSON.parse(table.dataset.expandedKeys ?? '[]'), String));
    let sort = table.sortDescriptor ?? (table.dataset.sortColumn
      ? {column: table.dataset.sortColumn, direction: table.dataset.sortDirection}
      : null);
    let typeahead = '';
    let lastTypeTime = 0;
    const sentinels = new Set();
    const disabledInputs = new WeakSet();
    const rows = () => Array.from(table.tBodies).flatMap(body => Array.from(body.rows).filter(row => row.matches(rowSelector)));
    const selectableRows = () => rows().filter(row => visible(row) && !disabled(row) && row.hasAttribute('data-row-key'));

    function emit(type, detail) {
      table.dispatchEvent(new CustomEvent(type, {detail, bubbles: true}));
    }

    function syncAvailability(input, unavailable) {
      if (!input) return;
      if (unavailable && !input.disabled) {
        input.disabled = true;
        disabledInputs.add(input);
      } else if (!unavailable && disabledInputs.delete(input)) {
        input.disabled = false;
      }
    }

    function syncSelection() {
      if (mode === 'none') return;
      for (const row of rows()) {
        const unavailable = disabled(row);
        if (unavailable) selected.delete(row.dataset.rowKey);
        const checked = selected.has(row.dataset.rowKey);
        row.setAttribute('aria-selected', String(checked));
        flag(row, 'data-selected', checked);
        const input = checkbox(row);
        syncAvailability(input, unavailable);
        syncCheckbox(input, checked);
      }
      const available = selectableRows();
      const count = available.filter(row => selected.has(row.dataset.rowKey)).length;
      const header = checkbox(table.tHead);
      syncCheckbox(header, count > 0 && count === available.length, count > 0 && count < available.length);
      syncAvailability(header, mode !== 'multiple' || available.length === 0);
    }

    function select(keys, notify) {
      const next = Array.from(new Set(Array.from(keys ?? [], String)));
      selected = new Set(mode === 'single' ? next.slice(0, 1) : next);
      syncSelection();
      if (notify) {
        const selectedKeys = [...selected];
        emit('jds:table-selection-change', {selectedKeys: [...selectedKeys]});
        // Preserve listeners for the original event name.
        emit('selectionchange', {selectedKeys});
      }
    }

    function toggleSelection(row) {
      if (mode === 'none' || disabled(row) || !row.hasAttribute('data-row-key')) return;
      const key = row.dataset.rowKey;
      const next = new Set(selected);
      if (next.has(key)) next.delete(key);
      else {
        if (mode === 'single') next.clear();
        next.add(key);
      }
      select(next, true);
    }

    function syncTree() {
      if (!table.hasAttribute('data-tree-column')) return;
      const all = rows();
      const byKey = new Map(all.filter(row => row.hasAttribute('data-row-key')).map(row => [row.dataset.rowKey, row]));
      const parents = new Set(all.filter(row => row.hasAttribute('data-parent-key')).map(row => row.dataset.parentKey));
      const index = columns(table).findIndex(column => column.dataset.columnKey === table.dataset.treeColumn);
      for (const row of all) {
        const isBranch = row.dataset.hasChildren === 'true' || parents.has(row.dataset.rowKey);
        const isExpanded = isBranch && expanded.has(row.dataset.rowKey);
        if (isBranch) row.setAttribute('aria-expanded', String(isExpanded));
        else row.removeAttribute('aria-expanded');
        const visited = new Set([row]);
        let shown = true;
        let depth = 1;
        let parent = byKey.get(row.dataset.parentKey);
        while (parent && !visited.has(parent)) {
          visited.add(parent);
          if (parent.hidden || !expanded.has(parent.dataset.rowKey)) shown = false;
          depth++;
          parent = byKey.get(parent.dataset.parentKey);
        }
        flag(row, 'data-table-collapsed', !shown || Boolean(parent));
        row.setAttribute('aria-level', depth);
        if (row.cells[index]) row.cells[index].setAttribute('data-tree-column', 'true');
        row.style.setProperty('--table-row-level', depth);
        for (const trigger of row.querySelectorAll('button[slot="chevron"]')) trigger.setAttribute('aria-expanded', String(isExpanded));
        if (row.contains(document.activeElement) && !visible(row)) {
          const ancestor = [...visited].reverse().find(candidate => candidate !== row && visible(candidate));
          (ancestor ?? table).focus();
        }
      }
    }

    function expand(keys, notify) {
      expanded = new Set(Array.from(keys ?? [], String));
      syncTree();
      syncSelection();
      if (notify) emit('expandedchange', {expandedKeys: [...expanded]});
    }

    function toggleBranch(row) {
      if (disabled(row) || !row.hasAttribute('aria-expanded')) return false;
      const key = row.dataset.rowKey;
      const next = new Set(expanded);
      if (next.has(key)) next.delete(key);
      else next.add(key);
      expand(next, true);
      return true;
    }

    function sortRows(columnIndex) {
      const cellText = row => row.cells[columnIndex]?.dataset.sortValue
        ?? row.cells[columnIndex]?.textContent.trim() ?? '';
      const direction = sort.direction === 'descending' ? -1 : 1;
      const number = /^[+-]?(?:\d+(?:\.\d+)?|\.\d+)$/;
      const compare = (a, b) => {
        const left = cellText(a);
        const right = cellText(b);
        const order = number.test(left) && number.test(right) ? Number(left) - Number(right) : collator.compare(left, right);
        return direction * order;
      };
      for (const body of table.tBodies) {
        const bodyRows = Array.from(body.rows).filter(row => row.matches(rowSelector));
        const byParent = new Map();
        for (const row of bodyRows) {
          const parent = row.dataset.parentKey;
          if (!byParent.has(parent)) byParent.set(parent, []);
          byParent.get(parent).push(row);
        }
        const ordered = new Set();
        function visit(row) {
          if (ordered.has(row)) return;
          ordered.add(row);
          if (!row.hasAttribute('data-row-key')) return;
          const children = byParent.get(row.dataset.rowKey) ?? [];
          children.sort(compare).forEach(visit);
        }
        bodyRows.toSorted(compare)
          .filter(row => !row.hasAttribute('data-parent-key')).forEach(visit);
        bodyRows.forEach(visit);
        const result = [...ordered];
        if (bodyRows.every((row, index) => row === result[index])) continue;
        const focused = body.contains(document.activeElement) ? document.activeElement : null;
        const anchor = Array.from(body.rows).find(row => row.matches(sentinelSelector + ', [data-slot="table-empty"]'));
        for (const row of result) body.insertBefore(row, anchor ?? null);
        focused?.focus({preventScroll: true});
      }
    }

    function setSort(value, notify) {
      const allColumns = columns(table);
      const column = allColumns.find(item => item.dataset.columnKey === String(value?.column)
        && item.dataset.allowsSorting === 'true');
      sort = column ? {column: column.dataset.columnKey, direction: value.direction === 'descending' ? 'descending' : 'ascending'} : null;
      for (const item of allColumns) {
        if (item === column) item.setAttribute('aria-sort', sort.direction);
        else item.removeAttribute('aria-sort');
        for (const part of item.querySelectorAll('[data-slot="table-sortable-column-header"], [data-slot="table-sortable-column-indicator"]')) {
          if (item === column) part.dataset.direction = sort.direction;
          else delete part.dataset.direction;
        }
      }
      if (column && table.dataset.sortMode !== 'manual') sortRows(column.cellIndex);
      if (notify && sort) emit('sortchange', {...sort});
    }

    function toggleSort(column) {
      if (!column?.hasAttribute('data-column-key') || column.dataset.allowsSorting !== 'true') return;
      const key = column.dataset.columnKey;
      setSort({column: key, direction: sort?.column === key && sort.direction === 'ascending' ? 'descending' : 'ascending'}, true);
    }

    Object.defineProperties(table, {
      showColumnDividers: {
        configurable: true,
        get: () => table.closest('.jds-table-root')?.dataset.columnDividers === 'true',
        set: value => {
          const root = table.closest('.jds-table-root');
          if (value) root?.setAttribute('data-column-dividers', 'true');
          else root?.removeAttribute('data-column-dividers');
        },
      },
      selectedKeys: {configurable: true, get: () => [...selected], set: keys => select(keys, false)},
      expandedKeys: {configurable: true, get: () => [...expanded], set: keys => expand(keys, false)},
      sortDescriptor: {configurable: true, get: () => sort && {...sort}, set: value => setSort(value, false)},
    });

    table.addEventListener('change', event => {
      const input = event.target;
      if (!input.matches?.('input[type="checkbox"]') || input.closest(selector) !== table) return;
      const row = input.closest(rowSelector);
      if (row && input === checkbox(row)) toggleSelection(row);
      else if (mode === 'multiple' && input === checkbox(table.tHead)) {
        const result = new Set(selected);
        for (const item of selectableRows()) {
          if (input.checked) result.add(item.dataset.rowKey);
          else result.delete(item.dataset.rowKey);
        }
        select(result, true);
      }
    }, {signal});

    table.addEventListener('click', event => {
      const target = event.target;
      if (event.defaultPrevented || target.closest?.(selector) !== table) return;
      const row = target.closest(rowSelector);
      if (row && target.closest('button[slot="chevron"]')) {
        toggleBranch(row);
        return;
      }
      if (target.closest(interactive)) return;
      if (row) toggleSelection(row);
      else toggleSort(target.closest('th[data-allows-sorting]'));
    }, {signal});

    table.addEventListener('keydown', event => {
      const target = event.target;
      if (event.defaultPrevented || event.isComposing || target.closest?.(selector) !== table
        || target.closest('textarea, select, input:not([type="checkbox"]), [contenteditable]:not([contenteditable="false"]), [role="slider"]')) return;
      const allRows = [...(table.tHead?.rows ?? []), ...rows().filter(row => visible(row) && !disabled(row))];
      const row = target.closest('tr');
      const cell = target.closest('td, th');
      const visibleCells = row => Array.from(row?.cells ?? []).filter(cell => !cell.hidden && getComputedStyle(cell).display !== 'none');
      const isBody = row?.matches(rowSelector);
      const index = allRows.indexOf(row);
      const rtl = table.matches(':dir(rtl)');
      const step = (event.key === 'ArrowRight') !== rtl ? 1 : -1;
      let focus;

      if (event.key === ' ' || event.key === 'Enter') {
        if (target.matches(interactive)) return;
        if (isBody && cell) {
          const action = cell.querySelector(interactive);
          if (action) {
            event.preventDefault();
            if (action === checkbox(row)) action.click();
            else action.focus();
            return;
          }
        }
        if (isBody && event.key === ' ') toggleSelection(row);
        else if (cell?.matches('th[data-allows-sorting]')) toggleSort(cell);
        else return;
        event.preventDefault();
        return;
      }

      if (event.key === 'Escape' && target.matches(interactive) && cell) {
        focus = cell;
      } else if (['ArrowDown', 'ArrowUp'].includes(event.key)) {
        const next = index < 0 ? allRows[0] : allRows[index + (event.key === 'ArrowDown' ? 1 : -1)];
        const candidates = visibleCells(next);
        focus = next && (cell || next.parentElement === table.tHead
          ? candidates.find(candidate => candidate.cellIndex === (cell?.cellIndex ?? 0)) ?? candidates.at(-1) : next);
      } else if (['ArrowLeft', 'ArrowRight'].includes(event.key) && row) {
        if (!cell && isBody && table.hasAttribute('data-tree-column')) {
          const canToggle = step === 1 && row.getAttribute('aria-expanded') === 'false'
            || step === -1 && row.getAttribute('aria-expanded') === 'true';
          if (canToggle) {
            event.preventDefault();
            toggleBranch(row);
            return;
          }
          if (step === -1) focus = allRows.find(item => item.dataset.rowKey === row.dataset.parentKey && item.hasAttribute('data-row-key'));
        }
        const candidates = visibleCells(row);
        focus ??= cell ? candidates[candidates.indexOf(cell) + step] : step === 1 ? candidates[0] : candidates.at(-1);
      } else if (['Home', 'End'].includes(event.key)) {
        const first = event.key === 'Home';
        const boundary = event.ctrlKey || !row ? (first ? allRows[0] : allRows.at(-1)) : row;
        const candidates = visibleCells(boundary);
        focus = first ? candidates[0] : candidates.at(-1);
      } else if (event.key.length === 1 && !event.ctrlKey && !event.metaKey && !event.altKey) {
        const now = Date.now();
        typeahead = (now - lastTypeTime < 500 ? typeahead : '') + event.key.toLocaleLowerCase();
        lastTypeTime = now;
        const candidates = [...allRows.slice(index + 1), ...allRows.slice(0, index + 1)];
        const match = candidates.find(item => item.matches(rowSelector) && (
          item.dataset.textValue ?? (item.querySelector('[role="rowheader"]') ?? item.cells[0])?.textContent ?? ''
        ).trim().toLocaleLowerCase().startsWith(typeahead));
        focus = match && (cell ? (visibleCells(match).find(candidate => candidate.getAttribute('role') === 'rowheader') ?? visibleCells(match)[0]) : match);
      }
      if (focus) {
        event.preventDefault();
        focus.focus();
      }
    }, {signal});

    const scroller = table.closest('[data-slot="table-scroll-container"], [data-slot="table-resizable-container"]');
    const intersection = new IntersectionObserver(entries => {
      for (const entry of entries) {
        if (entry.isIntersecting && !entry.target.hidden) {
          entry.target.dispatchEvent(new CustomEvent('loadmore', {bubbles: true}));
        }
      }
    }, {root: scroller});

    function refresh() {
      syncTree();
      syncSelection();
      rows().forEach(initializeRow);
      const next = new Set(Array.from(table.querySelectorAll(sentinelSelector)).filter(item => item.closest(selector) === table));
      for (const item of sentinels) {
        if (next.has(item)) continue;
        intersection.unobserve(item);
        sentinels.delete(item);
      }
      for (const item of next) {
        if (sentinels.has(item)) continue;
        intersection.observe(item);
        sentinels.add(item);
      }
    }

    const stopResizing = table.querySelector(resizerSelector) ? setupResizing(table, signal) : null;
    const observer = new MutationObserver(records => {
      refresh();
      if (sort && table.dataset.sortMode !== 'manual' && records.some(record =>
        record.type === 'childList' && record.target instanceof HTMLTableSectionElement
        && record.target.parentElement === table)) {
        setSort(sort, false);
      }
    });
    observer.observe(table, {subtree: true, childList: true, attributes: true, attributeFilter: ['hidden', 'aria-disabled']});
    const initialSort = sort;
    refresh();
    if (initialSort) setSort(initialSort, false);
    instances.set(table, () => {
      controller.abort();
      observer.disconnect();
      intersection.disconnect();
      stopResizing?.();
      instances.delete(table);
    });
  }

  function visit(node) {
    if (!(node instanceof Element)) return;
    const reconcile = table => table.isConnected ? connect(table) : instances.get(table)?.();
    if (node.matches(selector)) reconcile(node);
    node.querySelectorAll(selector).forEach(reconcile);
  }

  visit(document.documentElement);
  new MutationObserver(records => {
    for (const {addedNodes, removedNodes} of records) {
      addedNodes.forEach(visit);
      removedNodes.forEach(visit);
    }
  }).observe(document.documentElement, {childList: true, subtree: true});
})();
