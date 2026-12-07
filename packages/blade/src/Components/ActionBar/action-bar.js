(() => {
  const selector = '[data-slot="action-bar"]';
  const instances = new WeakMap();

  function connect(root) {
    if (instances.has(root)) return;
    const initialOpen = root.isOpen;
    let open;
    let previousFocus;

    function restoreFocus() {
      const doc = root.ownerDocument;
      const requested = doc.getElementById(root.dataset.focusReturn ?? '');
      for (const target of [requested, previousFocus]) {
        if (!target?.isConnected || root.contains(target)
          || target.closest(':disabled, [aria-disabled="true"], [inert], [hidden]')) continue;
        target.focus({preventScroll: true});
        if (doc.activeElement === target) return;
      }
    }

    function sync(notify = true) {
      const next = root.hasAttribute('is-open');
      if (open === next) return;
      open = next;
      if (!open && root.contains(root.ownerDocument.activeElement)) restoreFocus();
      if (open !== next) return;
      root.inert = !open;
      if (open) root.removeAttribute('aria-hidden');
      else root.setAttribute('aria-hidden', 'true');
      if (notify) {
        root.dispatchEvent(new CustomEvent('jds:action-bar-open-change', {
          bubbles: true,
          detail: {isOpen: open},
        }));
      }
    }

    function dismiss(reason) {
      const accepted = root.dispatchEvent(new CustomEvent('jds:action-bar-dismiss', {
        bubbles: true,
        cancelable: true,
        detail: {reason},
      }));
      if (accepted) root.isOpen = false;
    }

    Object.defineProperty(root, 'isOpen', {
      configurable: true,
      get: () => root.hasAttribute('is-open'),
      set: value => {
        root.toggleAttribute('is-open', Boolean(value));
        sync();
      },
    });

    root.addEventListener('focusin', event => {
      const from = event.relatedTarget;
      if (from instanceof HTMLElement && !root.contains(from)) previousFocus = from;
    });
    root.addEventListener('click', event => {
      const trigger = event.target.closest?.('[data-action-bar-close]');
      if (!open || event.defaultPrevented || trigger?.closest(selector) !== root
        || trigger.matches(':disabled, [aria-disabled="true"]')) return;
      event.preventDefault();
      dismiss('button');
    });
    root.addEventListener('keydown', event => {
      const target = event.target;
      if (!open || event.defaultPrevented || event.key !== 'Escape' || event.isComposing
        || target.closest(selector) !== root
        || root.contains(target.closest('[role="menu"], [role="listbox"], [role="dialog"]'))) return;
      event.preventDefault();
      event.stopPropagation();
      dismiss('escape');
    });

    instances.set(root, sync);
    if (initialOpen !== undefined) root.toggleAttribute('is-open', Boolean(initialOpen));
    sync(false);
  }

  function visit(node) {
    if (!(node instanceof Element)) return;
    if (node.matches(selector)) connect(node);
    node.querySelectorAll(selector).forEach(connect);
  }

  visit(document.documentElement);
  new MutationObserver(records => {
    for (const {target, addedNodes, type} of records) {
      if (type === 'attributes' && target.matches(selector)) instances.get(target)?.();
      else addedNodes.forEach(visit);
    }
  }).observe(document.documentElement, {
    subtree: true,
    childList: true,
    attributes: true,
    attributeFilter: ['is-open'],
  });
})();
