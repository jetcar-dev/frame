(() => {
  // HeroUI motion: spring(duration: 0.24s, bounce: 0), sampled every 2ms.
  // Keep the physical response without requiring Motion in consuming apps.
  const expandSpring = 'linear(0,0.0028127,0.0106936,0.0228765,0.0386811,0.057504,0.0788115,0.1021324,0.1270515,0.1532042,0.1802712,0.2079735,0.2360687,0.2643465,0.2926258,0.3207514,0.3485908,0.3760322,0.4029819,0.4293622,0.4551095,0.480173,0.5045128,0.5280985,0.5509084,0.572928,0.5941492,0.6145696,0.6341913,0.6530207,0.6710675,0.6883444,0.7048663,0.7206504,0.7357153,0.750081,0.7637684,0.7767992,0.7891956,0.80098,0.8121752,0.8228038,0.8328882,0.8424508,0.8515136,0.8600981,0.8682256,0.8759165,0.883191,0.8900686,0.8965682,0.902708,0.9085057,0.9139783,0.9191421,0.9240129,0.9286057,0.932935,0.9370146,0.9408578,0.9444772,0.9478849,0.9510923,0.9541106,0.95695,0.9596205,0.9621317,0.9644923,0.966711,0.9687958,0.9707544,0.972594,0.9743216,0.9759436,0.9774661,0.9788951,0.9802361,0.9814941,0.9826743,0.9837811,0.984819,0.9857922,0.9867044,0.9875595,0.9883608,0.9891117,0.9898152,0.9904742,0.9910915,0.9916696,0.9922109,0.9927177,0.9931922,0.9936364,0.9940521,0.9944411,0.9948051,0.9951457,0.9954644,0.9957624,0.9960412,0.996302,0.9965458,0.9967738,0.996987,0.9971863,0.9973726,0.9975467,0.9977095,0.9978616,0.9980037,0.9981365,0.9982606,0.9983766,0.9984849,0.998586,0.9986805,0.9987688,0.9988512,0.9989281,1)';
  const slot = name => `[data-slot="file-tree${name ? `-${name}` : ''}"]`;
  const rootSelector = slot();
  const rowSelector = slot('item');
  const nodeSelector = slot('node');
  const groupSelector = slot('children');
  const direct = (parent, selector) => parent.querySelector(`:scope > ${selector}`);
  const rowsIn = parent => [...parent.children].filter(node => node.matches(nodeSelector)).map(node => direct(node, rowSelector));
  const groupOf = row => direct(row.parentElement, groupSelector);
  const parentOf = row => row?.parentElement?.parentElement?.matches(groupSelector)
    ? direct(row.parentElement.parentElement.parentElement, rowSelector) : null;
  const isDisabled = row => row.getAttribute('aria-disabled') === 'true';
  const isExpanded = row => row?.getAttribute('aria-expanded') === 'true';
  const showExpanded = (row, expanded) => {
    row.setAttribute('aria-expanded', String(expanded));
    row.toggleAttribute('data-expanded', expanded);
    if (expanded) row.dataset.expanded = 'true';
  };
  const keyOf = row => row.dataset.key;
  const labelOf = row => row.querySelector(slot('label')).textContent.trim();
  const readKeys = (root, name) => {
    try {
      const keys = JSON.parse(root.dataset[name] ?? '[]');
      return keys === 'all' ? keys : new Set(Array.isArray(keys) ? keys.map(String) : []);
    } catch { return new Set(); }
  };
  const initialized = new WeakSet();

  function initialize(root) {
    if (initialized.has(root)) return;
    initialized.add(root);

    const mode = root.dataset.selectionMode;
    const defaultExpanded = readKeys(root, 'defaultExpandedKeys');
    const defaultSelected = readKeys(root, 'defaultSelectedKeys');
    const canDrag = root.dataset.draggable === 'true';
    const motion = matchMedia('(prefers-reduced-motion: reduce)');
    const knownRows = new WeakSet();
    const emptyExpandedRows = new WeakSet();
    const animations = new WeakMap();
    const selected = new Set();
    let rows = [];
    let active;
    let dragSource;
    let draggedRows = [];
    let dragStartFrame = 0;
    let expandTimer;
    let pointerPosition;
    let boundary;
    let dropTarget;
    let keyboardDrag = false;
    let prefix = '';
    let lastKey = 0;

    const visible = () => rows.filter(row => {
      for (let ancestor = parentOf(row); ancestor; ancestor = parentOf(ancestor)) {
        if (!isExpanded(ancestor)) return false;
      }
      return true;
    });
    const enabled = () => visible().filter(row => !isDisabled(row));
    const rowFrom = target => {
      const row = target.closest?.(rowSelector);
      return row?.closest(rootSelector) === root ? row : null;
    };

    function activate(row, focus = false) {
      active = row;
      root.tabIndex = row ? -1 : 0;
      for (const item of rows) item.tabIndex = item === row ? 0 : -1;
      if (focus) (row ?? root).focus();
    }

    function renderSelection() {
      const visibleRows = visible();
      for (const row of rows) {
        const checked = selected.has(keyOf(row));
        if (mode !== 'none') row.setAttribute('aria-selected', String(checked));
        if (mode === 'multiple') {
          const checkbox = row.querySelector(slot('checkbox') + ' input');
          if (checkbox) checkbox.checked = checked;
        }
        if (checked) row.dataset.selected = 'true';
        else delete row.dataset.selected;
        delete row.dataset.selectedBefore;
        delete row.dataset.selectedAfter;
      }
      for (let index = 1; index < visibleRows.length; index++) {
        const before = visibleRows[index - 1];
        const after = visibleRows[index];
        if (before.closest(slot('section')) === after.closest(slot('section'))
          && selected.has(keyOf(before)) && selected.has(keyOf(after))) {
          before.dataset.selectedAfter = 'true';
          after.dataset.selectedBefore = 'true';
        }
      }
    }

    function setSelection(keys, notify = false) {
      if (mode === 'none') return;
      const previous = [...selected];
      const available = new Set(rows.filter(row => !isDisabled(row)).map(keyOf));
      selected.clear();
      for (const key of keys) {
        if (!available.has(String(key))) continue;
        selected.add(String(key));
        if (mode === 'single') break;
      }
      renderSelection();
      if (notify && (previous.length !== selected.size || previous.some(key => !selected.has(key)))) {
        root.dispatchEvent(new Event('change', {bubbles: true}));
      }
    }

    function toggleSelection(row) {
      const key = keyOf(row);
      const next = new Set(mode === 'single' ? [] : selected);
      if (selected.has(key)) next.delete(key);
      else next.add(key);
      setSelection(next, true);
    }

    function setExpanded(row, expanded, notify = false, animate = true) {
      const group = groupOf(row);
      if (!group.querySelector(`:scope > ${nodeSelector}`) || isExpanded(row) === expanded) return;
      const previous = animations.get(group);
      const startHeight = group.hidden ? 0 : group.getBoundingClientRect().height;
      const startOpacity = previous ? Number(getComputedStyle(group).opacity) : Number(!expanded);
      previous?.height.cancel();
      previous?.opacity.cancel();
      animations.delete(group);
      showExpanded(row, expanded);

      if (!expanded && group.contains(active)) activate(row, group.contains(document.activeElement));
      group.inert = !expanded;
      if (expanded) group.hidden = false;
      if (!animate || motion.matches || root.dataset.reduceMotion === 'true') {
        group.hidden = !expanded;
      } else {
        const targetHeight = expanded ? group.getBoundingClientRect().height : 0;
        const height = group.animate([
          {height: startHeight + 'px', overflow: 'hidden'},
          {height: targetHeight + 'px', overflow: 'hidden'},
        ], expanded
          ? {duration: 240, easing: expandSpring}
          : {duration: 180, easing: 'cubic-bezier(0.4, 0, 1, 1)'});
        const opacity = group.animate([{opacity: startOpacity}, {opacity: Number(expanded)}], expanded
          ? {duration: 220, easing: 'cubic-bezier(0.16, 1, 0.3, 1)', fill: 'both'}
          : {duration: 100, easing: 'cubic-bezier(0.23, 1, 0.32, 1)', fill: 'both'});
        animations.set(group, {height, opacity});
        height.onfinish = () => {
          group.hidden = !isExpanded(row);
          opacity.cancel();
          animations.delete(group);
        };
      }
      if (animate) renderSelection();
      if (notify) root.dispatchEvent(new CustomEvent('jds:file-tree-expand', {
        bubbles: true, detail: {key: keyOf(row), expanded},
      }));
    }

    function refresh() {
      const previous = new Set(selected);
      const nextRows = new Set();
      const assign = (container, level) => {
        const siblings = rowsIn(container);
        siblings.forEach((row, index) => {
          const group = groupOf(row);
          const children = rowsIn(group);
          const isNew = !knownRows.has(row);
          nextRows.add(row);
          row.style.setProperty('--jds-file-tree-level', level - 1);
          row.setAttribute('aria-level', level);
          row.setAttribute('aria-posinset', index + 1);
          row.setAttribute('aria-setsize', siblings.length);
          const chevron = row.querySelector(slot('chevron'));
          chevron.hidden = !children.length;
          if (children.length) {
            const wasExpanded = emptyExpandedRows.delete(row);
            const expanded = isExpanded(row) || wasExpanded || (isNew && (defaultExpanded === 'all' || defaultExpanded.has(keyOf(row))));
            showExpanded(row, expanded);
            group.inert = !expanded;
            if (!animations.has(group)) group.hidden = !expanded;
          } else {
            if (isExpanded(row)) emptyExpandedRows.add(row);
            row.removeAttribute('aria-expanded');
            delete row.dataset.expanded;
            group.inert = group.hidden = true;
          }
          if (canDrag) row.draggable = !isDisabled(row);
          if (isNew && defaultSelected.has(keyOf(row))) previous.add(keyOf(row));
          knownRows.add(row);
          assign(group, level + 1);
        });
      };
      // Walk sections and ungrouped siblings in display order.
      assign(root, 1);
      for (const section of root.querySelectorAll(`:scope > ${slot('section')}`)) assign(section, 1);
      rows = Array.from(root.querySelectorAll(rowSelector)).filter(row => nextRows.has(row));
      const empty = direct(root, slot('empty'));
      empty.hidden = rows.length > 0;
      root.toggleAttribute('data-empty', !rows.length);
      setSelection(previous);
      const available = enabled();
      if (!available.includes(active)) activate(available.find(row => selected.has(keyOf(row))) ?? available[0]);
    }

    const isDescendant = (row, ancestor) => ancestor.parentElement.contains(row);
    const defaultDropSide = row => row.dataset.folder === 'true' || row.hasAttribute('aria-expanded') ? 'on' : 'after';
    const canDrop = (row, sources = draggedRows) => row && !isDisabled(row) && sources.every(source => !isDescendant(row, source));
    function clearDrop() {
      clearTimeout(expandTimer);
      if (dropTarget) delete dropTarget.row.dataset.dropTarget;
      dropTarget = undefined;
    }
    function showDrop(row, position, pointerMoved = false) {
      const changed = dropTarget?.row !== row || dropTarget.position !== position;
      if (changed) {
        clearDrop();
        dropTarget = {row, position};
        row.dataset.dropTarget = position;
      }
      if (!changed && !pointerMoved) return;
      clearTimeout(expandTimer);
      if (!keyboardDrag && position === 'on' && row.getAttribute('aria-expanded') === 'false') {
        expandTimer = setTimeout(() => setExpanded(row, true, true), 800);
      }
    }

    function edgeTargets(row, position, visibleRows) {
      if (position === 'before') {
        const previous = visibleRows[visibleRows.indexOf(row) - 1];
        if (canDrop(previous)) return edgeTargets(previous, 'after', visibleRows);
        return canDrop(row) ? [{row, position}] : [];
      }

      if (isExpanded(row)) {
        const first = rowsIn(groupOf(row))[0];
        return canDrop(first) ? [{row: first, position: 'before'}] : [];
      }

      const targets = [{row, position}];
      for (let current = row, parent = parentOf(current); parent; parent = parentOf(current)) {
        if (rowsIn(groupOf(parent)).at(-1) !== current) break;
        targets.push({row: parent, position});
        current = parent;
      }
      return targets.filter(target => canDrop(target.row));
    }

    function resolvePointerTarget(event) {
      const {clientX: x, clientY: y} = event;
      const pointer = pointerPosition ??= {x, y};
      const dx = x - pointer.x;
      const dy = y - pointer.y;
      if (Math.abs(dx) > 10) {
        pointer.x = x;
        pointer.horizontal = Math.sign(dx);
      }
      if (Math.abs(dy) > 5) {
        pointer.y = y;
        pointer.vertical = Math.sign(dy);
      }

      const visibleRows = visible();
      let row = rowFrom(event.target);
      if (!row) row = visibleRows.find(item => y < item.getBoundingClientRect().bottom) ?? visibleRows.at(-1);
      if (!row) return;
      const {top, bottom} = row.getBoundingClientRect();
      const position = y <= top + 5 ? 'before' : y >= bottom - 5 ? 'after' : 'on';
      const targets = position === 'on'
        ? (canDrop(row) ? [{row, position}] : [])
        : edgeTargets(row, position, visibleRows);
      if (targets.length <= 1) {
        boundary = undefined;
        return targets[0];
      }

      // A seam after a folder's final child can belong to the child or to an ancestor.
      const parent = parentOf(targets[0].row);
      const last = targets.length - 1;
      if (boundary?.parent !== parent) boundary = {parent, index: pointer.vertical < 0 ? last : 0, x, y};
      if (Math.abs(y - boundary.y) > 5 && pointer.vertical) {
        if (pointer.vertical > 0 && boundary.index === 0) boundary.index = last;
        else if (pointer.vertical < 0 && boundary.index === last) boundary.index = 0;
        pointer.horizontal = 0;
      }
      if (Math.abs(x - boundary.x) > 10 && pointer.horizontal) {
        const direction = getComputedStyle(root).direction === 'rtl' ? 1 : -1;
        const index = Math.max(0, Math.min(last, boundary.index + direction * pointer.horizontal));
        if (index !== boundary.index) boundary.x = x;
        boundary.index = index;
        pointer.vertical = 0;
      }
      return targets[Math.min(boundary.index, last)];
    }
    function announce(message) {
      const status = direct(root, '.jds-file-tree__announcer')?.querySelector(slot('announcer'));
      if (status) status.textContent = message;
    }
    function endDrag() {
      cancelAnimationFrame(dragStartFrame);
      for (const row of draggedRows) delete row.dataset.dragging;
      dragSource = undefined;
      draggedRows = [];
      pointerPosition = boundary = undefined;
      keyboardDrag = false;
      clearDrop();
    }
    function startDrag(source, keyboard = false) {
      endDrag();
      dragSource = source;
      let selection = [source];
      if (mode === 'multiple' && selected.has(keyOf(source))) {
        const rowsByKey = new Map(rows.filter(row => !isDisabled(row)).map(row => [keyOf(row), row]));
        selection = [...selected].map(key => rowsByKey.get(key)).filter(Boolean);
      }
      const chosen = new Set(selection);
      draggedRows = selection.filter(row => {
        for (let parent = parentOf(row); parent; parent = parentOf(parent)) {
          if (chosen.has(parent)) return false;
        }
        return true;
      });
      keyboardDrag = keyboard;
      const dimRows = () => {
        for (const row of draggedRows) row.dataset.dragging = 'true';
      };
      if (keyboard) dimRows();
      else dragStartFrame = requestAnimationFrame(dimRows);
    }

    function move(sources, target, position, source = sources[0], reveal = true) {
      if (!canDrag || !sources.length || !canDrop(target, sources) || sources.some(isDisabled)
        || !['before', 'after', 'on'].includes(position)) return false;
      if (position !== 'on' && sources.length > 1) {
        const moving = new Set(sources);
        sources = rows.filter(row => moving.has(row));
      }
      for (const row of sources) {
        const event = new CustomEvent('jds:file-tree-move', {
          bubbles: true, cancelable: true, detail: {key: keyOf(row), targetKey: keyOf(target), dropPosition: position},
        });
        if (!root.dispatchEvent(event)) return false;
      }
      const nodes = document.createDocumentFragment();
      nodes.append(...sources.map(row => row.parentElement));
      if (position === 'on') {
        groupOf(target).append(nodes);
        if (reveal) setExpanded(target, true, true);
      } else target.parentElement[position](nodes);
      refresh();
      activate(visible().includes(source) ? source : target, true);
      announce(sources.length === 1 ? `${labelOf(sources[0])} 이동 완료` : `${sources.length}개 항목 이동 완료`);
      return true;
    }

    Object.defineProperties(root, {
      selectedKeys: {
        get: () => [...selected],
        set: keys => setSelection(Array.isArray(keys) || keys instanceof Set ? keys : []),
      },
      expandedKeys: {
        get: () => rows.filter(isExpanded).map(keyOf),
        set: keys => {
          const next = new Set(Array.isArray(keys) || keys instanceof Set ? [...keys].map(String) : []);
          for (const row of rows) {
            const expanded = next.has(keyOf(row));
            if (!expanded) emptyExpandedRows.delete(row);
            setExpanded(row, expanded, false, false);
          }
          renderSelection();
          const available = enabled();
          if (!available.includes(active)) activate(available[0]);
        },
      },
      moveItem: {value: (key, target, position = 'on') => {
        const source = rows.find(row => keyOf(row) === String(key));
        return !!source && move([source], rows.find(row => keyOf(row) === String(target)), position);
      }},
    });

    root.addEventListener('focusin', event => {
      const row = rowFrom(event.target);
      if (row && !isDisabled(row)) activate(row);
    });
    root.addEventListener('click', event => {
      const row = rowFrom(event.target);
      if (!row || isDisabled(row) || event.defaultPrevented) return;
      if (event.target.closest(slot('chevron'))) {
        activate(row, true);
        setExpanded(row, !isExpanded(row), true);
      } else if (!event.target.closest('a, button, input, textarea, select, [contenteditable], ' + slot('drag-handle'))) {
        activate(row, true);
        if (mode !== 'none') toggleSelection(row);
        else setExpanded(row, !isExpanded(row), true);
      }
    });
    root.addEventListener('keydown', event => {
      const row = rowFrom(event.target);
      if (event.defaultPrevented || event.isComposing || event.altKey || (event.target !== root && event.target !== row)) return;
      if (canDrag && row && !isDisabled(row) && (event.ctrlKey || event.metaKey) && event.shiftKey && event.key.toLowerCase() === 'm') {
        event.preventDefault();
        startDrag(row, true);
        announce('이동할 위치를 방향키로 선택하고 Enter를 누르세요. Escape로 취소할 수 있습니다.');
        return;
      }
      if (keyboardDrag && (event.key === 'Escape' || event.key === 'Enter')) {
        event.preventDefault();
        const source = dragSource;
        const sources = draggedRows;
        const target = dropTarget;
        endDrag();
        if (event.key === 'Enter' && target && move(sources, target.row, target.position, source)) return;
        activate(source, true);
        announce('이동을 취소했습니다.');
        return;
      }
      if (event.ctrlKey || event.metaKey) return;
      const available = enabled();
      const index = available.indexOf(row);
      const rtl = getComputedStyle(root).direction === 'rtl';
      const expandKey = rtl ? 'ArrowLeft' : 'ArrowRight';
      const collapseKey = rtl ? 'ArrowRight' : 'ArrowLeft';
      let next;
      switch (event.key) {
        case 'ArrowDown': next = available[index + 1]; break;
        case 'ArrowUp': next = index < 0 ? available.at(-1) : available[index - 1]; break;
        case 'Home': next = available[0]; break;
        case 'End': next = available.at(-1); break;
        case expandKey:
        case collapseKey:
          if (!row || isDisabled(row)) return;
          if (keyboardDrag) {
            if (canDrop(row)) showDrop(row, event.key === expandKey ? defaultDropSide(row) : 'before');
          } else if (event.key === expandKey) {
            if (isExpanded(row)) next = rowsIn(groupOf(row)).find(child => !isDisabled(child));
            else setExpanded(row, true, true);
          } else if (isExpanded(row)) setExpanded(row, false, true);
          else {
            next = parentOf(row);
            while (next && isDisabled(next)) next = parentOf(next);
          }
          break;
        case ' ':
        case 'Enter':
          if (!row || isDisabled(row)) return;
          if (!keyboardDrag) {
            if (mode === 'none') setExpanded(row, !isExpanded(row), true);
            else toggleSelection(row);
          }
          break;
        default: {
          if (event.key.length !== 1 || keyboardDrag) return;
          const letter = event.key.toLocaleLowerCase();
          prefix = event.timeStamp - lastKey < 500 ? prefix + letter : letter;
          lastKey = event.timeStamp;
          const query = [...prefix].every(value => value === letter) ? letter : prefix;
          next = [...available.slice(index + 1), ...available.slice(0, index + 1)]
            .find(item => labelOf(item).toLocaleLowerCase().startsWith(query));
          if (!next) return;
        }
      }
      event.preventDefault();
      if (next) {
        if (keyboardDrag) {
          if (canDrop(next)) showDrop(next, defaultDropSide(next));
          else clearDrop();
        }
        activate(next, true);
      }
    });

    if (canDrag) {
      root.addEventListener('focusout', event => {
        if (keyboardDrag && !root.contains(event.relatedTarget)) endDrag();
      });
      root.addEventListener('dragstart', event => {
        const row = rowFrom(event.target);
        if (!row || row !== event.target || isDisabled(row) || !event.dataTransfer) return;
        startDrag(row);
        event.dataTransfer.effectAllowed = 'move';
        event.dataTransfer.setData('text/plain', draggedRows.map(labelOf).join('\n'));
      });
      root.addEventListener('dragenter', event => {
        // Expanding a branch can change the hit element under a stationary pointer.
        if (!dragSource || keyboardDrag || !dropTarget || event.target.closest(rootSelector) !== root) return;
        event.preventDefault();
        if (event.dataTransfer) event.dataTransfer.dropEffect = 'move';
      });
      root.addEventListener('dragover', event => {
        if (!dragSource || keyboardDrag || event.target.closest(rootSelector) !== root) return;
        const previous = pointerPosition?.previous;
        const target = resolvePointerTarget(event);
        if (pointerPosition) pointerPosition.previous = {x: event.clientX, y: event.clientY};
        if (!target) {
          clearDrop();
          return;
        }
        event.preventDefault();
        if (event.dataTransfer) event.dataTransfer.dropEffect = 'move';
        showDrop(target.row, target.position, previous?.x !== event.clientX || previous?.y !== event.clientY);
      });
      root.addEventListener('dragleave', event => {
        const {left, right, top, bottom} = root.getBoundingClientRect();
        if (!root.contains(event.relatedTarget) && (event.clientX < left || event.clientX > right
          || event.clientY < top || event.clientY > bottom)) {
          boundary = undefined;
          clearDrop();
        }
      });
      root.addEventListener('drop', event => {
        if (!dragSource || keyboardDrag || !dropTarget || event.target.closest(rootSelector) !== root) return;
        event.preventDefault();
        const source = dragSource;
        const sources = draggedRows;
        const target = dropTarget;
        endDrag();
        move(sources, target.row, target.position, source, false);
      });
      root.addEventListener('dragend', endDrag);
    }

    refresh();
    new MutationObserver(records => {
      if (records.some(record => [rootSelector, groupSelector, slot('section')].some(selector => record.target.matches?.(selector)))) refresh();
    }).observe(root, {childList: true, subtree: true});
  }

  function connect(node) {
    if (!(node instanceof Element)) return;
    if (node.matches(rootSelector)) initialize(node);
    node.querySelectorAll(rootSelector).forEach(initialize);
  }
  connect(document.documentElement);
  new MutationObserver(records => {
    for (const record of records) record.addedNodes.forEach(connect);
  }).observe(document.documentElement, {childList: true, subtree: true});
})();
