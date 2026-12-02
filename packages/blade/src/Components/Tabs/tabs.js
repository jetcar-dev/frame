(() => {
  const rootSel = '[data-slot="tabs"]', tabSel = '[data-slot="tabs-tab"]', scrollerSel = '[data-slot="tabs-scroller"]';
  const indicatorSel = '[data-slot="tabs-indicator"]';
  const media = matchMedia('(prefers-reduced-motion: reduce)');
  const owns = (root, selector) => [...root.querySelectorAll(selector)].filter((el) => el.closest(rootSel) === root);
  const selectedTab = (root) => owns(root, tabSel).find((el) => el.getAttribute('aria-selected') === 'true');
  const enabled = (tab) => !tab.matches(':disabled, [aria-disabled="true"]');
  const reduced = (root) => media.matches || root?.dataset.reduceMotion === 'true';

  function tabStop(root, target) {
    for (const tab of owns(root, tabSel)) tab.tabIndex = tab === target ? 0 : -1;
  }

  function moveIndicator(from, indicator) {
    if (!from || !indicator) return;
    const to = indicator.getBoundingClientRect();
    if (!from.width || !to.width || !from.height || !to.height) return;
    const bottomAligned = getComputedStyle(indicator).position === 'absolute'
      && indicator.closest(rootSel).matches('.jds-tabs--secondary[data-orientation="horizontal"]');
    const deltaY = bottomAligned ? from.bottom - to.bottom : from.top - to.top;
    const style = indicator.style;
    const ready = indicator.getAttribute('data-animation-ready');
    const offsets = {translate: `${from.left - to.left}px ${deltaY}px`, width: `${from.width}px`, height: `${from.height}px`};
    const original = Object.keys(offsets).map((property) => [property, style.getPropertyValue(property), style.getPropertyPriority(property)]);
    indicator.dataset.animationReady = 'false';
    for (const [property, , priority] of original) style.setProperty(property, offsets[property], priority);
    indicator.getBoundingClientRect();
    if (ready === null) indicator.removeAttribute('data-animation-ready');
    else indicator.setAttribute('data-animation-ready', ready);
    for (const [property, value, priority] of original) style.setProperty(property, value, priority);
  }

  function select(root, target, request = true) {
    const previous = selectedTab(root);
    if (target === previous) return;
    const key = target.dataset.tabKey;
    const previousKey = previous?.dataset.tabKey ?? null;
    if (!request || root.dataset.controlled !== 'true') {
      const from = reduced(root) ? null : previous?.querySelector(indicatorSel)?.getBoundingClientRect();
      for (const tab of owns(root, tabSel)) {
        tab.setAttribute('aria-selected', String(tab === target));
        if (tab === target) tab.setAttribute('data-selected', 'true');
        else tab.removeAttribute('data-selected');
      }
      for (const panel of owns(root, '[data-slot="tabs-panel"]')) panel.hidden = panel.dataset.tabKey !== key;
      tabStop(root, target);
      moveIndicator(from, target.querySelector(indicatorSel));
    }
    if (request) root.dispatchEvent(new CustomEvent('jds:tabs-change', {bubbles: true, detail: {key, previousKey}}));
  }

  function measurements(el) {
    const vertical = el.dataset.orientation === 'vertical';
    const axis = vertical ? 'top' : 'left';
    const size = vertical ? el.clientHeight : el.clientWidth;
    const total = vertical ? el.scrollHeight : el.scrollWidth;
    const sign = !vertical && getComputedStyle(el).direction === 'rtl' ? -1 : 1;
    const pos = (vertical ? el.scrollTop : el.scrollLeft) * sign;
    return {axis, size, max: Math.max(0, total - size), sign, pos};
  }

  function updateScroll(el) {
    const {pos, max} = measurements(el);
    el.toggleAttribute('data-scroll-prev', pos > 1);
    el.toggleAttribute('data-scroll-next', pos < max - 1);
  }

  const observer = new ResizeObserver((entries) => {
    for (const {target} of entries) {
      const scroller = target.closest(scrollerSel);
      if (scroller) updateScroll(scroller);
    }
  });
  function observe(scroll, add) {
    const action = add ? 'observe' : 'unobserve';
    observer[action](scroll);
    if (scroll.firstElementChild) observer[action](scroll.firstElementChild);
    if (add) updateScroll(scroll);
  }
  document.querySelectorAll(scrollerSel).forEach((el) => observe(el, true));
  new MutationObserver((records) => {
    for (const record of records) {
      if (record.target.matches?.(scrollerSel)) {
        for (const child of record.removedNodes) if (child instanceof Element) observer.unobserve(child);
        if (record.target.isConnected) observe(record.target, true);
      }
      for (const node of [...record.addedNodes, ...record.removedNodes]) {
        if (!(node instanceof Element)) continue;
        if (node.matches(scrollerSel)) observe(node, node.isConnected);
        for (const scroller of node.querySelectorAll(scrollerSel)) observe(scroller, node.isConnected);
      }
    }
  }).observe(document.documentElement, {subtree: true, childList: true});
  document.addEventListener('scroll', (event) => {
    if (event.target.matches?.(scrollerSel)) updateScroll(event.target);
  }, {capture: true, passive: true});

  document.addEventListener('click', (event) => {
    if (event.defaultPrevented) return;
    const tab = event.target.closest?.(tabSel);
    const root = tab?.closest(rootSel);
    if (root && enabled(tab)) {
      select(root, tab);
      return;
    }
    const button = event.target.closest?.('[data-tabs-scroll]');
    const scroller = button?.parentElement.querySelector(scrollerSel);
    if (!scroller) return;
    const {axis, size, max, sign, pos} = measurements(scroller);
    const delta = size * .8 * (button.dataset.tabsScroll === 'prev' ? -1 : 1);
    scroller.scrollTo({[axis]: Math.max(0, Math.min(max, pos + delta)) * sign,
      behavior: reduced(scroller.closest(rootSel)) ? 'instant' : 'smooth'});
  });

  document.addEventListener('keydown', (event) => {
    if (event.defaultPrevented || event.altKey || event.ctrlKey || event.metaKey) return;
    const tab = event.target.closest?.(tabSel);
    const root = tab?.closest(rootSel);
    if (!root) return;
    const vertical = root.dataset.orientation === 'vertical';
    const rtl = getComputedStyle(tab).direction === 'rtl';
    const prev = vertical ? 'ArrowUp' : rtl ? 'ArrowRight' : 'ArrowLeft';
    const next = vertical ? 'ArrowDown' : rtl ? 'ArrowLeft' : 'ArrowRight';
    if (![prev, next, 'Home', 'End'].includes(event.key)) return;
    const tabs = owns(root, tabSel).filter(enabled);
    const i = tabs.indexOf(tab);
    if (i < 0) return;
    const to = event.key === 'Home' ? 0 : event.key === 'End' ? tabs.length - 1
      : (i + (event.key === prev ? -1 : 1) + tabs.length) % tabs.length;
    const target = tabs[to];
    event.preventDefault();
    if (root.dataset.keyboardActivation === 'automatic') select(root, target);
    tabStop(root, target);
    target.focus({preventScroll: true});
    target.scrollIntoView({block: 'nearest', inline: 'nearest', behavior: 'instant'});
  });

  document.addEventListener('focusout', (event) => {
    const root = event.target.closest?.(tabSel)?.closest(rootSel);
    if (root && event.relatedTarget?.closest?.(tabSel)?.closest(rootSel) !== root) {
      const current = selectedTab(root);
      tabStop(root, current && enabled(current) ? current : owns(root, tabSel).find(enabled));
    }
  });

  document.addEventListener('jds:tabs-set-selected', (event) => {
    const root = event.target;
    if (!root.matches?.(rootSel) || event.detail?.key == null) return;
    const tab = owns(root, tabSel).find((item) => item.dataset.tabKey === String(event.detail.key));
    if (tab && enabled(tab)) select(root, tab, false);
  });
})();
