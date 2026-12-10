(() => {
  const sliderSelector = '[data-slot="slider"]';
  const mounted = new WeakSet();

  function mount(slider) {
    if (mounted.has(slider)) return;

    const part = (name) => [...slider.querySelectorAll(`[data-slot="slider-${name}"]`)]
      .filter((element) => element.closest(sliderSelector) === slider);
    const [track] = part('track');
    const thumbs = part('thumb').sort((a, b) => Number(a.dataset.index) - Number(b.dataset.index));
    const inputs = thumbs.map((thumb) => thumb.querySelector('input[type="range"]'));
    if (!track || !inputs.length || inputs.some((input) => !input)) return;
    mounted.add(slider);

    const {min, max, step} = Object.fromEntries(['min', 'max', 'step'].map((key) => [key, Number(slider.dataset[key])]));
    const vertical = slider.dataset.orientation === 'vertical';
    const controlled = slider.dataset.controlled === 'true';
    const initial = inputs.map((input) => Number(input.defaultValue));
    let values = [...initial];
    let drag = null;
    let format;
    try {
      format = new Intl.NumberFormat(slider.dataset.locale || document.documentElement.lang || undefined, JSON.parse(slider.dataset.formatOptions || '{}'));
    } catch {
      format = new Intl.NumberFormat();
    }

    const percent = (value) => min === max ? 0 : (value - min) / (max - min) * 100;
    const disabled = () => slider.matches('[aria-disabled="true"], [data-disabled="true"]')
      || inputs.every((input) => input.matches(':disabled'));
    const rtl = () => getComputedStyle(track).direction === 'rtl';
    const last = () => values[values.length - 1];

    function snap(value) {
      const steps = (max - min) / step;
      const maxStep = Math.floor(steps + Number.EPSILON * Math.max(1, steps) * 4);
      const index = Math.min(Math.round((Math.max(min, Math.min(max, value)) - min) / step), maxStep);
      return Math.min(max, Number((min + index * step).toPrecision(15)));
    }

    const outputs = part('output');
    const fills = part('fill');
    const marks = part('mark');
    const indicators = [...part('step'), ...marks];

    function render() {
      const start = values.length > 1 ? values[0] : min;
      const end = last();
      if (start === min && (values.length > 1 || end > min)) track.dataset.fillStart = 'true';
      else delete track.dataset.fillStart;
      if (end === max && (values.length > 1 || end > min)) track.dataset.fillEnd = 'true';
      else delete track.dataset.fillEnd;

      for (const fill of fills) {
        fill.style.setProperty('--jds-slider-start', `${percent(start)}%`);
        fill.style.setProperty('--jds-slider-length', `${percent(end) - percent(start)}%`);
      }

      inputs.forEach((input, index) => {
        input.min = values[index - 1] ?? min;
        input.max = values[index + 1] ?? max;
        input.value = values[index];
        input.setAttribute('aria-valuetext', format.format(values[index]));
        thumbs[index].style.setProperty('--jds-slider-position', `${percent(values[index])}%`);
      });

      for (const output of outputs) {
        if (output.dataset.jdsSliderOutput) output.value = values.map((value) => format.format(value)).join(' – ');
        output.querySelectorAll('[data-jds-slider-value]').forEach((span) => {
          const number = values[Number(span.dataset.jdsSliderValue || 0)];
          if (number !== undefined) span.textContent = format.format(number);
        });
      }

      for (const indicator of indicators) {
        const value = Number(indicator.dataset.value);
        if (value >= start && value <= end) indicator.dataset.filled = 'true';
        else delete indicator.dataset.filled;
      }
    }

    function emit(name, next, index) {
      slider.dispatchEvent(new CustomEvent(`jds:slider-${name}`, {
        bubbles: true,
        detail: {value: next.length === 1 ? next[0] : [...next], index},
      }));
    }

    function setThumb(index, proposed, nativeInput = false) {
      const next = [...values];
      next[index] = Math.max(values[index - 1] ?? min, Math.min(values[index + 1] ?? max, snap(proposed)));
      if (next[index] === (drag?.proposed?.[index] ?? values[index])) return null;
      if (!controlled) values = next;
      render();
      if (!controlled && !nativeInput) inputs[index].dispatchEvent(new Event('input', {bubbles: true}));
      if (drag) drag.proposed = next;
      emit('change', next, index);
      return next;
    }

    function commit(index, proposed = values, nativeChange = false) {
      if (!controlled && !nativeChange) inputs[index].dispatchEvent(new Event('change', {bubbles: true}));
      emit('change-end', proposed, index);
    }

    const label = [...slider.children].find((child) => child.matches('[data-slot="label"]'));
    inputs.forEach((input, index) => {
      if (!input.hasAttribute('aria-label') && !input.hasAttribute('aria-labelledby')) {
        const labelledBy = slider.getAttribute('aria-labelledby') || label?.id;
        if (labelledBy) input.setAttribute('aria-labelledby', labelledBy);
        else input.setAttribute('aria-label', slider.getAttribute('aria-label') || input.name || '값');
      }
      input.addEventListener('focus', () => {
        thumbs[index].dataset.focused = 'true';
        if (!drag && input.matches(':focus-visible')) thumbs[index].dataset.focusVisible = 'true';
      });
      input.addEventListener('blur', () => {
        delete thumbs[index].dataset.focused;
        delete thumbs[index].dataset.focusVisible;
      });
      input.addEventListener('keydown', (event) => {
        if (disabled() || input.matches(':disabled')) return;
        const direction = !vertical && rtl() ? -1 : 1;
        const largeStep = Math.max(step, Math.round((max - min) / 10 / step) * step);
        const current = values[index];
        const proposed = {
          ArrowUp: current + step, ArrowDown: current - step,
          ArrowRight: current + direction * step, ArrowLeft: current - direction * step,
          PageUp: current + largeStep, PageDown: current - largeStep,
          Home: min, End: max,
        };
        if (!Object.hasOwn(proposed, event.key)) return;
        event.preventDefault();
        thumbs[index].dataset.focusVisible = 'true';
        const next = setThumb(index, proposed[event.key]);
        if (next) commit(index, next);
      });
      input.addEventListener('input', (event) => {
        if (event.isTrusted) setThumb(index, input.valueAsNumber, true);
      });
      input.addEventListener('change', (event) => {
        if (event.isTrusted) commit(index, values, true);
      });
    });

    function position(event) {
      const bounds = track.getBoundingClientRect();
      const start = vertical ? bounds.top : bounds.left;
      const size = Math.max(1, vertical ? bounds.height : bounds.width);
      const distance = (vertical ? event.clientY : event.clientX) - start;

      return min + (max - min) * (vertical || rtl() ? 1 - distance / size : distance / size);
    }

    track.addEventListener('pointerdown', (event) => {
      if (disabled() || drag || event.button !== 0 || !event.isPrimary) return;
      const thumb = event.target.closest('[data-slot="slider-thumb"]');
      const candidate = position(event);
      const index = thumb ? thumbs.indexOf(thumb) : values.reduce((closest, value, i) => {
        const difference = Math.abs(value - candidate) - Math.abs(values[closest] - candidate);
        return difference < 0 || (difference === 0 && candidate >= value) ? i : closest;
      }, 0);
      if (index < 0 || inputs[index].matches(':disabled')) return;
      event.preventDefault();
      drag = {id: event.pointerId, index, offset: thumb ? values[index] - candidate : 0, proposed: null};
      track.setPointerCapture(event.pointerId);
      delete thumbs[index].dataset.focusVisible;
      inputs[index].focus({preventScroll: true});
      thumbs[index].dataset.dragging = 'true';
      if (!thumb) setThumb(index, candidate);
    });

    track.addEventListener('pointermove', (event) => {
      if (drag?.id === event.pointerId) setThumb(drag.index, position(event) + drag.offset);
    });

    function finish(event) {
      if (drag?.id !== event.pointerId) return;
      const {index, proposed} = drag;
      drag = null;
      delete thumbs[index].dataset.dragging;
      if (proposed) commit(index, proposed);
    }

    for (const event of ['pointerup', 'pointercancel', 'lostpointercapture']) track.addEventListener(event, finish);

    slider.addEventListener('jds:slider-set-value', (event) => {
      if (event.target !== slider) return;
      const next = Array.isArray(event.detail?.value) ? event.detail.value : [event.detail?.value];
      if (next.length !== values.length || !next.every(Number.isFinite)) return;
      values = next.map(snap).sort((a, b) => a - b);
      render();
    });

    const form = inputs[0].form;
    // A native reset can restore input defaults after microtasks from the reset event.
    form?.addEventListener('reset', (event) => setTimeout(() => {
      if (event.defaultPrevented || !slider.isConnected) return;
      if (!controlled) values = [...initial];
      render();
    }));

    for (const mark of marks) {
      if (mark.dataset.jdsSliderFormat) mark.textContent = format.format(Number(mark.dataset.value));
    }
    render();
  }

  function initialize() {
    document.querySelectorAll(sliderSelector).forEach(mount);
    new MutationObserver((records) => {
      for (const record of records) {
        for (const node of record.addedNodes) {
          if (!(node instanceof Element)) continue;
          const slider = node.closest(sliderSelector);
          if (slider) mount(slider);
          node.querySelectorAll(sliderSelector).forEach(mount);
        }
      }
    }).observe(document.documentElement, {childList: true, subtree: true});
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initialize, {once: true});
  else initialize();
})();
