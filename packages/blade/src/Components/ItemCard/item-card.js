function showRipple(event) {
  const card = event.target instanceof Element
    ? event.target.closest('[data-slot="item-card"][data-item-card-feedback="ripple"]')
    : null;
  if (!card || card.matches(':disabled') || card.closest('[data-reduce-motion]')
      || matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  const bounds = card.getBoundingClientRect();
  const pointer = event.type === 'pointerdown';
  const x = pointer ? event.clientX - bounds.left : bounds.width / 2;
  const y = pointer ? event.clientY - bounds.top : bounds.height / 2;
  const size = 2 * Math.hypot(Math.max(x, bounds.width - x), Math.max(y, bounds.height - y));
  const mark = document.createElement('span');
  mark.className = 'jds-item-card__ripple';
  mark.setAttribute('aria-hidden', 'true');
  Object.assign(mark.style, {
    left: `${x - size / 2}px`, top: `${y - size / 2}px`,
    width: `${size}px`, height: `${size}px`,
  });
  card.append(mark);
  const animation = mark.animate(
    [
      {transform: 'scale(.12)', opacity: 0},
      {transform: 'scale(.85)', opacity: .12, offset: .16},
      {transform: 'scale(1)', opacity: .12, offset: .42},
      {transform: 'scale(1)', opacity: 0},
    ],
    {duration: 600, easing: 'cubic-bezier(.2, .6, .35, 1)'},
  );
  animation.finished.then(() => mark.remove(), () => mark.remove());
}

document.addEventListener('pointerdown', (event) => {
  if (event.isPrimary && event.button === 0) showRipple(event);
});

document.addEventListener('click', (event) => {
  if (event.detail === 0) showRipple(event);
});
