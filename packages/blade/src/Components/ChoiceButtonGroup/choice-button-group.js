(() => {
  const selector = 'label[data-jds-choice-feedback="ripple"]';
  const motionPreference = matchMedia('(prefers-reduced-motion: reduce)');
  const pointerRipples = new Map();
  const rippleClass = 'jds-choice-button-group__ripple';
  const opacity = .12;

  function begin(card, event) {
    if (!card || motionPreference.matches
      || card.closest('[aria-readonly="true"], [data-readonly="true"], [data-reduce-motion="true"]')
      || !card.querySelector(':scope > input:not(:disabled):not([aria-readonly="true"])')) return;

    const {width, height, left, top} = card.getBoundingClientRect();
    const maximum = Math.max(width, height);
    const size = Math.max(1, Math.floor(maximum * .2));
    const scale = (Math.hypot(width, height) + 12 + Math.max(maximum * .35, 75)) / size;
    const end = {x: (width - size) / 2, y: (height - size) / 2};
    const origin = event ? {x: event.clientX - left, y: event.clientY - top} : end;
    const mark = document.createElement('span');
    mark.className = rippleClass;
    mark.setAttribute('aria-hidden', 'true');
    Object.assign(mark.style, {width: `${size}px`, height: `${size}px`});
    card.querySelector(`:scope > .${rippleClass}`)?.remove();
    card.append(mark);
    mark.animate([{opacity: 0}, {opacity}], {duration: 75, easing: 'ease'});
    mark.animate([
      {transform: `translate(${origin.x}px, ${origin.y}px) scale(1)`},
      {transform: `translate(${end.x}px, ${end.y}px) scale(${scale})`},
    ], {duration: 150, easing: 'linear', fill: 'forwards'});

    return {card, mark, start: performance.now()};
  }

  function release(state) {
    if (!state?.mark.isConnected) return;
    const delay = Math.max(0, 225 - (performance.now() - state.start));
    state.mark.animate([{opacity}, {opacity: 0}], {duration: 375, delay, easing: 'ease', fill: 'forwards'})
      .onfinish = () => state.mark.remove();
  }

  document.addEventListener('pointerdown', event => {
    if (!event.isPrimary || event.button !== 0) return;
    const state = begin(event.target.closest?.(selector), event);
    if (state) pointerRipples.set(event.pointerId, state);
  });

  function endPointer(event) {
    const state = pointerRipples.get(event.pointerId);
    pointerRipples.delete(event.pointerId);
    release(state);
  }

  document.addEventListener('pointerup', endPointer, true);
  document.addEventListener('pointercancel', endPointer, true);
  document.addEventListener('pointerout', event => {
    const state = pointerRipples.get(event.pointerId);
    if (state && event.pointerType !== 'touch' && !state.card.contains(event.relatedTarget)) endPointer(event);
  });

  document.addEventListener('click', event => {
    if (event.defaultPrevented || event.detail !== 0 || !event.target.matches?.('input:focus-visible')) return;
    release(begin(event.target.closest(selector)));
  });

  window.addEventListener('blur', () => {
    for (const state of pointerRipples.values()) release(state);
    pointerRipples.clear();
  });

  motionPreference.addEventListener('change', ({matches}) => {
    if (!matches) return;
    for (const mark of document.querySelectorAll(`.${rippleClass}`)) mark.remove();
    pointerRipples.clear();
  });
})();
