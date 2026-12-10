(() => {
  const selector = '[data-slot="number-stepper"]';
  const mounted = new WeakSet();
  const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
  const rollTiming = {duration: 600, easing: 'linear(0, .13 7%, .35 14%, .60 25%, .83 40%, .95 60%, .99 80%, 1)'};

  function numberCharacters(formatter, number) {
    const parts = formatter.formatToParts(number);
    let integer = parts.reduce((length, part) => length + (part.type === 'integer' ? [...part.value].length : 0), 0);

    // Use the position relative to the decimal point, not to a grouping separator or currency sign.
    return parts.flatMap(({type, value}) => {
      if (type === 'integer') return [...value].map((text) => ({text, place: --integer}));
      if (type === 'fraction') return [...value].map((text, index) => ({text, place: -index - 1}));
      return [{text: value}];
    });
  }

  function rollValue(value, formatter, previous, current, formatted) {
    const direction = Math.sign(current - previous);
    const previousDigits = new Map(numberCharacters(formatter, previous)
      .filter(({place}) => place !== undefined).map(({place, text}) => [place, text]));
    const visual = document.createElement('span');
    visual.setAttribute('aria-hidden', 'true');
    const changed = [];
    const appearing = [];
    for (const {place, text} of numberCharacters(formatter, current)) {
      const from = previousDigits.get(place);
      if (place !== undefined && from === undefined) {
        const digit = document.createElement('span');
        digit.textContent = text;
        visual.append(digit);
        appearing.push(digit);
        continue;
      }
      if (from === undefined || from === text) {
        visual.append(text);
        continue;
      }
      const digit = document.createElement('span');
      digit.className = 'jds-number-stepper__digit';
      const oldDigit = document.createElement('span');
      const newDigit = document.createElement('span');
      oldDigit.textContent = from;
      newDigit.textContent = text;
      digit.append(oldDigit, newDigit);
      visual.append(digit);
      changed.push([oldDigit, newDigit]);
    }
    if (!changed.length && !appearing.length) {
      value.textContent = formatted;
      return;
    }

    const announcement = document.createElement('span');
    announcement.className = 'jds-number-stepper__announcement';
    announcement.textContent = formatted;
    value.replaceChildren(announcement, visual);
    const animations = [
      ...changed.flatMap(([oldDigit, newDigit]) => [
        oldDigit.animate([{translate: '0 0'}, {translate: `0 ${-direction * 100}%`}], {...rollTiming, fill: 'forwards'}),
        newDigit.animate([{translate: `0 ${direction * 100}%`}, {translate: '0 0'}], rollTiming),
      ]),
      ...appearing.map((digit) => digit.animate([{opacity: 0}, {opacity: 1}], {duration: rollTiming.duration / 2, easing: 'ease-out'})),
    ];
    Promise.allSettled(animations.map((animation) => animation.finished)).then(() => {
      if (visual.parentNode === value) value.textContent = formatted;
    });
  }

  function connect(root) {
    if (mounted.has(root)) return;
    const input = root.querySelector(':scope > [data-slot="number-stepper-input"]');
    if (!input) return;
    mounted.add(root);

    const parts = (part) => [...root.querySelectorAll(part)].filter((element) => element.closest(selector) === root);
    const buttons = parts('button[data-step-action]');
    const values = parts('[data-jds-number-stepper-value]');
    const step = Number(root.dataset.step);
    const controlled = root.dataset.controlled === 'true';
    const bound = (name, fallback) => input[name] === '' ? fallback : Number(input[name]);
    const clamp = (value) => Math.max(bound('min', -Infinity), Math.min(bound('max', Infinity), value));
    const current = () => Number.isFinite(input.valueAsNumber) ? input.valueAsNumber : clamp(0);
    let accepted = current();
    const formatter = (() => {
      try {
        return new Intl.NumberFormat(root.dataset.locale || undefined, JSON.parse(root.dataset.formatOptions));
      } catch {
        return new Intl.NumberFormat();
      }
    })();

    const next = (direction) => clamp(Number((current() + direction * step).toPrecision(15)));

    function render(animate = false) {
      const previous = accepted;
      accepted = current();
      const formatted = formatter.format(accepted);
      for (const value of values) {
        const announcement = value.querySelector('.jds-number-stepper__announcement');
        if ((announcement?.textContent ?? value.textContent) === formatted) continue;
        if (animate && previous !== accepted && !reducedMotion.matches && !value.closest('[data-reduce-motion="true"]')) {
          rollValue(value, formatter, previous, accepted, formatted);
        } else value.textContent = formatted;
      }
      const disabled = input.matches(':disabled');
      if (disabled) root.dataset.disabled = 'true';
      else delete root.dataset.disabled;
      for (const button of buttons) {
        const proposed = next(Number(button.dataset.stepAction));
        button.disabled = input.disabled || input.readOnly || button.hasAttribute('data-step-disabled')
          || !Number.isFinite(proposed) || proposed === accepted;
      }
    }

    function adjust(direction, button) {
      if (input.matches(':disabled') || input.readOnly || button?.disabled) return;
      const value = next(direction);
      if (!Number.isFinite(value) || value === current()) return;
      if (!controlled) {
        input.valueAsNumber = value;
        render(true);
        input.dispatchEvent(new Event('input', {bubbles: true}));
        input.dispatchEvent(new Event('change', {bubbles: true}));
      }
      root.dispatchEvent(new CustomEvent('jds:number-stepper-change', {bubbles: true, detail: {value}}));
    }

    for (const button of buttons) button.addEventListener('click', () => adjust(Number(button.dataset.stepAction), button));

    input.addEventListener('keydown', (event) => {
      const direction = {ArrowUp: 1, ArrowDown: -1}[event.key];
      if (!direction) return;
      event.preventDefault();
      adjust(direction);
    });
    input.addEventListener('input', () => {
      if (controlled || !Number.isFinite(input.valueAsNumber)) input.valueAsNumber = accepted;
      else input.valueAsNumber = clamp(input.valueAsNumber);
      render(true);
    });
    root.addEventListener('jds:number-stepper-set-value', (event) => {
      if (event.target !== root || !Number.isFinite(event.detail?.value)) return;
      input.valueAsNumber = clamp(event.detail.value);
      render(true);
    });
    // A task runs after the browser restores input defaults, even for a native reset button.
    input.form?.addEventListener('reset', (event) => setTimeout(() => {
      if (event.defaultPrevented || !root.isConnected) return;
      if (controlled) input.valueAsNumber = accepted;
      render();
    }));
    new MutationObserver(() => render()).observe(input, {
      attributes: true, attributeFilter: ['disabled', 'readonly', 'min', 'max'],
    });
    render();
  }

  function initialize() {
    document.querySelectorAll(selector).forEach(connect);
    new MutationObserver((records) => {
      for (const record of records) {
        for (const node of record.addedNodes) {
          if (!(node instanceof Element)) continue;
          const root = node.closest(selector);
          if (root) connect(root);
          node.querySelectorAll(selector).forEach(connect);
        }
      }
    }).observe(document.documentElement, {childList: true, subtree: true});
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initialize, {once: true});
  else initialize();
})();
