(() => {
  const scrollStates = new Set();
  const itemSelector = '[data-slot="floating-toc-item"]';
  const barSelector = '[data-slot="floating-toc-bar"]';
  let pendingFrame = 0;

  function fragmentId(item) {
    const href = item.getAttribute('href');
    if (!href?.startsWith('#') || href.length === 1) return null;
    try { return decodeURIComponent(href.slice(1)); }
    catch { return null; }
  }

  function itemsIn(state) {
    return [...state.content.querySelectorAll(itemSelector)]
      .map(item => {
        const id = fragmentId(item);
        const target = id && document.getElementById(id);
        return target && !item.matches('[aria-disabled="true"]') && (!state.scroller || state.scroller.contains(target))
          ? {item, id, target} : null;
      }).filter(Boolean);
  }

  function mark(state, activeId, entries) {
    const linked = new Set(entries.map(entry => entry.id));
    for (const {id, item} of entries) {
      if (id === activeId) {
        item.dataset.active = 'true';
        item.setAttribute('aria-current', 'location');
      } else {
        delete item.dataset.active;
        if (item.getAttribute('aria-current') === 'location') item.removeAttribute('aria-current');
      }
    }
    for (const bar of state.trigger.querySelectorAll(barSelector)) {
      const id = bar.dataset.target;
      if (!linked.has(id)) continue;
      if (id === activeId) bar.dataset.active = 'true';
      else delete bar.dataset.active;
    }
  }

  function update() {
    pendingFrame = 0;
    for (const state of scrollStates) {
      if (!state.root.isConnected) {
        scrollStates.delete(state);
        continue;
      }
      const entries = itemsIn(state);
      if (!entries.length) continue;
      const viewport = state.scroller ?? document.scrollingElement;
      const top = state.scroller ? state.scroller.getBoundingClientRect().top + state.scroller.clientTop : 0;
      const activationTop = top + viewport.clientHeight * .2;
      const bottom = viewport.scrollTop > 0 && viewport.scrollTop + viewport.clientHeight >= viewport.scrollHeight - 2;
      let first, active;
      let firstTop = Infinity, activeTop = -Infinity;
      for (const {id, target} of entries) {
        const y = target.getBoundingClientRect().top;
        if (y < firstTop) [first, firstTop] = [id, y];
        if ((bottom || y <= activationTop) && y >= activeTop) [active, activeTop] = [id, y];
      }
      mark(state, active ?? first, entries);
    }
  }

  const refresh = () => { pendingFrame ||= requestAnimationFrame(update); };
  document.addEventListener('scroll', refresh, {capture: true, passive: true});
  window.addEventListener('resize', refresh);
  window.addEventListener('load', refresh, {once: true});
  window.addEventListener('pageshow', refresh);

  globalThis.JdsAnchoredPreview.register('floating-toc', (root, connect) => {
    const side = root.dataset.placement;
    const state = connect({
      hover: root.dataset.triggerMode === 'hover',
      press: true,
      defaultPlacement: side === 'left' ? 'right' : 'left',
    });
    if (!state) return;
    state.trigger.dataset.placement = side;
    state.scroller = root.dataset.scrollContainer ? document.getElementById(root.dataset.scrollContainer) : null;
    if (state.content.querySelector(itemSelector + '[href^="#"]') || state.scroller) {
      scrollStates.add(state);
      refresh();
    }
    state.content.addEventListener('click', event => {
      const item = event.target.closest(itemSelector);
      if (event.defaultPrevented || !item || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey
        || (item.target && item.target !== '_self') || item.hasAttribute('download')) return;
      const entries = itemsIn(state);
      const entry = entries.find(candidate => candidate.item === item);
      if (!entry) return;
      mark(state, entry.id, entries);
      state.request(false);
      if (!entry.target.hasAttribute('tabindex')) entry.target.tabIndex = -1;
      if (state.scroller) {
        event.preventDefault();
        const scroller = state.scroller;
        const targetTop = entry.target.getBoundingClientRect().top;
        const margin = Number.parseFloat(getComputedStyle(entry.target).scrollMarginTop) || 0;
        const padding = Number.parseFloat(getComputedStyle(scroller).scrollPaddingTop) || 0;
        entry.target.focus({preventScroll: true});
        scroller.scrollTo({
          top: scroller.scrollTop + targetTop - scroller.getBoundingClientRect().top - scroller.clientTop - margin - padding,
          behavior: 'instant',
        });
        refresh();
      }
    });
    return state;
  });
})();
