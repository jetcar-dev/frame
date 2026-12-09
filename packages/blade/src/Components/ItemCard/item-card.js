(() => {
  const ripples = new WeakMap();
  const pointers = new Map();

  function cardFrom(event) {
    if (!(event.target instanceof Element)) return null;
    const card = event.target.closest('[data-slot="item-card"][data-item-card-feedback]');
    const control = event.target.closest('a,button,input,select,textarea,[role="button"]');
    return card && (!control || control === card) ? card : null;
  }

  function reducedMotion(card) {
    return card.closest('[data-reduce-motion="true"]')
      || matchMedia('(prefers-reduced-motion: reduce)').matches;
  }

  function discard(state) {
    clearTimeout(state.delay);
    clearTimeout(state.release);
    clearTimeout(state.cleanup);
    state.animation?.cancel();
    state.mark?.remove();
    if (ripples.get(state.card) === state) ripples.delete(state.card);
  }

  function start(state) {
    const {card, event} = state;
    if (!card.isConnected || card.matches(':disabled,[aria-disabled="true"]') || reducedMotion(card)) {
      discard(state);
      return;
    }
    const {width, height, left, top} = card.getBoundingClientRect();
    const maximum = Math.max(width, height);
    const size = Math.max(1, Math.floor(maximum * .2));
    const scale = (Math.hypot(width, height) + 12 + Math.max(maximum * .35, 75)) / size;
    const end = {x: (width - size) / 2, y: (height - size) / 2};
    const from = event ? {x: event.clientX - left, y: event.clientY - top} : end;
    const mark = document.createElement('span');
    mark.className = 'jds-item-card__ripple';
    mark.setAttribute('aria-hidden', 'true');
    Object.assign(mark.style, {width: `${size}px`, height: `${size}px`});
    card.append(mark);
    state.mark = mark;
    // Establish initial opacity before entering the 75ms press transition.
    getComputedStyle(mark).opacity;
    mark.dataset.pressed = 'true';
    state.animation = mark.animate([
      {transform: `translate(${from.x}px, ${from.y}px) scale(1)`},
      {transform: `translate(${end.x}px, ${end.y}px) scale(${scale})`},
    ], {duration: 150, easing: 'linear', fill: 'forwards'});
  }

  function prepare(card, event) {
    if (card?.dataset.itemCardFeedback !== 'ripple'
        || card.matches(':disabled,[aria-disabled="true"]') || reducedMotion(card)) return null;
    const previous = ripples.get(card);
    if (previous) discard(previous);
    const state = {card, event};
    ripples.set(card, state);
    return state;
  }

  function release(state) {
    clearTimeout(state.delay);
    if (!state.mark) {
      discard(state);
      return;
    }
    // The source keeps a minimum 225ms press; expansion ends at 150ms.
    const elapsed = Number(state.animation.currentTime) || 0;
    state.release = setTimeout(() => {
      delete state.mark.dataset.pressed;
      state.cleanup = setTimeout(() => discard(state), 375);
    }, Math.max(0, 225 - elapsed));
  }

  document.addEventListener('pointerdown', (event) => {
    if (!event.isPrimary || event.button !== 0) return;
    const state = prepare(cardFrom(event), event);
    if (!state) return;
    pointers.set(event.pointerId, state);
    if (event.pointerType === 'touch') state.delay = setTimeout(() => start(state), 150);
    else start(state);
  });

  document.addEventListener('pointerup', (event) => {
    const state = pointers.get(event.pointerId);
    if (!state) return;
    pointers.delete(event.pointerId);
    clearTimeout(state.delay);
    const bounds = state.card.getBoundingClientRect();
    const inside = event.clientX >= bounds.left && event.clientX <= bounds.right
      && event.clientY >= bounds.top && event.clientY <= bounds.bottom;
    if (!state.mark && inside) start(state);
    release(state);
  });

  document.addEventListener('pointercancel', (event) => {
    const state = pointers.get(event.pointerId);
    if (!state) return;
    pointers.delete(event.pointerId);
    release(state);
  });

  document.addEventListener('pointerout', (event) => {
    if (event.pointerType === 'touch') return;
    const state = pointers.get(event.pointerId);
    if (!state || state.card.contains(event.relatedTarget)) return;
    pointers.delete(event.pointerId);
    release(state);
  });

  document.addEventListener('click', (event) => {
    const card = cardFrom(event);
    if (card?.matches('[aria-disabled="true"]')) {
      event.preventDefault();
      event.stopImmediatePropagation();
      return;
    }
    if (event.detail !== 0) return;
    const state = prepare(card, null);
    if (state) {
      start(state);
      release(state);
    }
  }, true);

  window.addEventListener('blur', () => {
    for (const state of pointers.values()) release(state);
    pointers.clear();
  });
})();
