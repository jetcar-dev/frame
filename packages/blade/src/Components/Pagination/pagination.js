(() => {
  const rootSelector = '[data-slot="pagination"]';
  const actionSelector = 'button[data-pagination-action]';
  const itemsSelector = '[data-pagination-number], [data-pagination-ellipsis]';
  const controls = (root, selector) => [...root.querySelectorAll(selector)].filter((element) => element.closest(rootSelector) === root);

  function setPage(root, page) {
    const last = Number(root.dataset.totalPages);
    if (!Number.isSafeInteger(page) || !Number.isSafeInteger(last) || page < 1 || page > last) return;

    root.dataset.page = String(page);
    for (const control of controls(root, actionSelector)) {
      const {paginationAction: action, paginationLocked: locked} = control.dataset;
      if (action === 'previous' || action === 'next') {
        control.disabled = locked === 'true' || (action === 'previous' ? page === 1 : page === last);
        if (control.disabled) {
          control.setAttribute('data-disabled', 'true');
          control.removeAttribute('data-hovered');
          control.removeAttribute('data-pressed');
        } else {
          control.removeAttribute('data-disabled');
        }
      } else if (Number(action) === page) {
        control.setAttribute('aria-current', 'page');
        control.setAttribute('data-active', 'true');
      } else {
        control.removeAttribute('aria-current');
        control.removeAttribute('data-active');
      }
    }

    if (root.dataset.windowed === 'true') {
      for (const item of controls(root, itemsSelector)) {
        const number = Number(item.dataset.paginationNumber);
        const ellipsis = item.dataset.paginationEllipsis;
        const visible = ellipsis === 'start' ? page > 3 : ellipsis === 'end' ? page < last - 2
          : number === 1 || number === last || Math.abs(number - page) <= 1;
        item.hidden = !visible;
      }
    }
  }

  document.addEventListener('click', (event) => {
    if (event.defaultPrevented) return;
    const control = event.target.closest?.(actionSelector);
    const root = control?.closest(rootSelector);
    if (!root || control.matches(':disabled, [aria-disabled="true"]')) return;

    const previousPage = Number(root.dataset.page);
    const {paginationAction: action} = control.dataset;
    const page = action === 'previous' ? previousPage - 1 : action === 'next' ? previousPage + 1 : Number(action);
    if (!Number.isSafeInteger(page) || page < 1 || page > Number(root.dataset.totalPages) || page === previousPage) return;
    if (root.dataset.controlled !== 'true') setPage(root, page);
    root.dispatchEvent(new CustomEvent('jds:pagination-change', {bubbles: true, detail: {page, previousPage}}));
  });

  document.addEventListener('jds:pagination-set-page', (event) => {
    if (event.target.matches?.(rootSelector)) setPage(event.target, event.detail?.page);
  });
})();
