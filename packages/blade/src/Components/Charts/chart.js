(() => {
  const selector = '[data-jds-chart]';
  const pointSelector = '[data-chart-index]';
  const controllers = new WeakMap();
  const clamp = (value, max) => Math.max(0, Math.min(value, Math.max(0, max)));

  function readPoint(point) {
    let values = [];
    try {
      const parsed = JSON.parse(point.dataset.chartValues ?? '[]');
      if (Array.isArray(parsed)) values = parsed.filter(row => row && typeof row === 'object' && !Array.isArray(row));
    } catch {}
    return {index: Number(point.dataset.chartIndex), label: point.dataset.chartLabel ?? '', values};
  }

  function setup(root) {
    if (controllers.has(root)) return;
    const owns = element => element?.closest?.(selector) === root;
    const plot = [...root.querySelectorAll('.jds-chart__plot')].find(owns) ?? root;
    const tooltip = [...plot.querySelectorAll('[data-chart-tooltip-auto]')].find(owns);
    const hits = [...plot.querySelectorAll(pointSelector)].filter(owns);
    const points = new Map();
    hits.forEach(hit => {
      const index = Number(hit.dataset.chartIndex);
      if (!Number.isSafeInteger(index) || index < 0) return;
      const existing = points.get(index);
      if (!existing || (!existing.hasAttribute('data-chart-values') && hit.hasAttribute('data-chart-values'))) points.set(index, hit);
      hit.setAttribute('tabindex', '-1');
    });
    const indices = [...points.keys()].sort((a, b) => a - b);
    const abort = new AbortController();
    const options = {signal: abort.signal};
    let active = null;
    let source = '';
    let coordinate = null;
    let formatter;
    try {
      formatter = new Intl.NumberFormat(tooltip?.lang || root.closest('[lang]')?.lang || undefined, {
        maximumFractionDigits: Number(tooltip?.dataset.chartFractionDigits ?? 2),
      });
    } catch { formatter = new Intl.NumberFormat(undefined, {maximumFractionDigits: 2}); }
    const displayValue = row => row.formattedValue ?? (
      typeof row.value === 'number' ? formatter.format(row.value) : row.value ?? '—'
    );
    const parts = (name, tag = 'span') => {
      const element = document.createElement(tag);
      element.className = 'jds-chart-tooltip__' + name;
      element.dataset.slot = 'chart-tooltip-' + name;
      return element;
    };
    const id = tooltip?.id || (tooltip && (tooltip.id = 'jds-chart-tooltip-' + (++setup.count)));
    tooltip?.setAttribute('data-chart-floating', '');

    function focusable(index) {
      points.forEach((hit, key) => hit.setAttribute('tabindex', key === index ? '0' : '-1'));
    }
    focusable(indices[0]);
    points.forEach(point => {
      if (point.hasAttribute('aria-label') || point.hasAttribute('aria-labelledby')) return;
      const {label, values} = readPoint(point);
      const name = [label, ...values.map(row => [row.label, displayValue(row)].filter(Boolean).join(': '))].filter(Boolean).join(', ');
      if (name) point.setAttribute('aria-label', name);
    });

    function place() {
      if (!tooltip || tooltip.hidden || active === null) return;
      const hit = points.get(active);
      const anchor = hit.querySelector('[data-chart-anchor]') ?? hit;
      const bounds = plot.getBoundingClientRect();
      const point = anchor.getBoundingClientRect();
      const scaleX = bounds.width / plot.offsetWidth || 1;
      const scaleY = bounds.height / plot.offsetHeight || 1;
      const x = ((coordinate?.x ?? point.left + point.width / 2) - bounds.left) / scaleX;
      const y = ((coordinate?.y ?? point.top + point.height / 2) - bounds.top) / scaleY;
      const w = tooltip.offsetWidth;
      const h = tooltip.offsetHeight;
      const gap = 10;
      tooltip.style.left = clamp(x + w + gap > plot.clientWidth ? x - w - gap : x + gap, plot.clientWidth - w) + 'px';
      tooltip.style.top = clamp(y + h + gap > plot.clientHeight ? y - h - gap : y + gap, plot.clientHeight - h) + 'px';
    }

    function render(detail) {
      if (!tooltip || tooltip.hasAttribute('data-chart-tooltip-inactive')) return;
      const fragment = document.createDocumentFragment();
      if (detail.label && !tooltip.hasAttribute('data-chart-hide-label')) {
        const header = parts('header', 'div');
        header.textContent = detail.label;
        fragment.append(header);
      }
      detail.values.forEach((row, index) => {
        const item = parts('item', 'div');
        if (tooltip.dataset.chartIndicator !== 'none') {
          const indicator = parts('indicator');
          indicator.setAttribute('aria-hidden', 'true');
          indicator.style.setProperty('--jds-chart-indicator', row.color || 'var(--jds-chart-' + ((index % 6) + 1) + ')');
          item.append(indicator);
        }
        const label = parts('label');
        label.textContent = row.label ?? '';
        const value = parts('value');
        value.textContent = (tooltip.dataset.chartValuePrefix ?? '') + displayValue(row) + (tooltip.dataset.chartValueSuffix ?? '');
        item.append(label, value);
        fragment.append(item);
      });
      tooltip.replaceChildren(fragment);
      tooltip.hidden = !tooltip.firstChild;
    }

    function update(index, nextSource = 'api', nextCoordinate = null) {
      if (index !== null && !points.has(index)) return false;
      const changed = active !== index;
      active = index;
      source = index === null ? '' : nextSource;
      coordinate = nextCoordinate;
      if (changed) {
        hits.forEach(hit => {
          const selected = index !== null && Number(hit.dataset.chartIndex) === index;
          if (selected) hit.dataset.chartActive = 'true';
          else delete hit.dataset.chartActive;
        });
        points.forEach(hit => {
          if (!id) return;
          const description = (hit.getAttribute('aria-describedby') ?? '').split(/\s+/).filter(value => value && value !== id);
          if (description.length) hit.setAttribute('aria-describedby', description.join(' '));
          else hit.removeAttribute('aria-describedby');
        });
        const detail = index === null ? {index: null, label: '', values: []} : readPoint(points.get(index));
        if (index === null) {
          delete root.dataset.activeIndex;
          if (tooltip) tooltip.hidden = true;
        } else {
          root.dataset.activeIndex = index;
          render(detail);
        }
        root.dispatchEvent(new CustomEvent('jds:chart:change', {bubbles: true, detail}));
      }
      if (index !== null && nextSource === 'keyboard' && tooltip && !tooltip.hidden) {
        const hit = points.get(index);
        const ids = new Set((hit.getAttribute('aria-describedby') ?? '').split(/\s+/).filter(Boolean));
        ids.add(id);
        hit.setAttribute('aria-describedby', [...ids].join(' '));
      }
      place();
      return true;
    }

    const findHit = event => {
      const hit = event.target.closest?.(pointSelector);
      return owns(hit) && plot.contains(hit) ? hit : null;
    };
    plot.addEventListener('pointermove', event => {
      if (event.pointerType === 'touch') return;
      const hit = findHit(event);
      if (hit) update(Number(hit.dataset.chartIndex), 'pointer', {x: event.clientX, y: event.clientY});
      else if (source === 'pointer') update(null);
    }, options);
    plot.addEventListener('pointerleave', () => {
      if (source === 'pointer') update(null);
    }, options);
    plot.addEventListener('pointerdown', event => {
      if (event.pointerType !== 'touch') return;
      const hit = findHit(event);
      if (hit) update(Number(hit.dataset.chartIndex), 'touch', {x: event.clientX, y: event.clientY});
    }, options);
    document.addEventListener('pointerdown', event => {
      if (source === 'touch' && !root.contains(event.target)) update(null);
    }, options);
    plot.addEventListener('focusin', event => {
      const hit = findHit(event);
      if (!hit) return;
      const index = Number(hit.dataset.chartIndex);
      focusable(index);
      if (source !== 'touch') update(index, 'keyboard');
    }, options);
    plot.addEventListener('focusout', event => {
      if (source === 'keyboard' && !owns(event.relatedTarget?.closest?.(pointSelector))) update(null);
    }, options);
    root.addEventListener('keydown', event => {
      const hit = findHit(event);
      if (!hit) return;
      if (event.key === 'Escape' && active !== null) {
        event.preventDefault();
        event.stopPropagation();
        update(null);
        return;
      }
      const current = indices.indexOf(Number(hit.dataset.chartIndex));
      let next = current;
      if (['ArrowRight', 'ArrowDown'].includes(event.key)) next = Math.min(indices.length - 1, current + 1);
      else if (['ArrowLeft', 'ArrowUp'].includes(event.key)) next = Math.max(0, current - 1);
      else if (event.key === 'Home') next = 0;
      else if (event.key === 'End') next = indices.length - 1;
      else return;
      event.preventDefault();
      const index = indices[next];
      if (points.has(index)) {
        points.get(index).focus({preventScroll: true});
        update(index, 'keyboard');
      }
    }, options);
    const resize = new ResizeObserver(place);
    resize.observe(plot);
    Object.defineProperties(root, {
      select: {configurable: true, value: index => Number.isSafeInteger(index) && update(index)},
      clear: {configurable: true, value: () => update(null)},
      activeIndex: {configurable: true, get: () => active},
    });
    controllers.set(root, () => {
      abort.abort();
      resize.disconnect();
      update(null);
      controllers.delete(root);
    });
  }
  setup.count = 0;

  const visit = (node, action) => {
    if (!(node instanceof Element)) return;
    if (node.matches(selector)) action(node);
    node.querySelectorAll(selector).forEach(action);
  };
  function init() {
    document.querySelectorAll(selector).forEach(setup);
    new MutationObserver(records => {
      records.forEach(({addedNodes, removedNodes}) => {
        removedNodes.forEach(node => visit(node, root => { if (!root.isConnected) controllers.get(root)?.(); }));
        addedNodes.forEach(node => visit(node, root => { if (root.isConnected) setup(root); }));
      });
    }).observe(document.body, {childList: true, subtree: true});
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init, {once: true});
  else init();
})();
