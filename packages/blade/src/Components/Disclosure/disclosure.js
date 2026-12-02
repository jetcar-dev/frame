(() => {
  const rootSelector = '[data-slot="accordion"]';
  const disclosureGroupSelector = '[data-slot="disclosure-group"]';
  const accordionItemSelector = '[data-slot="accordion-item"]';
  const disclosureSelector = '[data-slot="disclosure"]';
  const itemSelector = `${accordionItemSelector}, ${disclosureSelector}`;
  const triggerSelector = `[data-slot="accordion-trigger"], [data-slot="disclosure-trigger"], ${disclosureSelector} [data-slot="button"][slot="trigger"]`;
  const panelSelector = '[data-slot="accordion-panel"], [data-slot="disclosure-content"]';
  const transitions = new WeakMap();
  const pointers = new Map();
  const initializedPanels = new WeakSet();
  const probe = document.createElement('div');
  probe.setAttribute('hidden', 'until-found');
  const supportsUntilFound = probe.hidden === 'until-found';

  function flag(element, name, enabled) {
    if (enabled) element.setAttribute(name, 'true');
    else element.removeAttribute(name);
  }

  function itemPart(item, selector) {
    return [...item.querySelectorAll(selector)].find((part) => part.closest(itemSelector) === item);
  }

  function groupItems(root) {
    if (root.matches(disclosureGroupSelector)) {
      return [...root.querySelectorAll(disclosureSelector)].filter((item) => item.closest(disclosureGroupSelector) === root);
    }
    return [...root.querySelectorAll(accordionItemSelector)].filter((item) => item.closest(rootSelector) === root);
  }

  function itemKey(item) {
    return item.matches(disclosureSelector) ? item.id || item.dataset.key : item.dataset.key;
  }

  function link(item) {
    const trigger = itemPart(item, triggerSelector);
    const panel = itemPart(item, panelSelector);
    if (trigger && panel) {
      trigger.setAttribute('aria-controls', panel.id);
      panel.setAttribute('aria-labelledby', trigger.id);
      if (!initializedPanels.has(panel)) {
        initializedPanels.add(panel);
        settlePanel(panel, item.hasAttribute('data-expanded'));
      }
    }
    return {trigger, panel};
  }

  function settlePanel(panel, expanded) {
    panel.style.setProperty('--disclosure-panel-height', expanded ? 'auto' : '0px');
    if (expanded) panel.hidden = false;
    else if (supportsUntilFound) panel.setAttribute('hidden', 'until-found');
    else panel.hidden = true;
    panel.inert = !expanded && !supportsUntilFound;
  }

  function setOpen(item, expanded) {
    const {trigger, panel} = link(item);
    if (!trigger || !panel || item.hasAttribute('data-expanded') === expanded) return;

    const startHeight = panel.hidden ? 0 : panel.getBoundingClientRect().height;
    const transition = {};
    transitions.set(panel, transition);

    if (!expanded && panel.contains(document.activeElement)) trigger.focus({preventScroll: true});
    panel.hidden = false;
    panel.inert = !expanded;
    panel.setAttribute('aria-hidden', String(!expanded));
    panel.style.setProperty('--disclosure-panel-height', `${startHeight}px`);
    // Resolve the starting height before applying the state and target in the same frame.
    const contentHeight = panel.scrollHeight;
    flag(item, 'data-expanded', expanded);
    flag(panel, 'data-expanded', expanded);
    for (const indicator of trigger.querySelectorAll('[data-slot="accordion-indicator"], [data-slot="disclosure-indicator"]')) {
      flag(indicator, 'data-expanded', expanded);
    }
    trigger.setAttribute('aria-expanded', String(expanded));
    panel.style.setProperty('--disclosure-panel-height', expanded ? `${contentHeight}px` : '0px');

    function finish() {
      if (transitions.get(panel) !== transition) return;
      settlePanel(panel, expanded);
      transitions.delete(panel);
    }

    const animations = panel.getAnimations().filter(({transitionProperty}) => ['height', 'opacity'].includes(transitionProperty));
    if (animations.length) Promise.allSettled(animations.map((animation) => animation.finished)).then(finish);
    else finish();
  }

  function applyKeys(root, keys) {
    for (const item of groupItems(root)) setOpen(item, keys.has(itemKey(item)));
  }

  function toggle(trigger) {
    const item = trigger.closest(itemSelector);
    const isDisclosure = item?.matches(disclosureSelector);
    const root = item?.closest(isDisclosure ? disclosureGroupSelector : rootSelector);
    if (!item || trigger.matches(':disabled, [aria-disabled="true"]') || root?.dataset.disabled === 'true') return;
    if (itemPart(item, triggerSelector) !== trigger) return;
    const expanded = item.dataset.expanded !== 'true';
    if (!root) {
      if (item.dataset.controlled !== 'true') setOpen(item, expanded);
      const eventName = isDisclosure ? 'jds:disclosure-change' : 'jds:accordion-item-change';
      const detail = isDisclosure ? {expanded} : {key: item.dataset.key, expanded};
      item.dispatchEvent(new CustomEvent(eventName, {bubbles: true, detail}));
      return;
    }

    const items = groupItems(root);
    const key = itemKey(item);
    const keys = new Set(items.filter((entry) => entry.dataset.expanded === 'true').map(itemKey));
    if (expanded) {
      if (root.dataset.allowsMultipleExpanded !== 'true') keys.clear();
      keys.add(key);
    } else keys.delete(key);

    if (root.dataset.controlled !== 'true') {
      for (const entry of items) {
        if (isDisclosure || entry.dataset.controlled !== 'true') setOpen(entry, keys.has(itemKey(entry)));
      }
    }
    if (isDisclosure) {
      root.dispatchEvent(new CustomEvent('jds:disclosure-group-change', {bubbles: true, detail: {expandedKeys: [...keys]}}));
      item.dispatchEvent(new CustomEvent('jds:disclosure-change', {bubbles: true, detail: {expanded}}));
    } else {
      item.dispatchEvent(new CustomEvent('jds:accordion-item-change', {bubbles: true, detail: {key, expanded}}));
      root.dispatchEvent(new CustomEvent('jds:accordion-change', {bubbles: true, detail: {expandedKeys: [...keys]}}));
    }
  }

  document.addEventListener('click', (event) => {
    const trigger = event.target.closest?.(triggerSelector);
    if (trigger && !event.defaultPrevented) toggle(trigger);
  });

  document.addEventListener('keydown', (event) => {
    if (event.defaultPrevented || event.isComposing || event.altKey || event.ctrlKey || event.metaKey
      || ![' ', 'Enter'].includes(event.key)) return;
    const trigger = event.target.closest?.(triggerSelector);
    const item = trigger?.closest(itemSelector);
    if (!item || itemPart(item, triggerSelector) !== trigger) return;
    event.preventDefault();
    if (!event.repeat) toggle(trigger);
  });

  // Closed panels remain discoverable by find-in-page in supporting browsers.
  document.addEventListener('beforematch', (event) => {
    const panel = event.target;
    if (!panel.matches?.(panelSelector) || panel.getAttribute('hidden') !== 'until-found') return;
    const item = panel.closest(itemSelector);
    const trigger = item && itemPart(item, triggerSelector);
    if (trigger) toggle(trigger);
    if (panel.getAttribute('aria-hidden') === 'true') {
      requestAnimationFrame(() => {
        if (panel.getAttribute('aria-hidden') === 'true') settlePanel(panel, false);
      });
    }
  }, true);

  document.addEventListener('jds:accordion-set-expanded', (event) => {
    const target = event.target;
    if (target.matches(rootSelector) && Array.isArray(event.detail?.expandedKeys)) {
      applyKeys(target, new Set(event.detail.expandedKeys.map(String)));
    } else if (target.matches(accordionItemSelector) && typeof event.detail?.expanded === 'boolean') {
      setOpen(target, event.detail.expanded);
    }
  });

  document.addEventListener('jds:disclosure-set-expanded', (event) => {
    if (event.target.matches(disclosureSelector) && !event.target.closest(disclosureGroupSelector) && typeof event.detail?.expanded === 'boolean') {
      setOpen(event.target, event.detail.expanded);
    }
  });

  document.addEventListener('jds:disclosure-group-set-expanded', (event) => {
    if (event.target.matches(disclosureGroupSelector) && Array.isArray(event.detail?.expandedKeys)) {
      applyKeys(event.target, new Set(event.detail.expandedKeys.map(String)));
    }
  });

  for (const type of ['focusin', 'focusout', 'pointerover', 'pointerout', 'pointerdown', 'keydown', 'keyup']) {
    document.addEventListener(type, (event) => {
      const trigger = event.target.closest?.(triggerSelector);
      if (!trigger || trigger.dataset.slot === 'button') return;
      if (type === 'focusin' || type === 'focusout') {
        flag(trigger, 'data-focused', type === 'focusin');
        flag(trigger, 'data-focus-visible', type === 'focusin' && trigger.matches(':focus-visible'));
        if (type === 'focusout') flag(trigger, 'data-pressed', false);
      } else if (type === 'pointerover' || type === 'pointerout') {
        if (event.pointerType !== 'touch' && !trigger.contains(event.relatedTarget)) {
          flag(trigger, 'data-hovered', type === 'pointerover');
        }
      } else if (type === 'pointerdown' && event.button === 0) {
        flag(trigger, 'data-pressed', true);
        flag(trigger, 'data-focus-visible', false);
        pointers.set(event.pointerId, trigger);
      } else if (type === 'keydown' || type === 'keyup') {
        if (type === 'keydown' && trigger.matches(':focus-visible')) flag(trigger, 'data-focus-visible', true);
        if (['Enter', ' '].includes(event.key)) flag(trigger, 'data-pressed', type === 'keydown');
      }
    });
  }

  for (const type of ['pointerup', 'pointercancel']) {
    document.addEventListener(type, (event) => {
      const trigger = pointers.get(event.pointerId);
      if (trigger) flag(trigger, 'data-pressed', false);
      pointers.delete(event.pointerId);
    });
  }

  function initialize() {
    document.querySelectorAll(itemSelector).forEach(link);
    const observer = new MutationObserver((records) => {
      for (const record of records) {
        for (const node of record.addedNodes) {
          if (!(node instanceof Element)) continue;
          const item = node.closest(itemSelector);
          if (item) link(item);
          node.querySelectorAll(itemSelector).forEach(link);
        }
      }
    });
    observer.observe(document.documentElement, {childList: true, subtree: true});
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initialize, {once: true});
  else initialize();
})();
