(() => {
  const selector = '.jds-input-group[data-slot="input-group"]';

  document.addEventListener('click', event => {
    const group = event.target.closest?.(selector);
    if (!group || group.matches('[data-disabled="true"], [aria-disabled="true"]')) return;
    const input = group.querySelector(':scope > input[data-slot="input-group-input"]');
    if (input && input !== event.target) input.focus();
  });

  document.addEventListener('pointerover', event => {
    const group = event.target.closest?.(selector);
    if (!group || event.pointerType === 'touch' || group.matches('[data-disabled="true"], [aria-disabled="true"]')) return;
    group.dataset.hovered = 'true';
  });

  document.addEventListener('pointerout', event => {
    const group = event.target.closest?.(selector);
    if (group && !group.contains(event.relatedTarget)) delete group.dataset.hovered;
  });

  function focusState(group, focused) {
    group.toggleAttribute('data-focus-within', false);
    group.toggleAttribute('data-focus-visible', false);
    if (focused) {
      group.dataset.focusWithin = 'true';
      if (focused.matches(':focus-visible')) group.dataset.focusVisible = 'true';
    }
  }

  document.addEventListener('focusin', event => {
    const group = event.target.closest?.(selector);
    if (group) focusState(group, event.target);
  });

  document.addEventListener('focusout', event => {
    const group = event.target.closest?.(selector);
    if (group && !group.contains(event.relatedTarget)) focusState(group, null);
  });

  document.addEventListener('keydown', event => {
    const group = event.target.closest?.(selector);
    if (group) requestAnimationFrame(() => {
      if (group.contains(document.activeElement)) focusState(group, document.activeElement);
    });
  });

  const focused = document.activeElement;
  const group = focused?.closest(selector);
  if (group) focusState(group, focused);
})();
