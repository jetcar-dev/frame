(() => {
  const rootSelector = '[data-slot="chat-conversation"]';
  const contentSelector = '[data-slot="chat-conversation-content"]';
  const buttonSelector = '[data-slot="chat-conversation-scroll-button"]';
  const containerSelector = '[data-slot="chat-conversation-scroll-button-container"]';
  const initialized = new WeakMap();
  const tolerance = 4;
  const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');

  function initialize(root) {
    if (initialized.has(root)) return;
    const listeners = new AbortController();
    const options = {signal: listeners.signal};
    const initialOffset = Number(root.dataset.initialOffset) || 0;
    let positioningInitially = initialOffset > 0;
    let follow = !positioningInitially;
    let inProgress = false;
    let lastTop = root.scrollTop;
    let touchY;
    let height;
    let viewportHeight;
    let observedContent;

    const ownedParts = selector => Array.from(root.querySelectorAll(selector))
      .filter(part => part.closest(rootSelector) === root);
    const hasOverflow = () => root.scrollHeight - root.clientHeight > tolerance;
    const atBottom = () => root.scrollHeight - root.clientHeight - root.scrollTop <= tolerance;

    function moveFocus() {
      if (!root.hasAttribute('tabindex')) {
        root.tabIndex = -1;
        root.addEventListener('blur', () => root.removeAttribute('tabindex'), {...options, once: true});
      }
      root.focus({preventScroll: true});
    }

    function reflect() {
      const overflow = hasOverflow();
      const bottom = atBottom();
      root.dataset.hasOverflow = String(overflow);
      root.dataset.atBottom = String(bottom);
      for (const button of ownedParts(buttonSelector)) {
        const container = button.closest(containerSelector);
        const visible = overflow && !bottom;
        if (!visible && root.ownerDocument.activeElement === button) moveFocus();
        button.disabled = !visible || button.dataset.conversationDisabled === 'true';
        if (button.disabled) button.dataset.disabled = 'true';
        else delete button.dataset.disabled;
        container.dataset.state = visible ? 'visible' : 'hidden';
        container.setAttribute('aria-hidden', String(!visible));
      }
    }

    function rememberSize() {
      height = root.scrollHeight;
      viewportHeight = root.clientHeight;
    }

    function applyInitialOffset() {
      root.scrollTo({top: root.scrollHeight - root.clientHeight - initialOffset, behavior: 'instant'});
      lastTop = root.scrollTop;
      reflect();
    }

    function scrollToBottom(behavior = 'smooth') {
      positioningInitially = false;
      follow = true;
      const smooth = behavior === 'smooth' && !reducedMotion.matches
        && !root.closest('[data-reduce-motion="true"]');
      inProgress = smooth && !atBottom();
      root.scrollTo({top: root.scrollHeight, behavior: smooth ? 'smooth' : 'instant'});
      lastTop = root.scrollTop;
      rememberSize();
      reflect();
    }

    function interrupt() {
      follow = false;
      if (!inProgress) return;
      inProgress = false;
      lastTop = root.scrollTop;
      root.scrollTo({top: lastTop, behavior: 'instant'});
    }

    function onResize() {
      if (height === root.scrollHeight && viewportHeight === root.clientHeight) return;
      if (positioningInitially) {
        rememberSize();
        applyInitialOffset();
        return;
      }
      if (!atBottom() && root.scrollTop < lastTop - 1) interrupt();
      rememberSize();
      if (follow) scrollToBottom(root.dataset.resize);
      else reflect();
    }

    if (!root.hasAttribute('tabindex')) root.tabIndex = 0;

    Object.defineProperties(root, {
      atBottom: {configurable: true, get: atBottom},
      hasOverflow: {configurable: true, get: hasOverflow},
      busy: {
        configurable: true,
        get: () => root.getAttribute('aria-busy') === 'true',
        set: value => root.setAttribute('aria-busy', String(Boolean(value))),
      },
      scrollToBottom: {configurable: true, value: scrollToBottom},
    });

    root.addEventListener('scroll', () => {
      const bottom = atBottom();
      if (inProgress && (bottom || root.scrollTop < lastTop - 1)) inProgress = false;
      if (!inProgress && !positioningInitially) follow = bottom;
      lastTop = root.scrollTop;
      reflect();
    }, {...options, passive: true});

    root.addEventListener('pointerdown', () => { positioningInitially = false; }, {...options, passive: true});

    root.addEventListener('wheel', event => {
      positioningInitially = false;
      if (event.deltaY < 0 && hasOverflow()) interrupt();
    }, {...options, passive: true});

    root.addEventListener('touchstart', event => {
      touchY = event.touches[0]?.clientY;
    }, {...options, passive: true});

    root.addEventListener('touchmove', event => {
      const next = event.touches[0]?.clientY;
      if (next > touchY && hasOverflow()) interrupt();
      touchY = next;
    }, {...options, passive: true});

    root.addEventListener('keydown', event => {
      positioningInitially = false;
      if (event.target === root && ['ArrowUp', 'PageUp', 'Home'].includes(event.key) && hasOverflow()) interrupt();
    }, options);

    root.addEventListener('click', event => {
      const button = event.target.closest?.(buttonSelector);
      if (!event.defaultPrevented && button?.closest(rootSelector) === root && !button.disabled) scrollToBottom();
    }, options);

    const resizeObserver = new ResizeObserver(onResize);
    resizeObserver.observe(root);
    const observeContent = () => {
      const content = ownedParts(contentSelector)[0];
      if (content === observedContent) return;
      if (observedContent) resizeObserver.unobserve(observedContent);
      if (content) resizeObserver.observe(content);
      observedContent = content;
    };
    observeContent();

    const mutations = new MutationObserver(() => {
      observeContent();
      onResize();
      reflect();
    });
    mutations.observe(root, {childList: true, subtree: true, characterData: true});

    rememberSize();
    const frame = requestAnimationFrame(() => {
      if (positioningInitially) applyInitialOffset();
      else if (initialOffset === 0) scrollToBottom(root.dataset.initial);
    });
    initialized.set(root, () => {
      cancelAnimationFrame(frame);
      listeners.abort();
      mutations.disconnect();
      resizeObserver.disconnect();
      initialized.delete(root);
    });
  }

  function visit(node, callback) {
    if (!(node instanceof Element)) return;
    if (node.matches(rootSelector)) callback(node);
    node.querySelectorAll(rootSelector).forEach(callback);
  }

  function start() {
    visit(document.documentElement, initialize);
    new MutationObserver(records => {
      for (const {addedNodes, removedNodes} of records) {
        addedNodes.forEach(node => visit(node, initialize));
        removedNodes.forEach(node => visit(node, root => {
          if (!root.isConnected) initialized.get(root)?.();
        }));
      }
    }).observe(document.documentElement, {childList: true, subtree: true});
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, {once: true});
  else start();
})();
