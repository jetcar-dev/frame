(() => {
  const selector = '[data-slot="scroll-shadow"]';
  const visibilityOptions = ['both', 'top', 'bottom', 'left', 'right', 'none'];
  const scrollAttributes = [
    'data-top-scroll', 'data-bottom-scroll', 'data-top-bottom-scroll',
    'data-left-scroll', 'data-right-scroll', 'data-left-right-scroll',
  ];
  const instances = new WeakMap();

  function numberOption(value, fallback) {
    const number = Number(value);
    return value && Number.isFinite(number) ? number : fallback;
  }

  function connect(root) {
    if (instances.has(root)) return;
    const {dataset} = root;
    const children = new Set();
    let orientation;
    let size = numberOption(dataset.scrollShadowSize, 40);
    let offset = numberOption(dataset.scrollShadowOffset, 0);
    let lastState;
    let frame = null;

    function update() {
      frame = null;
      if (!root.isConnected) return;

      const nextOrientation = dataset.orientation === 'horizontal' ? 'horizontal' : 'vertical';
      if (nextOrientation !== orientation) {
        orientation = nextOrientation;
        root.classList.toggle('jds-scroll-shadow--vertical', orientation === 'vertical');
        root.classList.toggle('jds-scroll-shadow--horizontal', orientation === 'horizontal');
      }

      const nextSize = numberOption(dataset.scrollShadowSize, 40);
      const nextOffset = numberOption(dataset.scrollShadowOffset, 0);
      if (nextSize !== size) {
        size = nextSize;
        root.style.setProperty('--scroll-shadow-size', `${size}px`);
      }
      if (nextOffset !== offset) {
        offset = nextOffset;
        root.style.setProperty('--scroll-shadow-offset', `${offset}px`);
      }

      const requested = dataset.scrollShadowVisibility;
      const automatic = dataset.scrollShadowEnabled !== 'false' && !visibilityOptions.includes(requested);
      const mode = automatic ? 'auto' : 'manual';
      if (dataset.scrollShadowMode !== mode) dataset.scrollShadowMode = mode;

      const vertical = orientation === 'vertical';
      const before = vertical ? 'top' : 'left';
      const after = vertical ? 'bottom' : 'right';
      let visibility = visibilityOptions.includes(requested) ? requested : 'none';
      if (automatic) {
        const position = vertical ? root.scrollTop : Math.abs(root.scrollLeft);
        const viewport = vertical ? root.clientHeight : root.clientWidth;
        const extent = vertical ? root.scrollHeight : root.scrollWidth;
        const hasBefore = position > offset;
        const hasAfter = position + viewport + offset < extent - 1;
        visibility = hasBefore ? (hasAfter ? 'both' : before) : (hasAfter ? after : 'none');
      }

      const state = `${orientation}:${mode}:${visibility}`;
      if (state === lastState) return;
      lastState = state;

      for (const name of scrollAttributes) root.removeAttribute(name);
      if (visibility === 'both') {
        root.setAttribute(`data-${before}-${after}-scroll`, 'true');
      } else if (automatic) {
        root.setAttribute(`data-${before}-scroll`, String(visibility === before));
        root.setAttribute(`data-${after}-scroll`, String(visibility === after));
      } else if (visibility !== 'none') {
        root.setAttribute(`data-${visibility}-scroll`, 'true');
      }

      if (automatic) {
        root.dispatchEvent(new CustomEvent('jds:scroll-shadow-visibility-change', {
          bubbles: true,
          detail: {visibility},
        }));
      }
    }

    function schedule() {
      if (frame === null) frame = requestAnimationFrame(update);
    }

    const resize = new ResizeObserver(schedule);
    function observeChildren() {
      for (const child of children) {
        if (child.parentElement === root) continue;
        resize.unobserve(child);
        children.delete(child);
      }
      for (const child of root.children) {
        if (children.has(child)) continue;
        resize.observe(child);
        children.add(child);
      }
    }
    resize.observe(root);
    observeChildren();

    const options = ['data-orientation', 'data-scroll-shadow-size', 'data-scroll-shadow-offset',
      'data-scroll-shadow-enabled', 'data-scroll-shadow-visibility'];
    const mutation = new MutationObserver(records => {
      if (records.some(record => record.target === root && record.type === 'childList')) observeChildren();
      schedule();
    });
    mutation.observe(root, {
      subtree: true,
      childList: true,
      characterData: true,
      attributes: true,
      attributeFilter: ['class', 'style', 'dir', 'hidden', ...options],
    });
    root.addEventListener('scroll', schedule, {passive: true});
    root.addEventListener('load', schedule, true);
    window.addEventListener('resize', schedule);
    document.fonts?.addEventListener('loadingdone', schedule);
    schedule();

    instances.set(root, () => {
      resize.disconnect();
      mutation.disconnect();
      root.removeEventListener('scroll', schedule);
      root.removeEventListener('load', schedule, true);
      window.removeEventListener('resize', schedule);
      document.fonts?.removeEventListener('loadingdone', schedule);
      if (frame !== null) cancelAnimationFrame(frame);
      instances.delete(root);
    });
  }

  function visit(node) {
    if (!(node instanceof Element)) return;
    const sync = root => root.isConnected ? connect(root) : instances.get(root)?.();
    if (node.matches(selector)) sync(node);
    node.querySelectorAll(selector).forEach(sync);
  }

  visit(document.documentElement);
  new MutationObserver(records => {
    for (const {addedNodes, removedNodes} of records) {
      addedNodes.forEach(visit);
      removedNodes.forEach(visit);
    }
  }).observe(document.documentElement, {subtree: true, childList: true});
})();
