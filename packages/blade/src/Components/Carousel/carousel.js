(() => {
  const slot = name => `[data-slot="carousel${name ? `-${name}` : ''}"]`;
  const selector = slot();
  const initialized = new WeakMap();
  const idPrefix = Math.random().toString(36).slice(2);
  let idCount = 0;
  const newId = () => `jds-carousel-${idPrefix}-${++idCount}`;
  const clamp = (value, lower, upper) => Math.min(upper, Math.max(lower, value));

  function initialize(root) {
    if (initialized.has(root)) return;
    const own = name => [...root.querySelectorAll(slot(name))].filter(node => node.closest(selector) === root);
    const viewport = own('viewport')[0];
    const content = own('content')[0];
    if (!viewport || !content) return;

    const abort = new AbortController();
    const listen = (element, type, callback, options) => element?.addEventListener(type, callback, {...options, signal: abort.signal});
    const motion = matchMedia('(prefers-reduced-motion: reduce)');
    const lessMotion = () => motion.matches || root.dataset.reduceMotion === 'true';
    const nativeScrollEnd = 'onscrollend' in viewport;
    const playback = own('playback')[0];
    const status = own('status')[0];
    const delay = Number(root.dataset.autoplayDelay) || 4000;
    const loop = root.dataset.loop === 'true';
    let items = [];
    let snaps = [];
    let index = Math.max(0, Number(root.dataset.selectedIndex) || 0);
    let measured = false;
    let programmaticScroll = false;
    let settleTimer;
    let playbackTimer;
    let scrollFrame;
    let pointer;
    let skipClick = false;
    let hovered = false;
    let intersecting = false;
    let playing = !!playback && !lessMotion();
    let rtl = false;
    let rotationClick;
    let cycle = 0;
    let itemCenters = [];
    let viewportWidth = 0;
    let loopOffset = 0;
    let loopTarget = 0;
    let loopFrame;

    const direction = () => rtl ? -1 : 1;
    const offset = () => cycle ? loopOffset : viewport.scrollLeft * direction();
    const maxOffset = () => Math.max(0, viewport.scrollWidth - viewport.clientWidth);
    const logicalStart = (rect, container) => rtl ? container.right - rect.right : rect.left - container.left;
    const nearestCopy = (point, origin) => cycle ? point + Math.round((origin - point) / cycle) * cycle : point;
    const closestSnap = x => snaps.reduce((best, point, itemIndex) =>
      Math.abs(nearestCopy(point.offset, x) - x) < Math.abs(nearestCopy(snaps[best].offset, x) - x) ? itemIndex : best, 0);
    const scrollToOffset = (distance, behavior = 'instant') => viewport.scrollTo({left: distance * direction(), behavior});
    const canPrevious = () => snaps.length > 1 && (index > 0 || loop);
    const canNext = () => snaps.length > 1 && (index < snaps.length - 1 || loop);

    function setButtonDisabled(button, disabled) {
      button.setAttribute('aria-disabled', String(disabled));
      if (disabled) button.dataset.disabled = 'true';
      else delete button.dataset.disabled;
      if (viewport.id) button.setAttribute('aria-controls', viewport.id);
    }

    function keepThumbnailVisible(button) {
      const group = button?.closest(slot('thumbnails'));
      if (!group || group.scrollWidth <= group.clientWidth) return;
      const clip = group.getBoundingClientRect();
      const rect = button.getBoundingClientRect();
      const safeArea = parseFloat(getComputedStyle(group).paddingInlineStart) + 24;
      if (rect.left < clip.left + safeArea || rect.right > clip.right - safeArea) {
        group.scrollBy({left: (rect.left + rect.right - clip.left - clip.right) / 2, behavior: lessMotion() ? 'instant' : 'smooth'});
      }
    }

    function updateVisibility() {
      const clip = viewport.getBoundingClientRect();
      for (const item of items) {
        const rect = item.getBoundingClientRect();
        const onScreen = rect.right > clip.left + 1 && rect.left < clip.right - 1;
        // Never hide a focused element; Tab remains meaningful at slide boundaries.
        item.inert = !onScreen && !item.contains(document.activeElement);
      }
    }

    function syncControls(revealThumbnail = false) {
      root.dataset.selectedIndex = index;
      own('previous').forEach(button => setButtonDisabled(button, !canPrevious()));
      own('next').forEach(button => setButtonDisabled(button, !canNext()));
      for (const button of own('dot')) {
        const selected = Number(button.dataset.index) === index;
        button.dataset.selected = String(selected);
        if (selected) button.setAttribute('aria-current', 'true');
        else button.removeAttribute('aria-current');
      }
      const tabs = own('thumbnail');
      const useTabs = tabs.length > 0 && snaps.length === items.length;
      for (const group of own('thumbnails')) group.setAttribute('role', useTabs ? 'tablist' : 'group');
      const selectedTab = tabs.find(button => Number(button.dataset.snapIndex) === index && !button.disabled);
      const firstTab = tabs.find(button => button.hasAttribute('data-snap-index') && !button.disabled);
      const tabsByPanel = new Map(tabs.map(button => [button.getAttribute('aria-controls'), button]));
      for (const button of tabs) {
        const selected = button === selectedTab;
        button.dataset.selected = String(selected);
        if (useTabs) {
          button.setAttribute('role', 'tab');
          button.setAttribute('aria-selected', String(selected));
          button.removeAttribute('aria-current');
          button.tabIndex = button === (selectedTab ?? firstTab) ? 0 : -1;
        } else {
          button.removeAttribute('role');
          button.removeAttribute('aria-selected');
          if (selected) button.setAttribute('aria-current', 'true');
          else button.removeAttribute('aria-current');
          button.tabIndex = button.hasAttribute('data-snap-index') ? 0 : -1;
        }
      }
      for (const [itemIndex, item] of items.entries()) {
        const tab = useTabs && tabsByPanel.get(item.id);
        if (tab) {
          item.setAttribute('role', 'tabpanel');
          item.setAttribute('aria-labelledby', tab.id);
          item.removeAttribute('aria-roledescription');
        } else if (item.getAttribute('role') === 'tabpanel') {
          item.setAttribute('role', 'group');
          item.removeAttribute('aria-labelledby');
          item.setAttribute('aria-roledescription', '슬라이드');
        }
        item.toggleAttribute('data-selected', itemIndex === snaps[index]?.itemIndex);
      }
      if (revealThumbnail) keepThumbnailVisible(selectedTab);
      updateVisibility();
    }

    function buildDots() {
      for (const group of own('dots')) {
        group.hidden = snaps.length < 2;
        const buttons = [...group.children].filter(child => child.matches(slot('dot')));
        if (buttons.length === snaps.length && !group.hidden) {
          buttons.forEach((button, i) => button.setAttribute('aria-controls', items[snaps[i].itemIndex].id));
          continue;
        }
        buttons.forEach(button => button.remove());
        if (group.hidden) continue;
        const template = group.querySelector(slot('dot-content'));
        const fragment = document.createDocumentFragment();
        snaps.forEach((point, itemIndex) => {
          const button = document.createElement('button');
          button.type = 'button';
          button.className = 'jds-carousel__dot';
          button.dataset.slot = 'carousel-dot';
          button.dataset.index = itemIndex;
          button.setAttribute('aria-label', `${itemIndex + 1}번 페이지`);
          button.setAttribute('aria-controls', items[point.itemIndex].id);
          if (template) {
            button.dataset.custom = 'true';
            const decoration = document.createElement('span');
            decoration.setAttribute('aria-hidden', 'true');
            decoration.append(template.content.cloneNode(true));
            button.append(decoration);
          }
          fragment.append(button);
        });
        group.append(fragment);
      }
    }

    function refreshPlayback() {
      clearTimeout(playbackTimer);
      if (!playback) return;
      playback.hidden = snaps.length < 2;
      playback.textContent = playing ? '자동 재생 일시 정지' : '자동 재생 시작';
      if (status) status.setAttribute('aria-live', playing ? 'off' : 'polite');
      if (!playing || hovered || pointer || !intersecting || document.hidden || snaps.length < 2) return;
      playbackTimer = setTimeout(() => {
        if (!canNext()) {
          playing = false;
          refreshPlayback();
          return;
        }
        go(index + 1, true, loop);
      }, delay);
    }

    function changeIndex(next, notify) {
      const previous = index;
      index = next;
      syncControls(next !== previous);
      if (notify && next !== previous) {
        if (status && !playing) status.textContent = `${next + 1} / ${snaps.length}`;
        root.dispatchEvent(new CustomEvent('change', {bubbles: true, detail: {selectedIndex: next}}));
      }
    }

    function finishScroll() {
      clearTimeout(settleTimer);
      programmaticScroll = false;
      if (cycle || pointer || !snaps.length) return;
      const next = closestSnap(offset());
      if (next === index) return;
      changeIndex(next, true);
      refreshPlayback();
    }

    function renderLoop(distance) {
      loopOffset = distance;
      content.style.setProperty('--jds-carousel-track-offset', `${-distance * direction()}px`);
      const center = distance + viewportWidth / 2;
      for (const [itemIndex, item] of items.entries()) {
        const base = itemCenters[itemIndex];
        // Move each existing item to the closest turn of the track while it is offscreen.
        const shift = (nearestCopy(base, center) - base) * direction();
        item.style.setProperty('--jds-carousel-item-offset', `${shift}px`);
      }
    }

    function moveLoop(destination, immediate) {
      cancelAnimationFrame(loopFrame);
      loopTarget = destination;
      const start = loopOffset;
      const startTime = performance.now();
      const settle = () => {
        loopTarget = destination - Math.floor(destination / cycle) * cycle;
        renderLoop(loopTarget);
        updateVisibility();
      };
      if (immediate || Math.abs(destination - start) < 1) {
        settle();
        return;
      }
      const advance = time => {
        const progress = Math.min(1, (time - startTime) / 520);
        if (progress >= 1) {
          settle();
          return;
        }
        renderLoop(start + (destination - start) * (1 - (1 - progress) ** 3));
        updateVisibility();
        loopFrame = requestAnimationFrame(advance);
      };
      loopFrame = requestAnimationFrame(advance);
    }

    function go(value, notify = false, wrap = false, instant = false) {
      if (!snaps.length || !Number.isFinite(Number(value))) return;
      const requested = Math.trunc(Number(value));
      const outside = requested < 0 || requested >= snaps.length;
      const next = wrap ? (requested % snaps.length + snaps.length) % snaps.length : clamp(requested, 0, snaps.length - 1);
      const destination = snaps[next].offset;
      const immediate = instant || lessMotion();
      if (cycle) {
        const turn = Math.round((loopTarget - snaps[index].offset) / cycle) + Math.floor(requested / snaps.length);
        const end = wrap ? destination + turn * cycle : nearestCopy(destination, loopOffset);
        changeIndex(next, notify);
        moveLoop(end, immediate);
        refreshPlayback();
        return;
      }
      const jump = immediate || outside && wrap;
      programmaticScroll = !jump && Math.abs(offset() - destination) > 1;
      changeIndex(next, notify);
      scrollToOffset(destination, jump ? 'instant' : 'smooth');
      clearTimeout(settleTimer);
      if (!nativeScrollEnd && programmaticScroll) settleTimer = setTimeout(finishScroll, 160);
      refreshPlayback();
    }

    const resize = new ResizeObserver(measure);
    function measure() {
      viewportWidth = viewport.clientWidth;
      if (!viewportWidth) return;
      const previousItem = measured ? items[snaps[index]?.itemIndex] : undefined;
      const wasLooping = cycle > 0;
      cancelAnimationFrame(loopFrame);
      cycle = 0;
      loopOffset = 0;
      loopTarget = 0;
      content.style.removeProperty('--jds-carousel-track-offset');
      items.forEach(item => item.style.removeProperty('--jds-carousel-item-offset'));
      rtl = getComputedStyle(viewport).direction === 'rtl';
      const newItems = [...content.children].filter(item => item.matches(slot('item')));
      items.filter(item => !newItems.includes(item)).forEach(item => resize.unobserve(item));
      newItems.filter(item => !items.includes(item)).forEach(item => resize.observe(item));
      items = newItems;
      const rect = viewport.getBoundingClientRect();
      const left = offset();
      const limit = maxOffset();
      const positions = items.map(item => {
        const itemRect = item.getBoundingClientRect();
        return {start: logicalStart(itemRect, rect) + left, width: itemRect.width};
      });
      if (loop && positions.length > 1) {
        const last = positions.at(-1);
        const columnGap = getComputedStyle(content).columnGap;
        const gap = (parseFloat(columnGap) || 0) * (columnGap.endsWith('%') ? content.clientWidth / 100 : 1);
        const length = last.start + last.width - positions[0].start + gap;
        const widest = Math.max(...positions.map(point => point.width));
        if (length >= viewportWidth + widest - 1) {
          cycle = length;
          itemCenters = positions.map(point => point.start + point.width / 2);
        }
      }
      if (wasLooping !== !!cycle) {
        viewport.toggleAttribute('data-looping', !!cycle);
        if (cycle) scrollToOffset(0);
      }
      const itemPoints = [];
      snaps = [];
      items.forEach((item, itemIndex) => {
        item.id ||= newId();
        if (!item.hasAttribute('aria-label') && !item.hasAttribute('aria-labelledby')) {
          item.dataset.autoLabel = 'true';
        }
        if (item.dataset.autoLabel === 'true') item.setAttribute('aria-label', `${itemIndex + 1} / ${items.length}`);
        const distance = cycle ? positions[itemIndex].start : clamp(positions[itemIndex].start, 0, limit);
        if (!snaps.length || distance - snaps.at(-1).offset > 1) snaps.push({offset: distance, itemIndex});
        itemPoints.push(snaps.length - 1);
      });
      viewport.id ||= newId();
      for (const button of own('thumbnail')) {
        const itemIndex = Number(button.dataset.index);
        const item = items[itemIndex];
        button.id ||= newId();
        if (item) {
          button.dataset.snapIndex = itemPoints[itemIndex];
          button.setAttribute('aria-controls', item.id);
        } else {
          delete button.dataset.snapIndex;
          button.removeAttribute('aria-controls');
        }
        button.setAttribute('aria-disabled', String(!item || button.disabled));
      }
      buildDots();
      const itemIndex = items.indexOf(previousItem);
      index = itemIndex >= 0 ? itemPoints[itemIndex] : clamp(index, 0, Math.max(0, snaps.length - 1));
      if ((!pointer || cycle) && snaps.length) go(index, false, false, true);
      else syncControls();
      measured = true;
    }

    Object.defineProperties(root, {
      selectedIndex: {configurable: true, get: () => index, set: value => go(value)},
      scrollSnapCount: {configurable: true, get: () => snaps.length},
      canScrollPrev: {configurable: true, get: canPrevious},
      canScrollNext: {configurable: true, get: canNext},
      scrollToSlide: {configurable: true, value: value => go(value)},
      scrollPrev: {configurable: true, value: () => go(index - 1, false, loop)},
      scrollNext: {configurable: true, value: () => go(index + 1, false, loop)},
    });

    listen(viewport, 'scroll', () => {
      if (cycle) return;
      cancelAnimationFrame(scrollFrame);
      scrollFrame = requestAnimationFrame(() => {
        const next = !pointer && !programmaticScroll && snaps.length ? closestSnap(offset()) : index;
        if (next !== index) {
          changeIndex(next, true);
          refreshPlayback();
        } else updateVisibility();
      });
      if (!nativeScrollEnd) {
        clearTimeout(settleTimer);
        settleTimer = setTimeout(finishScroll, 160);
      }
    }, {passive: true});
    listen(viewport, 'scrollend', finishScroll);
    listen(viewport, 'wheel', () => { programmaticScroll = false; }, {passive: true});

    listen(root, 'click', event => {
      const button = event.target.closest('button');
      if (button?.closest(selector) !== root || event.defaultPrevented) return;
      if (button.getAttribute('aria-disabled') === 'true') {
        event.preventDefault();
        return;
      }
      if (button.matches(slot('previous'))) go(index - 1, true, loop);
      else if (button.matches(slot('next'))) go(index + 1, true, loop);
      else if (button.matches(slot('dot'))) go(button.dataset.index, true);
      else if (button.matches(slot('thumbnail'))) go(button.dataset.snapIndex, true);
    });

    listen(root, 'keydown', event => {
      if (event.defaultPrevented || event.altKey || event.ctrlKey || event.metaKey) return;
      const tab = event.target.matches(slot('thumbnail')) && event.target.closest(selector) === root ? event.target : null;
      if (event.target !== viewport && !tab) return;
      let next;
      const previous = rtl ? 'ArrowRight' : 'ArrowLeft';
      const forward = rtl ? 'ArrowLeft' : 'ArrowRight';
      switch (event.key) {
        case previous: next = index - 1; break;
        case forward: next = index + 1; break;
        case 'Home': next = 0; break;
        case 'End': next = snaps.length - 1; break;
        default: return;
      }
      event.preventDefault();
      go(next, true, loop);
      if (tab) own('thumbnail').find(button => Number(button.dataset.snapIndex) === index && !button.disabled)?.focus();
    });

    listen(viewport, 'pointerdown', event => {
      if (event.defaultPrevented || !event.isPrimary || event.button !== 0 || snaps.length < 2) return;
      if (!cycle && event.pointerType !== 'mouse') return;
      if (event.target.closest('input, textarea, select, button, [contenteditable]')) return;
      pointer = {id: event.pointerId, x: event.clientX, y: event.clientY, offset: offset(), index, dragging: false};
      skipClick = false;
    });
    listen(viewport, 'pointermove', event => {
      if (!pointer || event.pointerId !== pointer.id) return;
      const delta = (pointer.x - event.clientX) * direction();
      if (!pointer.dragging && Math.abs(delta) < 6) return;
      if (!pointer.dragging) {
        if (event.pointerType !== 'mouse' && Math.abs(event.clientY - pointer.y) > Math.abs(delta)) return;
        cancelAnimationFrame(loopFrame);
        pointer.dragging = true;
        pointer.offset = offset();
        programmaticScroll = false;
        viewport.dataset.dragging = 'true';
        viewport.setPointerCapture(pointer.id);
        refreshPlayback();
      }
      event.preventDefault();
      if (cycle) {
        renderLoop(pointer.offset + delta);
        updateVisibility();
      } else scrollToOffset(clamp(pointer.offset + delta, 0, maxOffset()));
    });
    function finishDrag(event) {
      if (!pointer || event.pointerId !== pointer.id) return;
      const drag = pointer;
      pointer = undefined;
      if (!drag.dragging) return;
      delete viewport.dataset.dragging;
      if (viewport.hasPointerCapture(drag.id)) viewport.releasePointerCapture(drag.id);
      const delta = (drag.x - event.clientX) * direction();
      const nearest = closestSnap(offset());
      const next = event.type === 'pointerup' && nearest === drag.index && Math.abs(delta) > 24 ? nearest + Math.sign(delta) : nearest;
      skipClick = true;
      setTimeout(() => { skipClick = false; }, 0);
      if (cycle) {
        const target = (next + snaps.length) % snaps.length;
        go(target, true);
      } else go(next, true, loop);
    }
    listen(window, 'pointerup', finishDrag);
    listen(viewport, 'pointercancel', finishDrag);
    listen(viewport, 'lostpointercapture', event => {
      if (event.target === viewport) finishDrag(event);
    });
    listen(viewport, 'dragstart', event => { if (pointer) event.preventDefault(); });
    listen(viewport, 'click', event => {
      if (skipClick) {
        event.preventDefault();
        event.stopPropagation();
        skipClick = false;
      }
    }, {capture: true});

    listen(root, 'mouseenter', () => { hovered = true; refreshPlayback(); });
    listen(root, 'mouseleave', () => { hovered = false; refreshPlayback(); });
    listen(root, 'focusin', event => {
      if (event.target.closest(selector) !== root) return;
      if (!root.contains(event.relatedTarget)) { playing = false; refreshPlayback(); }
    });
    listen(playback, 'pointerdown', () => { rotationClick = !playing; });
    listen(playback, 'click', event => {
      playing = event.detail && rotationClick !== undefined ? rotationClick : !playing;
      rotationClick = undefined;
      refreshPlayback();
    });
    listen(motion, 'change', () => {
      if (lessMotion()) {
        playing = false;
        if (cycle) moveLoop(loopTarget, true);
      }
      refreshPlayback();
    });
    listen(document, 'visibilitychange', refreshPlayback);
    const intersection = new IntersectionObserver(([entry]) => {
      intersecting = entry.isIntersecting;
      refreshPlayback();
    });
    if (playback) intersection.observe(root);
    const mutations = new MutationObserver(records => {
      if (records.some(record => record.target === content || record.target === root || record.target.matches?.(slot('thumbnails')))) measure();
    });
    mutations.observe(root, {childList: true, subtree: true});
    resize.observe(viewport);
    initialized.set(root, () => {
      abort.abort();
      resize.disconnect();
      intersection.disconnect();
      mutations.disconnect();
      clearTimeout(playbackTimer);
      clearTimeout(settleTimer);
      cancelAnimationFrame(scrollFrame);
      cancelAnimationFrame(loopFrame);
      viewport.removeAttribute('data-looping');
      content.style.removeProperty('--jds-carousel-track-offset');
      items.forEach(item => item.style.removeProperty('--jds-carousel-item-offset'));
      initialized.delete(root);
    });
    measure();
  }

  function visit(node, action) {
    if (!(node instanceof Element)) return;
    if (node.matches(selector)) action(node);
    node.querySelectorAll(selector).forEach(action);
  }
  visit(document.documentElement, initialize);
  new MutationObserver(records => {
    for (const record of records) {
      record.addedNodes.forEach(node => {
        if (node instanceof Element) {
          visit(node, initialize);
          const root = node.closest(selector);
          if (root) initialize(root);
        }
      });
      record.removedNodes.forEach(node => visit(node, root => { if (!root.isConnected) initialized.get(root)?.(); }));
    }
  }).observe(document.documentElement, {childList: true, subtree: true});
})();
