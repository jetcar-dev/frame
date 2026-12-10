(() => {
  const runs = new Set(['streaming', 'complete', 'stopped', 'error']);
  const states = new Set(['complete', 'active', 'pending', 'error']);
  const labels = {complete: 'Completed', active: 'In progress', pending: 'Not started', error: 'Failed', interrupted: "Didn't finish"};
  const lists = new WeakMap();
  const reasonings = new WeakMap();
  const reduced = (node) => matchMedia('(prefers-reduced-motion: reduce)').matches || !!node.closest('[data-reduce-motion="true"]');
  const flag = (node, name, value) => node?.toggleAttribute(name, value);
  const part = (root, name) => [...root.querySelectorAll(`[data-slot="${name}"]`)].find(node => node.closest('[data-slot="reasoning"]') === root);

  function property(node, name, get, set) {
    const early = Object.getOwnPropertyDescriptor(node, name)?.value;
    Object.defineProperty(node, name, {configurable: true, get, set});
    if (early !== undefined) set(early);
  }

  function initList(root) {
    if (lists.has(root)) return lists.get(root);
    let status = root.dataset.status || 'complete';
    let explicit = root.dataset.statusExplicit === 'true';
    let statusLabels;
    try { statusLabels = JSON.parse(root.dataset.statusLabels || '{}'); } catch { statusLabels = {}; }
    const initialized = new WeakSet();
    function render() {
      const interrupted = status === 'stopped' || status === 'error';
      for (const step of [...root.children].filter(node => node.matches('[data-slot="chain-of-thought-step"]'))) {
        if (!initialized.has(step)) {
          initialized.add(step);
          property(step, 'text', () => step.querySelector('[data-slot="chain-of-thought-step-title"]')?.textContent || '', value => {
            const title = step.querySelector('[data-slot="chain-of-thought-step-title"]');
            if (title) title.textContent = String(value ?? '');
          });
          property(step, 'description', () => step.querySelector('[data-slot="chain-of-thought-step-description"]')?.textContent || '', value => {
            let description = step.querySelector('[data-slot="chain-of-thought-step-description"]');
            if (!description && value) {
              description = document.createElement('span');
              description.className = 'jds-chain-of-thought__step-description';
              description.dataset.slot = 'chain-of-thought-step-description';
              step.querySelector('[data-slot="chain-of-thought-step-body"]').append(description);
            }
            if (description) { description.textContent = String(value ?? ''); description.hidden = !value; }
          });
          property(step, 'status', () => step.dataset.stepStatus || undefined, value => {
            if (value != null && !states.has(value)) throw new TypeError('Step status must be complete, active, pending, error or undefined.');
            if (value == null) delete step.dataset.stepStatus;
            else step.dataset.stepStatus = value;
            render();
          });
        }
        const original = step.dataset.stepStatus;
        const display = interrupted && original === 'active' ? 'interrupted' : original;
        const indicator = step.querySelector('[data-slot="chain-of-thought-step-indicator"]');
        if (interrupted && original === 'pending') {
          if (!step.hasAttribute('data-suppressed')) step.toggleAttribute('data-was-hidden', step.hidden);
          step.setAttribute('data-suppressed', 'true'); step.hidden = true;
        } else if (step.hasAttribute('data-suppressed')) {
          step.hidden = step.hasAttribute('data-was-hidden'); step.removeAttribute('data-suppressed'); step.removeAttribute('data-was-hidden');
        }
        for (const node of [step, indicator]) {
          if (display) node.dataset.status = display;
          else delete node.dataset.status;
        }
        if (display === 'active') step.setAttribute('aria-current', 'step');
        else step.removeAttribute('aria-current');
        const text = step.querySelector('[data-slot="chain-of-thought-step-status"]');
        text.hidden = !display;
        const label = display ? statusLabels[display] || labels[display] : '';
        if (text.textContent !== label) text.textContent = label;
      }
    }
    function set(value, inherited = false) {
      if (!runs.has(value)) throw new TypeError('Run status must be streaming, complete, stopped or error.');
      if (inherited && explicit) return;
      if (!inherited) explicit = true;
      if (status === value) return;
      status = value;
      root.dataset.status = value;
      render();
    }
    const api = {set, render};
    lists.set(root, api);
    property(root, 'status', () => status, value => set(value));
    property(root, 'statusLabels', () => ({...statusLabels}), value => { statusLabels = {...value}; render(); });
    Object.defineProperty(root, 'steps', {configurable: true, get: () => [...root.children].filter(node => node.matches('[data-slot="chain-of-thought-step"]'))});
    root.addStep = value => {
      const options = typeof value === 'string' ? {text: value} : value;
      if (!options || (options.status != null && !states.has(options.status))) throw new TypeError('addStep expects text or {text, description, status}.');
      const template = root.querySelector(':scope > template[data-chain-of-thought-step-template]');
      if (!template) throw new Error('The Chain Of Thought step template is missing.');
      const step = template.content.firstElementChild.cloneNode(true);
      root.append(step); render();
      step.text = options.text;
      step.description = options.description;
      step.status = options.status;
      return step;
    };
    render();
    return api;
  }

  function initReasoning(root) {
    if (reasonings.has(root)) return;
    const trigger = part(root, 'reasoning-trigger');
    const content = part(root, 'reasoning-content');
    const body = part(root, 'reasoning-body');
    if (!trigger || !content || !body) return;
    let status = root.dataset.status || 'complete';
    let expanded = root.dataset.expanded === 'true';
    let duration = root.dataset.duration || '';
    let customLabel;
    let labelSignature;
    let autoExpand = root.dataset.autoExpand !== 'false';
    let collapseDelay = Number(root.dataset.collapseDelay ?? 1000);
    let manual = false;
    let wasStreaming = status === 'streaming';
    let opened = false;
    let timer, loaderTimer, animation;
    trigger.setAttribute('aria-controls', content.id);
    content.setAttribute('aria-labelledby', trigger.id);
    function hasContent() { return !!body.textContent.trim() || !!body.querySelector('svg,img,video,canvas,input,iframe'); }
    function stopTimer() { clearTimeout(timer); root.removeEventListener('focusout', afterFocus); }
    function setExpanded(value, user = true, animate = true) {
      value = Boolean(value);
      if (user) { manual = true; stopTimer(); }
      if (expanded === value) return;
      const height = content.hidden ? 0 : content.getBoundingClientRect().height;
      const opacity = content.hidden ? 0 : Number(getComputedStyle(content).opacity);
      animation?.cancel();
      expanded = value;
      if (!value && content.contains(document.activeElement)) trigger.focus();
      if (value) root.dataset.expanded = 'true'; else delete root.dataset.expanded;
      if (value) content.dataset.expanded = 'true'; else delete content.dataset.expanded;
      trigger.setAttribute('aria-expanded', String(value));
      content.setAttribute('aria-hidden', String(!value));
      content.inert = !value;
      content.hidden = false;
      flag(content, 'data-entering', value);
      flag(content, 'data-exiting', !value);
      const finish = () => {
        content.hidden = !expanded;
        content.removeAttribute('data-entering');
        content.removeAttribute('data-exiting');
        animation = undefined;
      };
      if (!animate || reduced(root)) finish();
      else {
        const next = value ? content.scrollHeight : 0;
        const heightAnimation = content.animate([{height: `${height}px`}, {height: `${next}px`}], {duration: 200, easing: 'cubic-bezier(.25,.46,.45,.94)'});
        const fade = content.animate([{opacity}, {opacity: value ? 1 : 0}], {duration: 200, easing: 'cubic-bezier(0,0,.2,1)'});
        animation = {cancel: () => { heightAnimation.cancel(); fade.cancel(); }};
        heightAnimation.finished.then(finish, () => {});
      }
      root.dispatchEvent(new Event('change', {bubbles: true}));
    }
    function afterFocus(event) {
      if (event.relatedTarget && root.contains(event.relatedTarget)) return;
      queueMicrotask(() => { if (!root.contains(document.activeElement)) { stopTimer(); setExpanded(false, false); } });
    }
    function scheduleCollapse() {
      stopTimer();
      if (manual || !Number.isFinite(collapseDelay)) return;
      timer = setTimeout(() => {
        if (root.contains(document.activeElement)) root.addEventListener('focusout', afterFocus);
        else setExpanded(false, false);
      }, collapseDelay);
    }
    function syncLabel(animate = false) {
      const label = part(root, 'reasoning-label');
      const signature = JSON.stringify([status, customLabel, status === 'streaming' || customLabel !== undefined ? '' : duration]);
      if (label && (label.dataset.autoLabel === 'true' || customLabel !== undefined) && labelSignature !== signature) {
        labelSignature = signature;
        label.replaceChildren();
        if (status === 'streaming') {
          const text = document.createElement('span'); text.className = 'jds-reasoning__shimmer';
          const base = document.createElement('span'); base.className = 'jds-reasoning__shimmer-text'; base.textContent = customLabel ?? 'Thinking';
          const highlight = document.createElement('span'); highlight.className = 'jds-reasoning__shimmer-highlight'; highlight.textContent = customLabel ?? 'Thinking'; highlight.setAttribute('aria-hidden', 'true'); highlight.inert = true;
          text.append(base, highlight); label.append(text);
        } else if (customLabel !== undefined) label.textContent = customLabel;
        else if (status === 'error') label.textContent = "Couldn't finish thinking";
        else if (duration) {
          label.append(status === 'stopped' ? 'Stopped after ' : 'Thought for ');
          const text = document.createElement('span'); text.className = 'jds-reasoning__duration'; text.dataset.slot = 'reasoning-duration'; text.dataset.autoDuration = 'true'; text.textContent = duration; label.append(text);
        } else label.textContent = status === 'stopped' ? 'Stopped thinking' : 'Thought for a few seconds';
        flag(label, 'data-swapped', true);
        if (animate && !reduced(root)) label.animate([{opacity: 0}, {opacity: 1}], {duration: 150, easing: 'cubic-bezier(.23,1,.32,1)'});
      }
      if (label) label.dataset.status = status;
      flag(label, 'data-streaming', status === 'streaming');
      for (const text of root.querySelectorAll('[data-slot="reasoning-duration"][data-auto-duration="true"]')) if (text.closest('[data-slot="reasoning"]') === root) text.textContent = duration;
    }
    function sync(animate = false) {
      const streaming = status === 'streaming';
      if (streaming) root.dataset.streaming = 'true'; else delete root.dataset.streaming;
      if (streaming) body.setAttribute('aria-busy', 'true'); else body.removeAttribute('aria-busy');
      const loader = part(root, 'reasoning-loader');
      clearTimeout(loaderTimer);
      if (loader) {
        if (streaming) { loader.hidden = false; loader.removeAttribute('data-exiting'); }
        else if (!loader.hidden) {
          loader.setAttribute('data-exiting', '');
          loaderTimer = setTimeout(() => { loader.hidden = true; loader.removeAttribute('data-exiting'); }, reduced(root) ? 0 : 150);
        }
      }
      syncLabel(animate);
      for (const list of root.querySelectorAll('[data-slot="chain-of-thought"]')) if (list.closest('[data-slot="reasoning"]') === root) initList(list).set(status, true);
      if (streaming && autoExpand && !opened && hasContent()) { opened = true; if (!manual) setExpanded(true, false); }
    }
    function setStatus(value) {
      if (!runs.has(value)) throw new TypeError('Reasoning status must be streaming, complete, stopped or error.');
      if (value === status) return;
      const previous = status;
      stopTimer();
      status = value;
      root.dataset.status = value;
      if (value === 'streaming' && previous !== 'streaming') { manual = false; opened = false; wasStreaming = true; }
      sync(true);
      if (value === 'complete' && wasStreaming) { wasStreaming = false; scheduleCollapse(); }
      if (value === 'stopped' || value === 'error') wasStreaming = false;
    }
    const observer = new MutationObserver(records => {
      for (const record of records) if (record.type === 'attributes' && record.target === root && record.attributeName === 'data-status' && root.dataset.status !== status) setStatus(root.dataset.status);
      if (status === 'streaming' && autoExpand && !opened && hasContent()) { opened = true; if (!manual) setExpanded(true, false); }
      for (const list of root.querySelectorAll('[data-slot="chain-of-thought"]')) initList(list).set(status, true);
    });
    observer.observe(root, {subtree: true, childList: true, characterData: true, attributes: true, attributeFilter: ['data-status']});
    const onClick = () => { if (!trigger.disabled) setExpanded(!expanded); };
    reasonings.set(root, {dispose: () => { observer.disconnect(); stopTimer(); clearTimeout(loaderTimer); animation?.cancel(); trigger.removeEventListener('click', onClick); reasonings.delete(root); }});
    property(root, 'isExpanded', () => expanded, value => setExpanded(value));
    property(root, 'status', () => status, setStatus);
    property(root, 'duration', () => duration, value => { duration = value == null ? '' : String(value); syncLabel(); });
    property(root, 'label', () => (customLabel ?? part(root, 'reasoning-label')?.textContent) || '', value => {
      const next = value == null ? undefined : String(value);
      if (next === undefined) part(root, 'reasoning-label')?.setAttribute('data-auto-label', 'true');
      if (customLabel === next && next !== undefined) return;
      customLabel = next;
      labelSignature = undefined;
      syncLabel();
    });
    property(root, 'text', () => part(root, 'reasoning-text')?.textContent || '', value => {
      let text = part(root, 'reasoning-text');
      if (!text) {
        text = document.createElement('div'); text.className = 'jds-reasoning__text'; text.dataset.slot = 'reasoning-text'; body.prepend(text);
      }
      text.textContent = String(value ?? '');
    });
    property(root, 'autoExpand', () => autoExpand, value => { autoExpand = Boolean(value); sync(); });
    property(root, 'collapseDelay', () => collapseDelay, value => {
      const next = Number(value);
      if (Number.isNaN(next) || next < 0) throw new TypeError('collapseDelay must be a nonnegative number or Infinity.');
      collapseDelay = next;
    });
    trigger.addEventListener('click', onClick);
    sync();
  }

  function scan(scope) {
    if (!(scope instanceof Element || scope instanceof Document)) return;
    const find = (slot) => [...(scope instanceof Element && scope.matches(`[data-slot="${slot}"]`) ? [scope] : []), ...scope.querySelectorAll(`[data-slot="${slot}"]`)];
    find('chain-of-thought').forEach(initList);
    find('reasoning').forEach(initReasoning);
  }
  const start = () => {
    scan(document);
    new MutationObserver(records => {
      for (const record of records) {
        for (const node of record.addedNodes) scan(node);
        const list = record.target instanceof Element && record.target.closest('[data-slot="chain-of-thought"]');
        if (list && [...record.addedNodes].some(node => node instanceof Element && node.matches('[data-slot="chain-of-thought-step"]'))) initList(list).render();
        for (const node of record.removedNodes) if (node instanceof Element && !node.isConnected) {
          const roots = [node, ...node.querySelectorAll('[data-slot="reasoning"]')];
          roots.forEach(root => reasonings.get(root)?.dispose());
        }
      }
    }).observe(document.documentElement, {childList: true, subtree: true});
  };
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, {once: true}); else start();
})();
