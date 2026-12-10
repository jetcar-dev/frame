;(() => {
  const rootSelector = '[data-slot="kanban"]';
  const listSelector = '[data-slot="kanban-card-list"]';
  const columnSelector = '[data-slot="kanban-column"]';
  const cardSelector = '[data-slot="kanban-card"]';
  const contentSelector = '[data-slot="kanban-card-content"]';
  const handleSelector = '[data-slot="kanban-drag-handle"]';
  const controlSelector = 'a, button, input, select, textarea, summary, label, [contenteditable], [tabindex], [role="button"], [role="link"]';
  // A 350 ms layout spring with a bounce of .15, sampled at 10 ms intervals.
  const layoutSpring = 'linear(0, .02677, .09301, .18182, .28099, .38198, .47911, .56886, .64928, .71955, .77966, .8301, .87167, .90534, .93216, .95314, .96924, .98133, .9902, .9965, 1.00081, 1.00359, 1.00524, 1.00605, 1.00629, 1.00613, 1.00571, 1.00516, 1.00453, 1.0039, 1.00329, 1.00272, 1.00221, 1.00177, 1.00139, 1)';
  const mounted = new WeakMap();

  function mount(root) {
    if (mounted.has(root)) return;
    const viewport = root.querySelector(':scope > .jds-kanban__viewport');
    const board = viewport?.querySelector(':scope > [data-slot="kanban-board"]');
    const status = root.querySelector(':scope > [data-kanban-status]');
    if (!board || !status) return;
    const abort = new AbortController();
    const listen = (type, callback) => root.addEventListener(type, callback, {signal: abort.signal});
    const indicator = document.createElement('li');
    indicator.className = 'jds-kanban__drop-indicator';
    indicator.dataset.slot = 'kanban-drop-indicator';
    indicator.dataset.dropTarget = 'true';
    indicator.setAttribute('aria-hidden', 'true');
    const lists = () => [...board.querySelectorAll(listSelector)].filter(list => list.closest(rootSelector) === root);
    const cards = list => [...list.children].filter(card => card.matches(cardSelector));
    const destinationCards = (list, current = drag?.card) => cards(list).filter(card => card !== current);
    const columnKey = list => list.closest(columnSelector)?.dataset.columnKey;
    const title = list => {
      const column = list.closest(columnSelector);
      return column?.querySelector('[data-slot="kanban-column-title"]')?.textContent.trim() || column?.getAttribute('aria-label') || columnKey(list);
    };
    let drag = null;
    let frame = 0;
    const animations = new WeakMap();
    const reduceMotion = () => !!root.closest('[data-reduce-motion="true"]')
      || matchMedia('(prefers-reduced-motion: reduce)').matches;

    function animateMove(from, to, update, remountedCard = null) {
      if (reduceMotion()) {
        update();
        return;
      }
      const siblings = new Set([...cards(from), ...cards(to)]);
      const remountedContent = remountedCard?.querySelector(`:scope > ${contentSelector}`);
      animations.get(remountedContent)?.cancel();
      const contents = [...siblings].filter(item => item !== remountedCard)
        .map(item => item.querySelector(`:scope > ${contentSelector}`)).filter(Boolean);
      const before = contents.map(item => [item, item.getBoundingClientRect()]);
      contents.forEach(item => animations.get(item)?.cancel());
      update();
      for (const [item, first] of before) {
        const last = item.getBoundingClientRect();
        const x = first.left - last.left;
        const y = first.top - last.top;
        if (Math.abs(x) < 1 && Math.abs(y) < 1) continue;
        animations.set(item, item.animate(
          [{translate: `${x}px ${y}px`}, {translate: '0 0'}],
          {duration: 350, easing: layoutSpring},
        ));
      }
    }

    function syncCounts() {
      for (const list of lists()) {
        const count = list.closest(columnSelector)?.querySelector('[data-slot="kanban-column-count"]');
        const items = cards(list);
        for (const card of items) {
          if (!card.hasAttribute('draggable') && ownHandle(card.querySelector(handleSelector))) card.draggable = true;
        }
        const value = String(items.length);
        if (count && count.textContent !== value) count.textContent = value;
      }
    }

    function move(card, list, index, beforeMove = null) {
      const previous = card.parentElement;
      if (previous === list && cards(previous).indexOf(card) === index) {
        beforeMove?.();
        return false;
      }
      animateMove(previous, list, () => {
        beforeMove?.();
        list.insertBefore(card, destinationCards(list, card)[index] ?? null);
      }, beforeMove && previous !== list ? card : null);
      syncCounts();
      const detail = {
        cardKey: card.dataset.cardKey, fromColumnKey: columnKey(previous), toColumnKey: columnKey(list), index,
      };
      root.dispatchEvent(new CustomEvent('move', {bubbles: true, detail: {...detail}}));
      root.dispatchEvent(new CustomEvent('jds:kanban-move', {bubbles: true, detail}));
      return true;
    }

    function clearTarget() {
      const list = drag.list;
      if (!list) return;
      delete list.dataset.dropTarget;
      animateMove(list, list, () => indicator.remove());
      drag.list = null;
      drag.before = null;
    }

    function show(list, index, before = destinationCards(list)[index] ?? null, reveal = false) {
      if (drag.list === list && drag.before === before) return;
      const previous = drag.list ?? list;
      if (previous !== list) delete previous.dataset.dropTarget;
      drag.list = list;
      drag.index = index;
      drag.before = before;
      list.dataset.dropTarget = 'true';
      animateMove(previous, list, () => {
        if (cards(list).length) list.insertBefore(indicator, before);
        else indicator.remove();
      });
      if (reveal) (indicator.isConnected ? indicator : list).scrollIntoView({block: 'nearest', inline: 'nearest'});
      status.textContent = `${title(list)}, ${index + 1}번째 위치`;
    }

    function start(handle, coordinates = null) {
      const card = handle.closest(cardSelector);
      const list = card?.parentElement;
      if (!list?.matches(listSelector) || !lists().includes(list)) return false;
      const rect = card.getBoundingClientRect();
      drag = {card, handle, coordinates, list: null, before: null, index: cards(list).indexOf(card)};
      handle.setAttribute('aria-pressed', 'true');
      indicator.style.setProperty('--jds-kanban-drop-height', `${rect.height}px`);
      if (coordinates) {
        root.dataset.pointerDragging = '';
      }
      if (coordinates?.native) {
        // Let the browser capture the idle card for its native drag image.
        requestAnimationFrame(() => {
          if (drag?.card === card) card.dataset.dragging = 'true';
        });
      } else {
        card.dataset.dragging = 'true';
      }
      if (coordinates && !coordinates.native) {
        const preview = card.cloneNode(true);
        preview.removeAttribute('id');
        preview.querySelectorAll('[id]').forEach(element => element.removeAttribute('id'));
        preview.querySelectorAll(handleSelector).forEach(element => element.remove());
        preview.inert = true;
        preview.draggable = false;
        preview.removeAttribute('data-dragging');
        delete preview.dataset.slot;
        preview.dataset.pointerPreview = '';
        preview.style.width = `${rect.width}px`;
        drag.preview = {element: preview, x: coordinates.originX - rect.left, y: coordinates.originY - rect.top};
        root.append(preview);
      }
      if (!coordinates) {
        show(list, drag.index, card);
        status.textContent = `${title(list)}, ${drag.index + 1}번째 위치. 방향키로 이동하고 Enter로 놓거나 Escape로 취소하세요.`;
      }
      return true;
    }

    function finish(commit, restoreFocus = true) {
      if (!drag) return;
      const {card, handle, coordinates, list, index, preview} = drag;
      drag = null;
      preview?.element.remove();
      delete root.dataset.pointerDragging;
      if (frame) cancelAnimationFrame(frame);
      frame = 0;
      if (coordinates?.capture?.hasPointerCapture(coordinates.id)) coordinates.capture.releasePointerCapture(coordinates.id);
      delete card.dataset.dragging;
      handle.setAttribute('aria-pressed', 'false');
      if (commit && list?.isConnected && card.isConnected) {
        move(card, list, index, () => indicator.remove());
        status.textContent = `${title(list)}, ${index + 1}번째 위치에 놓았습니다.`;
      } else {
        if (list?.isConnected) animateMove(list, list, () => indicator.remove());
        else indicator.remove();
        status.textContent = '카드 이동을 취소했습니다.';
      }
      delete list?.dataset.dropTarget;
      if (restoreFocus && !coordinates && handle.isConnected) handle.focus({preventScroll: true});
    }

    function listAt(x, y) {
      const target = document.elementFromPoint(x, y);
      if (target?.closest(rootSelector) !== root) return null;
      return target.closest(listSelector)
        ?? target.closest('.jds-kanban__scroll-shadow')?.querySelector(listSelector)
        ?? null;
    }

    function placePointer(x, y) {
      if (drag.preview) {
        const preview = drag.preview;
        preview.element.style.translate = `${x - preview.x}px ${y - preview.y}px`;
      }
      const list = listAt(x, y);
      if (!list) {
        clearTarget();
        return null;
      }
      const target = document.elementFromPoint(x, y);
      if (target === indicator) return list;
      const all = cards(list);
      const anchor = all.findIndex(card => {
        const rect = card.getBoundingClientRect();
        return y < rect.top + rect.height / 2;
      });
      const offset = anchor < 0 ? all.length : anchor;
      const origin = all.indexOf(drag.card);
      const index = origin >= 0 && origin < offset ? offset - 1 : offset;
      show(list, index, all[offset] ?? null);
      return list;
    }

    function followPointer() {
      if (!drag?.coordinates) return;
      const {x, y, native} = drag.coordinates;
      const rect = viewport.getBoundingClientRect();
      if (y >= rect.top && y <= rect.bottom && x >= rect.left && x <= rect.right) {
        const left = viewport.scrollLeft;
        if (x < rect.left + 28) viewport.scrollBy(-10, 0);
        else if (x > rect.right - 28) viewport.scrollBy(10, 0);

        // Native desktop dragging already scrolls the column in the browser.
        const list = native ? null : listAt(x, y);
        const scroller = list?.closest('.jds-kanban__scroll-shadow') ?? list;
        const top = scroller?.scrollTop;
        if (scroller) {
          const listRect = scroller.getBoundingClientRect();
          if (y < listRect.top + 24) scroller.scrollBy(0, -8);
          else if (y > listRect.bottom - 24) scroller.scrollBy(0, 8);
        }
        if (left !== viewport.scrollLeft || top !== scroller?.scrollTop) placePointer(x, y);
      }
      frame = requestAnimationFrame(followPointer);
    }

    let pending = null;
    const ownHandle = target => {
      const handle = target?.closest?.(handleSelector);
      return handle?.closest(rootSelector) === root && !handle.disabled
        && !handle.closest('[aria-disabled="true"]') ? handle : null;
    };
    listen('pointerdown', event => {
      const target = event.target;
      const card = target.closest?.(cardSelector);
      const control = target.closest?.(controlSelector);
      const onControl = control && control !== card && card?.contains(control);
      const handle = ownHandle(target) ?? (event.pointerType === 'mouse' && !onControl
        ? ownHandle(card?.querySelector(handleSelector)) : null);
      if (!handle || drag || pending || event.button !== 0 || !event.isPrimary) return;
      const native = event.pointerType === 'mouse' && card.draggable;
      const capture = native ? null : (ownHandle(target) ?? card);
      pending = {handle, capture, native, id: event.pointerId, x: event.clientX, y: event.clientY};
      capture?.setPointerCapture(event.pointerId);
    });
    listen('dragstart', event => {
      const card = event.target.closest?.(cardSelector);
      if (card?.closest(rootSelector) !== root) return;
      const handle = ownHandle(pending?.handle);
      if (pending?.native && handle?.closest(cardSelector) === card && event.dataTransfer) {
        pending = null;
        const {clientX: x, clientY: y} = event;
        event.dataTransfer.clearData();
        event.dataTransfer.effectAllowed = 'move';
        event.dataTransfer.setData('text/plain', card.dataset.cardKey);
        if (event.target !== card) {
          const rect = card.getBoundingClientRect();
          event.dataTransfer.setDragImage(card, x - rect.left, y - rect.top);
        }
        if (start(handle, {native: true, x, y})) followPointer();
      } else if (event.target === card || pending?.capture?.contains(event.target)) {
        event.preventDefault();
      }
    });
    function trackNativeDrag(event) {
      if (!drag?.coordinates?.native) return;
      const {clientX: x, clientY: y} = event;
      Object.assign(drag.coordinates, {x, y});
      if (!placePointer(x, y)) return;
      event.preventDefault();
      event.dataTransfer.dropEffect = 'move';
    }
    for (const type of ['dragenter', 'dragover']) {
      document.addEventListener(type, trackNativeDrag, {signal: abort.signal});
    }
    root.addEventListener('scroll', event => {
      if (!drag?.coordinates?.native || event.target === viewport) return;
      const {x, y} = drag.coordinates;
      placePointer(x, y);
    }, {capture: true, signal: abort.signal});
    document.addEventListener('dragleave', event => {
      if (!drag?.coordinates?.native || event.relatedTarget || listAt(event.clientX, event.clientY)) return;
      Object.assign(drag.coordinates, {x: event.clientX, y: event.clientY});
      clearTarget();
    }, {signal: abort.signal});
    listen('drop', event => {
      if (!drag?.coordinates?.native || !placePointer(event.clientX, event.clientY)) return;
      event.preventDefault();
      finish(true);
    });
    listen('dragend', () => {
      if (drag?.coordinates?.native) finish(false);
    });
    listen('pointermove', event => {
      if (pending?.capture && pending.id === event.pointerId && Math.hypot(event.clientX - pending.x, event.clientY - pending.y) >= 5) {
        const {handle, capture, id, x: originX, y: originY} = pending;
        pending = null;
        if (start(handle, {id, capture, x: event.clientX, y: event.clientY, originX, originY})) followPointer();
      }
      if (drag?.coordinates?.id !== event.pointerId) return;
      drag.coordinates.x = event.clientX;
      drag.coordinates.y = event.clientY;
      placePointer(event.clientX, event.clientY);
    });
    for (const type of ['pointerup', 'pointercancel', 'lostpointercapture']) {
      listen(type, event => {
        if (pending?.id === event.pointerId) pending = null;
        if (drag?.coordinates?.id !== event.pointerId) return;
        const canDrop = type === 'pointerup' && !!placePointer(event.clientX, event.clientY);
        finish(canDrop);
      });
    }
    listen('click', event => {
      const handle = ownHandle(event.target);
      if (!handle || event.detail !== 0 || drag?.coordinates) return;
      if (drag?.handle === handle) finish(true);
      else if (!drag) start(handle);
    });
    document.addEventListener('keydown', event => {
      if (event.key === 'Escape' && drag) {
        event.preventDefault();
        event.stopPropagation();
        finish(false);
        return;
      }
      if (!drag || drag.coordinates || ownHandle(event.target) !== drag.handle || event.altKey || event.metaKey || event.ctrlKey) return;
      let {list, index} = drag;
      if (event.key === 'ArrowUp') index--;
      else if (event.key === 'ArrowDown') index++;
      else if (event.key === 'Home') index = 0;
      else if (event.key === 'End') index = destinationCards(list).length;
      else if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
        const options = lists();
        const rtl = getComputedStyle(board).direction === 'rtl';
        const offset = (event.key === 'ArrowRight' ? 1 : -1) * (rtl ? -1 : 1);
        list = options[options.indexOf(list) + offset] ?? list;
      } else return;
      event.preventDefault();
      const position = Math.max(0, Math.min(index, destinationCards(list).length));
      show(list, position, destinationCards(list)[position] ?? null, true);
    }, {signal: abort.signal});
    listen('focusout', event => {
      if (drag && !drag.coordinates && event.target === drag.handle) finish(false, false);
    });
    root.moveCard = (key, target, index) => {
      const columns = lists();
      const list = columns.find(list => columnKey(list) === String(target));
      const card = columns.flatMap(cards).find(card => card.dataset.cardKey === String(key));
      if (card?.matches('[aria-disabled="true"]')) return false;
      if (list && index === undefined) index = destinationCards(list, card).length;
      if (!card || !list || drag || !Number.isInteger(index) || index < 0 || index > destinationCards(list, card).length) return false;
      const focused = card.contains(document.activeElement) ? document.activeElement : null;
      const moved = move(card, list, index);
      if (moved) focused?.focus({preventScroll: true});
      return moved;
    };
    root.addCard = (target, card) => {
      if (drag || !(card instanceof HTMLElement) || !card.matches(cardSelector) || card.isConnected || !card.dataset.cardKey) return false;
      const columns = lists();
      const list = columns.find(list => columnKey(list) === String(target));
      if (!list || columns.flatMap(cards).some(existing => existing.dataset.cardKey === card.dataset.cardKey)) return false;
      list.append(card);
      syncCounts();
      return true;
    };
    const observer = new MutationObserver(() => {
      if (drag && (!drag.card.isConnected || drag.list && !drag.list.isConnected)) finish(false, false);
      syncCounts();
    });
    observer.observe(board, {childList: true, subtree: true});
    mounted.set(root, () => {
      abort.abort();
      finish(false, false);
      observer.disconnect();
      delete root.moveCard;
      delete root.addCard;
      mounted.delete(root);
    });
    syncCounts();
  }

  function visit(node, fn) {
    if (node instanceof Element && node.matches(rootSelector)) fn(node);
    node.querySelectorAll?.(rootSelector).forEach(fn);
  }
  visit(document, mount);
  new MutationObserver(records => {
    for (const record of records) {
      record.addedNodes.forEach(node => visit(node, mount));
      record.removedNodes.forEach(node => visit(node, root => { if (!root.isConnected) mounted.get(root)?.(); }));
    }
  }).observe(document.documentElement, {childList: true, subtree: true});
})();
