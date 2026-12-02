(() => {
  const rootSelector = '[data-jds-overlay]';
  const shellSelector = 'dialog[data-overlay-shell]';
  const panelSelector = '[data-overlay-panel]';
  const triggerSelector = 'button, a[href], [role="button"]';
  const states = new WeakMap();
  const stack = [];
  let unlockPage;
  let lastInput = 'keyboard';
  let pointerRestored;

  function usePointerInput() {
    lastInput = 'pointer';
  }
  document.addEventListener('pointerdown', usePointerInput, true);
  document.addEventListener('touchstart', usePointerInput, {capture: true, passive: true});
  document.addEventListener('keydown', (event) => {
    if (event.ctrlKey || event.metaKey || event.altKey || ['Shift', 'Control', 'Meta', 'Alt'].includes(event.key)) return;
    lastInput = 'keyboard';
    if (pointerRestored === document.activeElement) pointerRestored.dataset.focusVisible = 'true';
  }, true);

  function restoreStyle(style, property, value, priority) {
    style.setProperty(property, value, priority);
  }

  function lockPage() {
    if (unlockPage) return;
    const page = document.documentElement;
    const style = page.style;
    const properties = ['overflow', 'scrollbar-gutter'];
    const previous = properties.map((key) => [key, style.getPropertyValue(key), style.getPropertyPriority(key)]);
    if (innerWidth > page.clientWidth && getComputedStyle(page).scrollbarGutter === 'auto') {
      style.setProperty('scrollbar-gutter', 'stable');
    }
    style.setProperty('overflow', 'hidden');
    unlockPage = () => {
      for (const args of previous) restoreStyle(style, ...args);
      unlockPage = null;
    };
  }

  function signal(root, type, detail) {
    root.dispatchEvent(new CustomEvent(`jds:${root.dataset.jdsOverlay}-${type}`, {bubbles: true, detail}));
  }

  function isOpen(state) {
    return state.phase === 'preparing' || state.phase === 'opening' || state.phase === 'open';
  }

  function expanded(root, shell, open) {
    const direct = root.querySelectorAll(':scope > button, :scope > a[href], :scope > [role="button"], :scope > [data-overlay-trigger] > :is(button, a[href], [role="button"])');
    for (const trigger of [...direct, ...document.querySelectorAll('[data-overlay-target]')]) {
      if (!trigger.hasAttribute('data-overlay-target') || [root.id, shell.id].includes(trigger.dataset.overlayTarget)) {
        trigger.setAttribute('aria-haspopup', 'dialog');
        trigger.setAttribute('aria-expanded', String(open));
        trigger.setAttribute('aria-controls', shell.id);
      }
    }
  }

  function init(root) {
    if (states.has(root)) return states.get(root);
    const shell = root.querySelector(`:scope > ${shellSelector}`);
    const backdrop = shell?.querySelector('[data-overlay-backdrop]');
    const positioner = backdrop?.querySelector('[data-overlay-positioner]');
    const panel = positioner?.querySelector(panelSelector);
    if (!panel) return null;

    if (!shell.hasAttribute('aria-describedby') && root.dataset.jdsOverlay === 'alert-dialog') {
      const body = panel.querySelector('[data-slot="alert-dialog-body"]');
      if (body) {
        body.id ||= `${shell.id}-description`;
        shell.setAttribute('aria-describedby', body.id);
      }
    }
    if (root.dataset.reduceMotion === 'true') shell.setAttribute('data-overlay-reduced', '');
    const state = {root, shell, backdrop, positioner, panel, phase: 'closed', revision: 0, opener: null};
    states.set(root, state);
    const initialOpen = root.isOpen;
    Object.defineProperty(root, 'isOpen', {
      configurable: true,
      get: () => isOpen(state),
      set: (open) => setOpen(root, Boolean(open)),
    });
    if (typeof initialOpen === 'boolean') root.dataset.overlayOpen = String(initialOpen);
    expanded(root, shell, false);
    shell.addEventListener('cancel', (event) => {
      event.preventDefault();
      if (shell.dataset.keyboardDismissDisabled !== 'true') request(root, false, 'escape');
    });
    // Native form method="dialog" or an explicit close() still runs cleanup.
    shell.addEventListener('close', () => {
      if (!shell.open && state.phase !== 'closed') finishClose(root, state);
    });
    return state;
  }

  function mark(state, phase) {
    for (const node of [state.backdrop, state.positioner]) {
      node.removeAttribute('data-entering');
      node.removeAttribute('data-exiting');
      if (phase) node.setAttribute(`data-${phase}`, 'true');
    }
  }

  function motion(state) {
    state.panel.getBoundingClientRect();
    return [state.backdrop, state.positioner, state.panel].flatMap((node) => node.getAnimations());
  }

  function settle(state, revision, previous, callback) {
    if (state.revision !== revision) return;
    const animations = motion(state).filter((animation) => !previous.has(animation)
      && animation.playState !== 'paused' && animation.playbackRate !== 0
      && Number.isFinite(animation.effect?.getComputedTiming().endTime));
    if (!animations.length) {
      if (state.revision === revision) callback();
      return;
    }
    Promise.allSettled(animations.map((animation) => animation.finished)).then(() => {
      if (state.revision === revision) callback();
    });
  }

  function syncSheets() {
    const sheets = stack.filter(state => state.root.dataset.jdsOverlay === 'sheet');
    sheets.forEach((state, index) => {
      const next = sheets[index + 1];
      state.backdrop.dataset.stackIndex = String(index);
      state.positioner.toggleAttribute('data-has-descendants', Boolean(next));
      state.positioner.toggleAttribute('data-sheet-stacked', Boolean(next && next.phase !== 'closing'));
    });
  }

  function closeDescendants(state) {
    for (const child of [...stack].reverse()) {
      if (child.phase !== 'closed' && state.shell.contains(child.root)) finishClose(child.root, child, false);
    }
  }

  function finishClose(root, state, restoreFocus = true) {
    state.phase = 'closed';
    state.revision++;
    closeDescendants(state);
    mark(state, null);
    if (state.shell.open) state.shell.close();
    const index = stack.indexOf(state);
    if (index !== -1) stack.splice(index, 1);
    if (root.dataset.jdsOverlay === 'sheet') syncSheets();
    if (!stack.length) unlockPage?.();
    root.removeAttribute('data-overlay-open');
    expanded(root, state.shell, false);
    if (restoreFocus && state.opener?.isConnected && (!stack.length || stack.at(-1).shell.contains(state.opener))) {
      state.opener.focus({preventScroll: true});
      if (['alert-dialog', 'sheet'].includes(root.dataset.jdsOverlay) && lastInput === 'pointer'
        && state.opener.matches('.jds-button, .jds-close-button, .jds-alert-dialog__trigger')) {
        pointerRestored = state.opener;
        state.opener.dataset.focused = 'true';
        delete state.opener.dataset.focusVisible;
      }
    }
    state.opener = null;
    signal(root, 'settled', {open: false});
  }

  function setOpen(root, open, opener, prepared = false) {
    const state = init(root);
    if (!state) return;
    const {shell, panel, backdrop} = state;
    const isSheet = root.dataset.jdsOverlay === 'sheet';
    const revision = () => ++state.revision;
    if (open) {
      if (isOpen(state)) return;
      const parentShell = root.closest(shellSelector);
      const parent = parentShell && states.get(parentShell.closest(rootSelector));
      if (parentShell && (!parentShell.open || parent?.phase === 'closing' || parent?.phase === 'closed')) return;
      const id = revision();
      if (!shell.open) {
        if (!prepared) {
          state.phase = 'preparing';
          const trigger = opener ?? document.activeElement;
          // An embedding host may need to update its layout before the dialog opens.
          const event = new CustomEvent('jds:overlay-before-open', {
            bubbles: true, cancelable: true,
            detail: {resume() {
              if (state.revision !== id || state.phase !== 'preparing' || !root.isConnected) return;
              state.phase = 'closed';
              setOpen(root, true, trigger, true);
            }},
          });
          if (!root.dispatchEvent(event)) return;
          state.phase = 'closed';
        }
        state.opener = opener ?? document.activeElement;
        const autofocus = [...panel.querySelectorAll('[autofocus]')].find((element) => element.closest(shellSelector) === shell);
        if (!autofocus) panel.setAttribute('autofocus', '');
        lockPage();
        if (isSheet) shell.setAttribute('data-sheet-starting', '');
        shell.showModal();
        if (isSheet) signal(root, 'prepare', {open: true});
        if (!autofocus) {
          panel.removeAttribute('autofocus');
          panel.focus({preventScroll: true});
        }
        stack.push(state);
        backdrop.scrollTop = 0;
      }
      state.phase = 'opening';
      if (isSheet) syncSheets();
      root.dataset.overlayOpen = 'true';
      expanded(root, shell, true);
      const previous = new Set(motion(state));
      mark(state, 'entering');
      if (isSheet) shell.removeAttribute('data-sheet-starting');
      signal(root, 'visibility', {open: true});
      settle(state, id, previous, () => {
        mark(state, null);
        state.phase = 'open';
        signal(root, 'settled', {open: true});
      });
    } else {
      if (state.phase === 'preparing') {
        finishClose(root, state);
        return;
      }
      if (!shell.open || state.phase === 'closing') return;
      const id = revision();
      state.phase = 'closing';
      closeDescendants(state);
      const previous = new Set(motion(state));
      mark(state, 'exiting');
      if (isSheet) syncSheets();
      root.dispatchEvent(new Event('jds:overlay-before-close', {bubbles: true}));
      settle(state, id, previous, () => finishClose(root, state));
    }
  }

  function request(root, open, reason, opener) {
    if (!root) return;
    const state = init(root);
    if (!state || open === isOpen(state)) return;
    signal(root, 'change', {open, reason});
    root.dispatchEvent(new CustomEvent('openchange', {bubbles: true, detail: open}));
    if (root.dataset.overlayControlled !== 'true') setOpen(root, open, opener);
  }

  function rootFor(trigger) {
    if (trigger.hasAttribute('data-overlay-target')) {
      const target = document.getElementById(trigger.dataset.overlayTarget);
      return target?.matches(rootSelector) ? target : target?.closest(rootSelector);
    }
    const root = trigger.parentElement?.hasAttribute('data-overlay-trigger') ? trigger.parentElement.parentElement : trigger.parentElement;
    return root?.matches(rootSelector) ? root : null;
  }

  document.addEventListener('click', (event) => {
    if (event.defaultPrevented) return;
    const trigger = event.target.closest?.(triggerSelector);
    if (!trigger || trigger.matches(':disabled, [aria-disabled="true"]')) return;
    if (trigger.getAttribute('slot') === 'close' || trigger.parentElement?.hasAttribute('data-overlay-close')) {
      if (trigger.closest('[data-slot="popover-content"]')) return;
      const shell = trigger.closest(shellSelector);
      if (shell) {
        event.preventDefault();
        request(shell.closest(rootSelector), false, 'close-trigger');
      }
      return;
    }
    const root = rootFor(trigger);
    if (root) {
      event.preventDefault();
      request(root, true, 'trigger', trigger);
    }
  });

  document.addEventListener('keydown', (event) => {
    const state = stack.at(-1);
    if (!state || event.key !== 'Tab' || event.defaultPrevented) return;
    const focusable = [...state.shell.querySelectorAll('a[href], button, input, select, textarea, iframe, summary, [tabindex], [contenteditable]')]
      .filter((el) => el.tabIndex >= 0 && !el.matches(':disabled') && el.closest(shellSelector) === state.shell
        && !state.shell.contains(el.closest('[inert]')) && el.checkVisibility({checkVisibilityCSS: true}))
      .sort((a, b) => (a.tabIndex || Infinity) - (b.tabIndex || Infinity));
    const active = document.activeElement;
    const first = focusable[0], last = focusable.at(-1);
    if (!first || (event.shiftKey ? active === first || !focusable.includes(active) : active === last)) {
      event.preventDefault();
      (event.shiftKey ? last ?? state.panel : first ?? state.panel).focus({preventScroll: true});
    }
  });
  document.addEventListener('focusout', (event) => {
    if (event.target !== pointerRestored) return;
    delete pointerRestored.dataset.focused;
    delete pointerRestored.dataset.focusVisible;
    pointerRestored = null;
  });

  let outsidePointer;
  document.addEventListener('pointerdown', (event) => {
    if (!event.isPrimary || event.button !== 0) return;
    const shell = event.target.closest?.(shellSelector);
    const panel = event.target.closest?.(panelSelector);
    outsidePointer = shell && panel?.closest(shellSelector) !== shell ? shell : null;
  });
  document.addEventListener('pointercancel', () => { outsidePointer = null; });
  document.addEventListener('click', (event) => {
    if (outsidePointer && event.target === outsidePointer.querySelector('[data-overlay-backdrop]')
      && outsidePointer.dataset.dismissable === 'true' && stack.at(-1)?.shell === outsidePointer) {
      request(outsidePointer.closest(rootSelector), false, 'backdrop');
    }
    outsidePointer = null;
  });

  for (const name of ['modal', 'drawer', 'alert-dialog', 'sheet']) {
    document.addEventListener(`jds:${name}-set-open`, (event) => {
      if (event.target.dataset?.jdsOverlay === name && typeof event.detail?.open === 'boolean') {
        setOpen(event.target, event.detail.open);
      }
    });
  }
  document.addEventListener('jds:sheet-request-close', (event) => {
    if (event.target.dataset?.jdsOverlay === 'sheet') request(event.target, false, 'swipe');
  });
  document.addEventListener('jds:drawer-request-close', (event) => {
    if (event.target.dataset?.jdsOverlay === 'drawer') request(event.target, false, 'drag');
  });
  function scan(node) {
    if (node.matches?.(rootSelector) && init(node) && node.dataset.overlayOpen === 'true') setOpen(node, true);
    node.querySelectorAll(rootSelector).forEach((root) => {
      if (init(root) && root.dataset.overlayOpen === 'true') setOpen(root, true);
    });
  }
  function start() {
    scan(document);
    new MutationObserver((records) => {
      for (const record of records) {
        for (const node of record.addedNodes) if (node instanceof Element && node.isConnected) scan(node);
      }
      for (const state of [...stack].reverse()) {
        if (!state.shell.isConnected) finishClose(state.root, state);
      }
    }).observe(document.body, {childList: true, subtree: true});
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, {once: true});
  else start();
})();
