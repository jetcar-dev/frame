(() => {
  const selector = '[data-slot="kpi-chart"][data-jds-kpi-points]';
  const states = new WeakMap();
  let touchChart = null;

  function chartState(chart) {
    if (states.has(chart)) return states.get(chart);
    const tooltip = chart.querySelector(':scope > [data-slot="kpi-chart-tooltip"]');
    const plot = chart.querySelector(':scope > [data-slot="kpi-plot"]');
    const guide = plot?.querySelector('[data-kpi-chart-guide]');
    const width = plot?.viewBox.baseVal.width;
    const height = plot?.viewBox.baseVal.height;
    const dot = chart.querySelector('[data-kpi-chart-dot]');
    const header = tooltip?.querySelector('[data-slot="chart-tooltip-header"]');
    const value = tooltip?.querySelector('[data-slot="chart-tooltip-value"]');
    const number = value?.querySelector('[data-slot="number-value"]');
    let points;
    try { points = JSON.parse(chart.dataset.jdsKpiPoints); } catch { return null; }
    if (!tooltip || !guide || !width || !height || !Array.isArray(points) || !points.length) return null;
    const state = {tooltip, guide, dot, header, value, number, width, height, points, index: 0};
    states.set(chart, state);
    return state;
  }

  function activate(chart, state, index) {
    const point = state.points[index];
    state.index = index;
    if (state.header) state.header.textContent = point.label;
    if (state.number) state.number.value = point.value;
    else if (state.value) state.value.textContent = point.value.toLocaleString();
    state.tooltip.hidden = false;
    const x = point.x / state.width * chart.clientWidth;
    const tooltipWidth = state.tooltip.offsetWidth;
    const preferred = x + 8 + tooltipWidth > chart.clientWidth ? x - tooltipWidth - 8 : x + 8;
    chart.style.setProperty('--jds-kpi-chart-tip-position', `${Math.max(0, Math.min(preferred, chart.clientWidth - tooltipWidth))}px`);
    state.guide.setAttribute('x1', point.x);
    state.guide.setAttribute('x2', point.x);
    state.guide.setAttribute('visibility', 'visible');
    if (state.dot) {
      state.dot.setAttribute('cx', `${point.x / state.width * 100}%`);
      state.dot.setAttribute('cy', `${point.y / state.height * 100}%`);
      state.dot.setAttribute('visibility', 'visible');
    }
  }

  function reset(state) {
    state.tooltip.hidden = true;
    state.guide.setAttribute('visibility', 'hidden');
    state.dot?.setAttribute('visibility', 'hidden');
  }

  function target(event) { return event.target.closest?.(selector); }

  function trackPointer(event) {
    const chart = target(event);
    const state = chart && chartState(chart);
    if (!state) return;
    const rect = chart.getBoundingClientRect();
    if (!rect.width) return;
    const x = (event.clientX - rect.left) / rect.width * state.width;
    let nearest = 0;
    for (let i = 1; i < state.points.length; i++) {
      if (Math.abs(state.points[i].x - x) < Math.abs(state.points[nearest].x - x)) nearest = i;
    }
    if (nearest !== state.index || state.tooltip.hidden) activate(chart, state, nearest);
  }

  document.addEventListener('pointermove', event => {
    if (event.pointerType !== 'touch') trackPointer(event);
  });

  document.addEventListener('pointerdown', event => {
    const chart = target(event);
    if (touchChart && touchChart !== chart) {
      const state = states.get(touchChart);
      if (state) reset(state);
      touchChart = null;
    }
    if (event.pointerType === 'touch' && chart) {
      touchChart = chart;
      trackPointer(event);
    }
  });

  document.addEventListener('pointerout', (event) => {
    const chart = target(event);
    const state = chart && states.get(chart);
    if (state && event.pointerType !== 'touch' && !chart.contains(event.relatedTarget) && document.activeElement !== chart) reset(state);
  });

  document.addEventListener('focusin', (event) => {
    const chart = target(event);
    const state = chart && chartState(chart);
    if (state && chart === event.target) activate(chart, state, state.index);
  });

  document.addEventListener('focusout', (event) => {
    const chart = target(event);
    const state = chart && states.get(chart);
    if (state && !chart.contains(event.relatedTarget)) reset(state);
  });

  document.addEventListener('keydown', (event) => {
    const chart = target(event);
    const state = chart && chartState(chart);
    if (!state || chart !== event.target) return;
    const last = state.points.length - 1;
    let index;
    if (event.key === 'Escape' && !state.tooltip.hidden) {
      event.preventDefault();
      reset(state);
      return;
    }
    if (event.key === 'ArrowLeft') index = Math.max(0, state.index - 1);
    else if (event.key === 'ArrowRight') index = Math.min(last, state.index + 1);
    else if (event.key === 'Home') index = 0;
    else if (event.key === 'End') index = last;
    else return;
    event.preventDefault();
    activate(chart, state, index);
  });
})();
