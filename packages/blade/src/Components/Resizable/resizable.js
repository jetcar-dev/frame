;(() => {
const selector = '[data-slot="resizable"].jds-resizable';
const toggleSelector = 'button[data-resizable-toggle]';
const mounted = new WeakMap();

function syncToggle(button, panel) {
  const expanded = panel.dataset.collapsed !== 'true';
  button.setAttribute('aria-controls', panel.id);
  button.setAttribute('aria-expanded', String(expanded));
  const label = button.querySelector('[data-resizable-label]');
  const text = expanded ? button.dataset.collapseLabel : button.dataset.expandLabel;
  if (label && text) label.textContent = text;
}

function mount(root) {
  if (mounted.has(root)) return;
  const panels = [...root.querySelectorAll(':scope > [data-slot="resizable-panel"]')];
  const handles = [...root.querySelectorAll(':scope > [data-slot="resizable-handle"]')];
  if (panels.length < 2) return;
  const vertical = root.dataset.orientation === 'vertical';
  const storageKey = root.dataset.autoSaveId && 'jds:resizable:' + root.dataset.autoSaveId;
  const saved = (() => {
    try {
      const result = JSON.parse(storageKey ? localStorage.getItem(storageKey) : 'null');
      if (Array.isArray(result) && result.length === panels.length && result.every(Number.isFinite)) return result;
    } catch { /* Persistence is optional. */ }
    return null;
  })();
  let available = 0, sizes = [], drag = null;
  const expanded = [];
  const bounds = (index) => {
    const panel = panels[index];
    const data = panel.dataset;
    const min = length(data.minSize, panel) ?? 0;
    const max = Math.max(min, length(data.maxSize, panel) ?? available);
    return {min, max, collapsed: data.collapsible === 'true' ? Math.min(min, length(data.collapsedSize, panel) ?? 0) : null};
  };

  function length(raw, panel) {
    const match = String(raw ?? '').match(/^(\d+(?:\.\d+)?)(%|px|rem|em|dvw|dvh|vw|vh)?$/);
    if (!match) return null;
    const n = Number(match[1]);
    switch (match[2]) {
      case 'px': return n;
      case 'rem': return n * parseFloat(getComputedStyle(document.documentElement).fontSize);
      case 'em': return n * parseFloat(getComputedStyle(panel).fontSize);
      case 'vw': case 'dvw': return n * innerWidth / 100;
      case 'vh': case 'dvh': return n * innerHeight / 100;
      default: return n * available / 100;
    }
  }

  function normalize(next, preferred = panels.map((_, i) => i)) {
    const limits = panels.map((_, i) => bounds(i));
    const result = next.map((size, i) => {
      const {min, max, collapsed} = limits[i];
      if (collapsed != null && size < (collapsed + min) / 2) return collapsed;
      return Math.max(min, Math.min(max, size));
    });
    let delta = available - result.reduce((a, b) => a + b, 0);
    for (const i of preferred) {
      const {min, max, collapsed} = limits[i];
      if (collapsed != null && result[i] <= collapsed) continue;
      const n = Math.max(min, Math.min(max, result[i] + delta));
      delta -= n - result[i];
      result[i] = n;
    }
    if (delta && preferred.length) {
      // Impossible combined constraints should not cause overflow or leave a blank strip.
      const sum = result.reduce((a, b) => a + b, 0);
      return sum > 0 ? result.map(size => size * available / sum) : panels.map(() => available / panels.length);
    }
    return result;
  }

  const getLayout = () => available ? sizes.map(size => Math.round(size / available * 100000) / 1000) : [];
  function emit(element, event, detail) { element.dispatchEvent(new CustomEvent(event, {bubbles: true, detail})); }
  function apply(next, notify = true) {
    const previous = sizes;
    sizes = next;
    panels.forEach((panel, i) => {
      const size = next[i];
      const {collapsed} = bounds(i);
      const isCollapsed = collapsed != null && size <= collapsed + .01;
      const wasCollapsed = panel.hasAttribute('data-collapsed');
      panel.style.flex = '0 0 ' + size + 'px';
      if (collapsed != null) panel.toggleAttribute('inert', isCollapsed && size < 1);
      if (isCollapsed) panel.dataset.collapsed = 'true';
      else delete panel.dataset.collapsed;
      if (collapsed != null && (!previous.length || isCollapsed !== wasCollapsed)) {
        document.querySelectorAll(toggleSelector).forEach(button => {
          if (button.dataset.resizableToggle === panel.id) syncToggle(button, panel);
        });
      }
      if (notify && size !== previous[i]) {
        if (isCollapsed !== wasCollapsed) emit(panel, isCollapsed ? 'resizable:collapse' : 'resizable:expand', {id: panel.id});
        emit(panel, 'resizable:resize', {id: panel.id, pixels: size, percentage: size / available * 100});
      }
    });
    handles.forEach((handle, i) => {
      if (!panels[i + 1]) return;
      const a = bounds(i), b = bounds(i + 1), total = sizes[i] + sizes[i + 1];
      const percent = value => String(Math.round(Math.max(0, Math.min(available, value)) / available * 100000) / 1000);
      handle.setAttribute('aria-orientation', vertical ? 'horizontal' : 'vertical');
      handle.setAttribute('aria-controls', panels[i].id);
      handle.setAttribute('aria-valuemin', percent(Math.min(sizes[i], Math.max(a.collapsed ?? a.min, total - b.max))));
      handle.setAttribute('aria-valuemax', percent(Math.max(sizes[i], Math.min(a.max, total - (b.collapsed ?? b.min)))));
      handle.setAttribute('aria-valuenow', percent(sizes[i]));
    });
    if (notify && sizes.some((size, i) => Math.abs(size - previous[i]) > .005)) {
      const layout = getLayout();
      emit(root, 'resizable:layout', {sizes: layout});
      try {
        if (storageKey && !drag) localStorage.setItem(storageKey, JSON.stringify(layout));
      } catch { /* Persistence is optional. */ }
    }
  }

  function measure() {
    if (!root.isConnected) return;
    const style = getComputedStyle(root);
    const padding = vertical ? parseFloat(style.paddingTop) + parseFloat(style.paddingBottom) : parseFloat(style.paddingLeft) + parseFloat(style.paddingRight);
    const next = Math.max(0, (vertical ? root.clientHeight : root.clientWidth) - padding
      - handles.reduce((sum, handle) => sum + (vertical ? handle.offsetHeight : handle.offsetWidth), 0));
    if (!next || next === available) return;
    const before = available;
    available = next;
    if (before) {
      const indices = panels.map((_, i) => i);
      const relative = i => panels[i].dataset.groupResizeBehavior !== 'preserve-pixel-size';
      const fixed = sizes.reduce((sum, size, i) => sum + (relative(i) ? 0 : size), 0);
      const ratio = Math.max(0, next - fixed) / Math.max(1, before - fixed);
      const proposed = sizes.map((size, i) => relative(i) ? size * ratio : size);
      apply(normalize(proposed, [...indices.filter(relative), ...indices.filter(i => !relative(i))]), false);
      return;
    }
    const defaults = panels.map((panel, i) => saved ? saved[i] / 100 * next : length(panel.dataset.defaultSize, panel));
    const flexible = defaults.map((size, i) => size == null ? i : -1).filter(i => i >= 0);
    const spare = (next - defaults.reduce((sum, size) => sum + (size ?? 0), 0)) / Math.max(1, flexible.length);
    apply(normalize(defaults.map(size => size ?? Math.max(0, spare)), [...new Set([...flexible, ...panels.map((_, i) => i).reverse()])]), false);
  }

  function adjust(i, delta, original = sizes) {
    if (!Number.isFinite(original[i + 1])) return;
    const total = original[i] + original[i + 1];
    const a = bounds(i), b = bounds(i + 1);
    let x = Math.max(a.collapsed ?? a.min, total - b.max, Math.min(a.max, total - (b.collapsed ?? b.min), original[i] + delta));
    if (a.collapsed != null && x < a.min) x = x < (a.min + a.collapsed) / 2 ? a.collapsed : a.min;
    if (b.collapsed != null && total - x < b.min) x = total - x < (b.min + b.collapsed) / 2 ? total - b.collapsed : total - b.min;
    if (x < (a.collapsed ?? a.min) || x > a.max || total - x < (b.collapsed ?? b.min) || total - x > b.max) return;
    const next = [...sizes];
    next[i] = x;
    next[i + 1] = total - x;
    apply(next);
  }

  const toggle = (i, j = [i, i + 1].find(index => bounds(index).collapsed != null)) => {
    if (j === undefined || !sizes.length) return false;
    const {collapsed, min} = bounds(j);
    const size = sizes[j];
    if (size > collapsed + .01) expanded[j] = size;
    const reopen = expanded[j] ?? length(panels[j].dataset.defaultSize, panels[j]) ?? available / panels.length;
    const desired = size > collapsed + .01 ? collapsed : Math.max(min, reopen);
    adjust(i, (desired - size) * (j === i ? 1 : -1));
    return sizes[j] !== size;
  };
  const start = (i, handle, event) => {
    if (event.button !== 0 || !sizes.length || drag) return;
    drag = {id: event.pointerId, index: i, handle, at: vertical ? event.clientY : event.clientX, original: [...sizes]};
    handle.dataset.pointerFocus = 'true';
    handle.focus({preventScroll: true});
    handle.setPointerCapture(event.pointerId);
    handle.dataset.dragging = 'true';
    emit(handle, 'resizable:dragging', {isDragging: true});
  };
  const finish = (handle, event) => {
    if (drag?.id !== event.pointerId) return;
    delete handle.dataset.dragging;
    drag = null;
    try {
      if (storageKey) localStorage.setItem(storageKey, JSON.stringify(getLayout()));
    } catch { /* Persistence is optional. */ }
    emit(handle, 'resizable:dragging', {isDragging: false});
  };
  const rtl = () => !vertical && getComputedStyle(root).direction === 'rtl';
  const events = new AbortController();
  const listen = (el, type, fn) => el.addEventListener(type, fn, {signal: events.signal});
  handles.forEach((handle, i) => {
    if (!panels[i + 1] || handle.getAttribute('aria-disabled') === 'true') return;
    listen(handle, 'pointerdown', event => start(i, handle, event));
    listen(handle, 'blur', () => delete handle.dataset.pointerFocus);
    listen(handle, 'dblclick', () => toggle(i));
    listen(handle, 'keydown', event => {
      if (!sizes.length || event.altKey || event.ctrlKey || event.metaKey) return;
      const forward = vertical ? 'ArrowDown' : 'ArrowRight', backward = vertical ? 'ArrowUp' : 'ArrowLeft';
      let delta;
      if (event.key === 'Home') delta = -available;
      if (event.key === 'End') delta = available;
      if (event.key === forward || event.key === backward) delta = available * (event.key === forward ? 1 : -1) * (rtl() ? -1 : 1) * .05;
      if (event.key === 'Enter') { event.preventDefault(); toggle(i); }
      if (delta !== undefined) { event.preventDefault(); adjust(i, delta); }
    });
  });
  listen(window, 'pointermove', event => {
    if (drag?.id !== event.pointerId) return;
    if (event.buttons === 0 && event.pointerType === 'mouse') {
      finish(drag.handle, event);
      return;
    }
    adjust(drag.index, ((vertical ? event.clientY : event.clientX) - drag.at) * (rtl() ? -1 : 1), drag.original);
  });
  for (const type of ['pointerup', 'pointercancel']) {
    listen(window, type, event => {
      if (drag?.id === event.pointerId) finish(drag.handle, event);
    });
  }
  root.getLayout = getLayout;
  root.togglePanel = id => {
    const index = panels.findIndex(panel => panel.id === id);
    if (index < 0 || bounds(index).collapsed == null) return false;
    return toggle(Math.min(index, panels.length - 2), index);
  };
  root.setLayout = layout => {
    if (!available || !Array.isArray(layout) || layout.length !== panels.length ||
        !layout.every(n => Number.isFinite(n) && n >= 0)) return false;
    apply(normalize(layout.map(n => n * available / 100)));
    return true;
  };
  let frame = 0;
  const resize = new ResizeObserver(() => {
    if (!frame) frame = requestAnimationFrame(() => { frame = 0; measure(); });
  });
  resize.observe(root);
  mounted.set(root, () => { cancelAnimationFrame(frame); resize.disconnect(); events.abort(); mounted.delete(root); });
  measure();
}

function visit(scope, callback) {
  if (!(scope instanceof Element || scope instanceof Document)) return;
  if (scope instanceof Element && scope.matches(selector)) callback(scope);
  scope.querySelectorAll(selector).forEach(callback);
}
visit(document, mount);
document.addEventListener('click', event => {
  const button = event.target.closest?.(toggleSelector);
  const panel = button && document.getElementById(button.dataset.resizableToggle);
  const root = panel?.parentElement;
  if (!panel?.matches('[data-slot="resizable-panel"][data-collapsible="true"]') || !root?.matches(selector)) return;
  root.togglePanel?.(panel.id);
});
function syncButtons(scope) {
  if (!(scope instanceof Element)) return;
  const update = button => {
    const panel = document.getElementById(button.dataset.resizableToggle);
    if (panel?.matches('[data-slot="resizable-panel"][data-collapsible="true"]')) syncToggle(button, panel);
  };
  if (scope.matches(toggleSelector)) update(scope);
  scope.querySelectorAll(toggleSelector).forEach(update);
}
new MutationObserver(records => {
  for (const record of records) {
    record.removedNodes.forEach(node => visit(node, root => { if (!root.isConnected) mounted.get(root)?.(); }));
    record.addedNodes.forEach(node => {
      if (node instanceof Element) {
        visit(node, mount);
        syncButtons(node);
      }
    });
  }
}).observe(document.documentElement, {childList: true, subtree: true});
})();
