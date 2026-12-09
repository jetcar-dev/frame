(() => {
  const initialized = new WeakSet();
  const checkmark = '<span class="jds-stepper__icon" data-slot="stepper-icon"><svg aria-hidden="true" data-slot="stepper-default-checkmark" fill="none" role="presentation" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" viewBox="0 0 17 18"><polyline points="1 9 7 14 15 4"></polyline></svg></span>';

  function init(root) {
    if (initialized.has(root)) return;
    initialized.add(root);
    let current = Number(root.dataset.currentStep ?? 0);
    if (!Number.isFinite(current)) current = 0;
    const own = slot => [...root.querySelectorAll(`[data-slot="${slot}"]`)].filter(el => el.closest('[data-slot="stepper"]') === root);
    function render() {
      root.dataset.currentStep = String(current);
      own('stepper-step').forEach((step, index) => {
        const status = Math.floor(current) === index ? 'active' : current > index ? 'complete' : 'inactive';
        step.dataset.index = String(index);
        step.dataset.status = status;
        const button = step.querySelector(':scope > [data-slot="stepper-step-button"]');
        if (button) {
          if (status === 'active') button.setAttribute('aria-current', 'step');
          else button.removeAttribute('aria-current');
        }
        step.querySelectorAll('[data-slot="stepper-indicator"]').forEach(indicator => {
          if (indicator.closest('[data-slot="stepper-step"]') !== step) return;
          if (indicator.dataset.status === status) return;
          indicator.dataset.status = status;
          const template = indicator.querySelector(`:scope > template[data-stepper-template="${status}"]`)
            ?? indicator.querySelector(':scope > template[data-stepper-template="default"]');
          if (template || indicator.dataset.defaultIndicator === 'true') {
            [...indicator.childNodes].filter(node => node.nodeName !== 'TEMPLATE').forEach(node => node.remove());
            if (template) indicator.append(template.content.cloneNode(true));
            else indicator.insertAdjacentHTML('beforeend', status === 'complete' ? checkmark : `<span>${index + 1}</span>`);
          }
        });
        step.querySelectorAll(':scope > [data-slot="stepper-separator"]').forEach(separator => {
          const progress = Math.min(1, Math.max(0, separator.hasAttribute('data-progress') ? Number(separator.dataset.progress) : current - index));
          const track = separator.querySelector('[data-slot="stepper-separator-track"]');
          const fill = separator.querySelector('[data-slot="stepper-separator-fill"]');
          if (progress >= 1) track?.setAttribute('data-complete', 'true');
          else track?.removeAttribute('data-complete');
          fill?.style.setProperty('--jds-stepper-separator-progress', String(progress));
        });
      });
    }
    function set(value) {
      const next = Number(value);
      if (!Number.isFinite(next)) throw new TypeError('Stepper currentStep must be a finite number.');
      current = next;
      render();
    }
    // Preserve a value assigned before this controller was loaded.
    const pending = Object.getOwnPropertyDescriptor(root, 'currentStep')?.value;
    Object.defineProperty(root, 'currentStep', {configurable: true, get: () => current, set});
    Object.defineProperty(root, 'steps', {configurable: true, get: () => own('stepper-step')});
    root.addEventListener('click', event => {
      const button = event.target.closest('[data-slot="stepper-step-button"][data-clickable="true"]');
      if (!button || button.closest('[data-slot="stepper"]') !== root) return;
      const step = button.closest('[data-slot="stepper-step"]');
      set(Number(step.dataset.index));
      root.dispatchEvent(new Event('input', {bubbles: true}));
      root.dispatchEvent(new Event('change', {bubbles: true}));
    });
    new MutationObserver(records => {
      if (records.some(record => record.attributeName === 'data-current-step') && Number(root.dataset.currentStep) !== current) {
        const value = Number(root.dataset.currentStep);
        if (Number.isFinite(value)) set(value);
      }
    }).observe(root, {attributes: true, attributeFilter: ['data-current-step']});
    if (pending !== undefined) set(pending);
    else render();
  }
  const scan = node => {
    if (!(node instanceof Element || node instanceof Document)) return;
    if (node.matches?.('[data-slot="stepper"]')) init(node);
    node.querySelectorAll('[data-slot="stepper"]').forEach(init);
  };
  scan(document);
  new MutationObserver(records => records.forEach(record => record.addedNodes.forEach(scan))).observe(document.documentElement, {childList: true, subtree: true});
})();
