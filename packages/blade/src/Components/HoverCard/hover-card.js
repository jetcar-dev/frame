(() => {
  const preview = globalThis.JdsAnchoredPreview;
  const touchHold = 500;
  let active, warmUntil = 0;
  document.addEventListener('jds:tooltip-change', event => {
    if (event.detail?.open === false) warmUntil = performance.now() + 500;
  });

  preview.register('hover-card', (root, connect) => {
    const state = connect({
      hover: true,
      defaultPlacement: 'top',
      actionFor(trigger, content) {
        const child = trigger.querySelector('button, input, select, textarea, a[href], [tabindex]');
        const action = preview.targetIn(trigger) ?? child ?? trigger;
        if (action === trigger && !trigger.hasAttribute('tabindex')) {
          trigger.tabIndex = 0;
        }
        if (!content.hasAttribute('aria-label') && !content.hasAttribute('aria-labelledby')) {
          action.id ||= content.id + '-trigger';
          content.setAttribute('aria-labelledby', action.id);
        }
        return action;
      },
      warmDelay: () => !!active?.open || performance.now() < warmUntil
        || !!document.querySelector('[data-slot="tooltip-root"][data-tooltip-open="true"]'),
      onShown(current) {
        if (active?.open && active !== current) active.request(false, {skip: true});
        active = current;
      },
      onHidden(current) {
        if (active === current) {
          active = null;
          warmUntil = performance.now() + 500;
        }
      },
    });
    if (!state) return;

    let hold = null;
    let suppressClick = false;
    const cancel = () => {
      if (hold) clearTimeout(hold.timer);
      hold = null;
    };
    state.trigger.addEventListener('pointerdown', event => {
      suppressClick = false;
      if (event.pointerType !== 'touch' || state.disabled()) return;
      cancel();
      const {pointerId, clientX, clientY} = event;
      hold = {pointerId, clientX, clientY};
      hold.timer = setTimeout(() => {
        hold = null;
        state.request(true, {focus: true});
        suppressClick = state.open;
      }, touchHold);
    });
    state.trigger.addEventListener('pointermove', event => {
      if (hold?.pointerId === event.pointerId && Math.hypot(event.clientX - hold.clientX, event.clientY - hold.clientY) > 10) cancel();
    });
    for (const type of ['pointerup', 'pointercancel', 'lostpointercapture', 'pointerout']) {
      state.trigger.addEventListener(type, event => {
        if (hold?.pointerId === event.pointerId
          && (type !== 'pointerout' || !state.trigger.contains(event.relatedTarget))) cancel();
      });
    }
    state.trigger.addEventListener('contextmenu', event => {
      if (hold || suppressClick) event.preventDefault();
    });
    state.trigger.addEventListener('click', event => {
      if (!suppressClick || event.detail === 0) return;
      suppressClick = false;
      event.preventDefault();
      event.stopImmediatePropagation();
      if (state.open) state.content.focus({preventScroll: true});
    }, true);
    return state;
  });
})();
