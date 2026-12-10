(() => {
  const selector = '[data-slot="approval-card"]';
  const initialized = new WeakSet();
  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  const option = '[data-approval-option]';
  const custom = '[data-approval-custom]';
  const getSlot = (root, name) => root.querySelector('[data-slot="approval-card-' + name + '"]');
  const textField = 'input:not([type="radio"], [type="checkbox"]), textarea, [contenteditable]:not([contenteditable="false"])';

  function initialize(card) {
    if (initialized.has(card)) return;
    const panels = [...card.querySelectorAll(':scope > [data-question]')];
    if (!panels.length) return;
    initialized.add(card);
    const steps = [...(getSlot(card, 'steps')?.children ?? [])];
    const title = getSlot(card, 'title');
    const skip = getSlot(card, 'actions').querySelector('[data-approval-action="skip"]');
    const next = getSlot(card, 'actions').querySelector('[data-approval-action="continue"]');
    const labels = JSON.parse(card.dataset.labels);
    const list = panel => getSlot(panel, 'option-list');
    let step = Number(card.dataset.stepIndex);
    const approved = new Set(panels.filter(panel => panel.hasAttribute('data-confirmed')));
    const swaps = new WeakMap();

    function read(panel) {
      const selected = [...panel.querySelectorAll(option + ':checked:not(:disabled)')].map(input => input.value);
      const typed = panel.querySelector(custom)?.value.trim() ?? '';
      return selected.length || typed || approved.has(panel)
        ? {selected, ...(typed ? {custom: typed} : {})}
        : null;
    }

    function value() {
      return Object.fromEntries(panels.flatMap(panel => {
        const answer = read(panel);
        return answer ? [[panel.dataset.question, answer]] : [];
      }));
    }

    function write(panel, answer) {
      const text = panel.querySelector(custom);
      const typed = text && typeof answer?.custom === 'string' ? answer.custom : '';
      if (text) text.value = typed;
      const keys = Array.isArray(answer?.selected) ? answer.selected.map(String) : [];
      for (const input of panel.querySelectorAll(option)) {
        input.checked = !input.disabled && keys.includes(input.value) && (panel.hasAttribute('data-multiple') || !typed.trim());
      }
      if (answer && panel.hasAttribute('data-confirmation')) approved.add(panel);
      else approved.delete(panel);
    }

    function emit(name, detail) {
      return card.dispatchEvent(new CustomEvent('approval:' + name, {
        bubbles: true, cancelable: name === 'submit' || name === 'dismiss', detail,
      }));
    }

    function dismiss() {
      if (emit('dismiss') && card.dataset.autoClose === 'true') card.hidden = true;
    }

    function submit() {
      const answers = value();
      const skipped = panels.map(panel => panel.dataset.question).filter(id => !Object.hasOwn(answers, id));
      const detail = {answers, skipped};
      const accepted = card.dispatchEvent(new CustomEvent('submit', {cancelable: true, detail}));
      const legacyAccepted = emit('submit', detail);
      if (accepted && legacyAccepted && card.dataset.autoClose === 'true') card.hidden = true;
    }

    function fade(scroller) {
      if (scroller) scroller.toggleAttribute('data-more-below',
        scroller.clientHeight > 0 && scroller.scrollTop + scroller.clientHeight < scroller.scrollHeight - 1);
    }

    function animate(element, rise = false) {
      if (!element || element.hidden) return;
      swaps.get(element)?.cancel();
      const onlyFade = reduced.matches || !!card.closest('[data-reduce-motion="true"]');
      const offset = rise ? {translate: '0 4px'} : {};
      const motion = element.animate(onlyFade ? [{opacity: 0}, {opacity: 1}] : [
        {opacity: 0, ...offset, filter: 'blur(2px)'},
        {opacity: 1, filter: 'none'},
      ], {duration: onlyFade ? 120 : 200, easing: onlyFade ? 'linear' : 'cubic-bezier(.23, 1, .32, 1)', fill: 'backwards'});
      swaps.set(element, motion);
    }

    function render() {
      const panel = panels[step];
      const last = step === panels.length - 1;
      if (title.textContent !== panel.dataset.title) title.textContent = panel.dataset.title;
      card.dataset.stepIndex = String(step);
      panels.forEach((entry, index) => { entry.hidden = index !== step; });
      next.disabled = !panel.hasAttribute('data-confirmation') && !read(panel);
      if (next.disabled) next.dataset.disabled = 'true';
      else delete next.dataset.disabled;
      skip.hidden = !panel.hasAttribute('data-can-skip');
      for (const [name, inactive] of [['continue', last], ['send', !last]]) {
        const label = next.querySelector('[data-approval-' + name + '-label]');
        if (!label) continue;
        label.toggleAttribute('data-inactive', inactive);
        if (inactive) label.setAttribute('aria-hidden', 'true');
        else label.removeAttribute('aria-hidden');
      }
      if (steps.length) {
        const max = Math.min(Number(card.dataset.maxVisible), steps.length);
        const first = Math.max(0, Math.min(step - Math.floor(max / 2), steps.length - max));
        steps.forEach((dot, index) => {
          const current = index === step;
          const answered = !!read(panels[index]);
          dot.hidden = index < first || index >= first + max;
          dot.tabIndex = current ? 0 : -1;
          dot.setAttribute('aria-selected', String(current));
          dot.setAttribute('aria-label', labels.question + ' ' + (index + 1) + ', ' + (answered ? labels.answered : labels.unanswered));
          dot.toggleAttribute('data-current', current);
          dot.toggleAttribute('data-answered', answered);
          dot.toggleAttribute('data-edge', !current && (index === first && first > 0
            || index === first + max - 1 && first + max < steps.length));
        });
        const count = getSlot(card, 'step-count');
        count.querySelector('[data-approval-count]').textContent = step + 1;
        const announcement = count.querySelector('[data-approval-announcement]');
        const position = labels.question + ' ' + (step + 1) + ' ' + labels.of + ' ' + panels.length;
        if (announcement.textContent !== position) announcement.textContent = position;
        const skipped = getSlot(card, 'skipped-count');
        const unanswered = panels.filter((entry, index) => index !== step && !read(entry)).length;
        skipped.hidden = !last || !unanswered;
        skipped.textContent = unanswered + ' ' + labels.skipped;
      }
      fade(list(panel));
    }

    function go(index, focus = null) {
      if (!Number.isInteger(index) || index < 0 || index >= panels.length) return;
      const changed = step !== index;
      const labelChanges = (step === panels.length - 1) !== (index === panels.length - 1);
      const resetFocus = changed && panels[step].contains(document.activeElement);
      step = index;
      render();
      if (changed) {
        animate(title, true);
        animate(panels[step], true);
        if (labelChanges) {
          animate(getSlot(next, 'continue-label'));
          animate(getSlot(card, 'skipped-count'));
        }
        emit('stepchange', {currentStep: step});
      }
      if (focus === 'dot') steps[step]?.focus({preventScroll: true});
      if (focus === 'content') {
        const panel = panels[step];
        (panel.querySelector(option + ':checked:not(:disabled)') ?? panel.querySelector(option + ':not(:disabled)')
          ?? panel.querySelector(custom) ?? panel).focus({preventScroll: true});
      }
      if (!focus && resetFocus) title.focus({preventScroll: true});
    }

    function advance(skipping = false) {
      if (skipping ? skip.hidden : next.disabled) return;
      const panel = panels[step];
      if (skipping) {
        write(panel, null);
        emit('skip', {questionId: panel.dataset.question});
        emit('change', {value: value()});
      } else if (panel.hasAttribute('data-confirmation')) {
        approved.add(panel);
        emit('change', {value: value()});
      }
      if (step < panels.length - 1) go(step + 1, 'content');
      else {
        render();
        submit();
      }
    }

    Object.defineProperties(card, {
      value: {get: value, set: answers => {
        for (const panel of panels) write(panel, answers && Object.hasOwn(answers, panel.dataset.question) ? answers[panel.dataset.question] : null);
        render();
      }},
      currentStep: {get: () => step, set: index => go(index)},
      onSubmit: {value(listener) {
        const handler = event => { if (event.target === card) listener(event.detail, event); };
        card.addEventListener('approval:submit', handler);
        return () => card.removeEventListener('approval:submit', handler);
      }},
    });

    function edited(event, selector) {
      if (!event.target.matches(selector) || !panels[step].contains(event.target)) return;
      const panel = panels[step];
      if (!panel.hasAttribute('data-multiple')) {
        if (event.target.matches(custom) && event.target.value) panel.querySelectorAll(option).forEach(input => { input.checked = false; });
        if (event.target.matches(option) && event.target.checked) {
          const text = panel.querySelector(custom);
          if (text) text.value = '';
        }
      }
      render();
      emit('change', {value: value()});
    }

    card.addEventListener('input', event => edited(event, custom));
    card.addEventListener('change', event => edited(event, option));
    card.addEventListener('click', event => {
      if (event.defaultPrevented || event.target.closest(selector) !== card) return;
      const action = event.target.closest('[data-approval-action]')?.dataset.approvalAction;
      if (action === 'continue' || action === 'skip') advance(action === 'skip');
      if (action === 'dismiss') dismiss();
      const index = steps.indexOf(event.target.closest('[role="tab"]'));
      if (index !== -1) go(index, 'dot');
    });
    card.addEventListener('keydown', event => {
      if (event.defaultPrevented || event.isComposing || event.target.closest(selector) !== card) return;
      if (event.key === 'Escape' && card.dataset.escapeSkips === 'true' && !skip.hidden) {
        event.preventDefault();
        if (!event.repeat) advance(true);
        return;
      }
      if (event.key === 'Enter' && (event.metaKey || event.ctrlKey || event.target.matches(option + ', ' + custom))) {
        event.preventDefault();
        if (!event.repeat) advance();
        return;
      }
      if (event.metaKey || event.ctrlKey || event.altKey) return;
      if (steps.includes(event.target) && ['Home', 'End', 'ArrowLeft', 'ArrowRight'].includes(event.key)) {
        event.preventDefault();
        const sign = getComputedStyle(card).direction === 'rtl' ? -1 : 1;
        const target = event.key === 'Home' ? 0 : event.key === 'End' ? panels.length - 1
          : (step + (event.key === 'ArrowRight' ? sign : -sign) + panels.length) % panels.length;
        go(target, 'dot');
      } else if (/^[1-9]$/.test(event.key) && !event.target.matches(textField)) {
        const input = [...panels[step].querySelectorAll(option + ':not(:disabled)')].filter(input => !input.closest('[hidden]'))[Number(event.key) - 1];
        if (input) {
          event.preventDefault();
          if (!event.repeat) { input.focus(); input.click(); }
        }
      }
    });
    for (const panel of panels) {
      const scroller = list(panel);
      scroller?.addEventListener('scroll', () => fade(scroller), {passive: true});
    }
    new ResizeObserver(() => fade(list(panels[step]))).observe(card);
    render();
  }

  function visit(node) {
    if (!(node instanceof Element)) return;
    if (node.matches(selector)) initialize(node);
    node.querySelectorAll(selector).forEach(initialize);
  }

  visit(document.documentElement);
  new MutationObserver(records => {
    for (const record of records) record.addedNodes.forEach(visit);
  }).observe(document.documentElement, {childList: true, subtree: true});
})();
