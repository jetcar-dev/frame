(() => {
    const selector = 'input.jds-switch__input';
    const nativeErrors = new WeakSet();
    const initialized = new WeakSet();
    const checkedProperty = Object.getOwnPropertyDescriptor(HTMLInputElement.prototype, 'checked');

    function sync(input) {
        const content = input.parentElement;
        const field = content?.parentElement;
        if (!field?.classList.contains('jds-switch')) return;

        if (!initialized.has(input)) {
            initialized.add(input);
            if (!Object.hasOwn(input, 'checked')) {
                Object.defineProperty(input, 'checked', {
                    configurable: true,
                    get: () => checkedProperty.get.call(input),
                    set: value => {
                        checkedProperty.set.call(input, value);
                        sync(input);
                    },
                });
            }
        }

        if (input.validity.valid && nativeErrors.delete(input)) {
            input.removeAttribute('aria-invalid');
        }
        const invalid = ![null, '', 'false'].includes(input.getAttribute('aria-invalid'));
        const states = {
            selected: input.checked,
            disabled: input.matches(':disabled'),
            required: input.required,
            readonly: input.getAttribute('aria-readonly') === 'true',
            invalid,
        };

        for (const element of [field, content]) {
            for (const [name, active] of Object.entries(states)) {
                if (active) element.dataset[name] = 'true';
                else delete element.dataset[name];
            }
        }

        const error = field.querySelector(':scope > [data-slot="field-error"][id]');
        if (error) {
            const original = input.getAttribute('aria-describedby');
            const ids = new Set(original?.split(/\s+/).filter(Boolean));
            if (invalid) ids.add(error.id);
            else ids.delete(error.id);
            const description = [...ids].join(' ') || null;
            if (description === original) return;
            if (description) input.setAttribute('aria-describedby', description);
            else input.removeAttribute('aria-describedby');
        }
    }

    document.addEventListener('click', event => {
        if (event.target.matches?.(`${selector}[aria-readonly="true"]`)) event.preventDefault();
    }, true);

    document.addEventListener('invalid', ({target}) => {
        if (!target.matches?.(selector) || target.hasAttribute('aria-invalid')) return;
        nativeErrors.add(target);
        target.setAttribute('aria-invalid', 'true');
    }, true);

    for (const event of ['input', 'change']) {
        document.addEventListener(event, ({target}) => {
            if (!target.matches?.(selector)) return;
            sync(target);
        }, true);
    }

    document.addEventListener('reset', event => {
        if (!(event.target instanceof HTMLFormElement)) return;
        setTimeout(() => {
            if (event.defaultPrevented) return;
            for (const input of event.target.elements) {
                if (!input.matches(selector)) continue;
                if (nativeErrors.delete(input)) input.removeAttribute('aria-invalid');
                sync(input);
            }
        }, 0);
    });

    function syncTree(node) {
        if (!(node instanceof Element)) return;
        if (node.matches(selector)) sync(node);
        node.querySelectorAll(selector).forEach(sync);
    }

    syncTree(document.documentElement);
    new MutationObserver(records => {
        for (const record of records) {
            if (record.type === 'childList') {
                record.addedNodes.forEach(syncTree);
            } else if (record.target.matches(selector)) {
                sync(record.target);
            } else if (record.target instanceof HTMLFieldSetElement && record.attributeName === 'disabled') {
                syncTree(record.target);
            }
        }
    }).observe(document.documentElement, {
        childList: true,
        subtree: true,
        attributes: true,
        attributeFilter: ['aria-invalid', 'aria-readonly', 'checked', 'disabled', 'required'],
    });
})();
