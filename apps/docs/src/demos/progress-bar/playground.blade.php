@php($progressName = $progressName ?? 'ProgressBar')

<button type="button" class="playground-toggle" aria-label="{{ $progressName }} 설정" aria-expanded="false" aria-controls="progress-playground">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true">
        <path d="M3 8h6m5 0h7M3 16h9m5 0h4" />
        <circle cx="11.5" cy="8" r="2.5" />
        <circle cx="14.5" cy="16" r="2.5" />
    </svg>
</button>

<form id="progress-playground" data-demo-playground aria-label="{{ $progressName }} 설정" inert>
    <div class="progress-playground-reset">
        <button type="reset" class="playground-reset" disabled>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 11a8 8 0 1 1 2.3 6M4 5v6h6" />
            </svg>
            Reset
        </button>
    </div>

    <div class="playground-field">
        <div style="display: flex; justify-content: space-between;">
            <label for="progress-playground-value">value</label>
            <output for="progress-playground-value">60</output>
        </div>
        <input id="progress-playground-value" type="range" name="value" min="0" max="100" value="60">
    </div>

    <div class="playground-field">
        <label for="progress-playground-color">color</label>
        <div class="progress-playground-select">
            <select name="color" id="progress-playground-color">
                <option selected>accent</option>
                <option>default</option>
                <option>success</option>
                <option>warning</option>
                <option>danger</option>
            </select>
        </div>
    </div>

    <fieldset class="playground-size">
        <legend>size</legend>
        <div class="playground-segments">
            <label><input type="radio" name="size" value="sm">sm</label>
            <label><input type="radio" name="size" value="md" checked>md</label>
            <label><input type="radio" name="size" value="lg">lg</label>
        </div>
    </fieldset>

    @if ($progressName !== 'Meter')
        <x-jds::switch name="indeterminate">
            <x-slot:content>
                <span>is-indeterminate</span>
                <x-jds::switch.control>
                    <x-jds::switch.thumb />
                </x-jds::switch.control>
            </x-slot:content>
        </x-jds::switch>
    @endif
</form>

<script>
    (() => {
        const form = document.getElementById('progress-playground');
        const toggle = document.querySelector('[aria-controls="progress-playground"]');
        const indicator = document.querySelector('.demo-actions :is([role="meter"], [role="progressbar"])');
        const component = indicator.dataset.slot;
        const output = indicator.querySelector(`[data-slot="${component}-output"]`);
        const fillCircle = indicator.querySelector('[data-slot="progress-circle-fill-circle"]');
        const circumference = Number(fillCircle?.getAttribute('stroke-dasharray'));
        const block = 'jds-' + component;
        const value = form.elements.namedItem('value');
        const color = form.elements.namedItem('color');
        const size = form.elements.namedItem('size');
        const indeterminate = form.elements.namedItem('indeterminate');
        const reset = form.querySelector('[type="reset"]');
        const amount = form.querySelector('output');
        const variants = [...color.options, ...size].map(option => block + '--' + option.value);

        function setOpen(open) {
            document.body.dataset.progressControlsUsed = '';
            form.inert = !open;
            toggle.setAttribute('aria-expanded', String(open));
        }

        function update() {
            const percentage = `${value.value}%`;
            const fraction = value.valueAsNumber / 100;
            const isIndeterminate = indeterminate?.checked ?? false;
            amount.textContent = value.value;
            value.style.setProperty('--progress-slider-ratio', fraction);
            indicator.classList.remove(...variants);
            indicator.classList.add(block + '--' + color.value, block + '--' + size.value);
            if (fillCircle) {
                fillCircle.setAttribute('stroke-dashoffset', circumference * (isIndeterminate ? .75 : 1 - fraction));
            } else {
                indicator.style.setProperty(`--${component}-percentage`, percentage);
            }
            if (isIndeterminate) {
                indicator.removeAttribute('aria-valuenow');
                indicator.removeAttribute('aria-valuetext');
            } else {
                indicator.setAttribute('aria-valuenow', value.value);
                indicator.setAttribute('aria-valuetext', percentage);
            }
            if (output) output.textContent = isIndeterminate ? '' : percentage;
            reset.disabled = value.value === '60' && color.value === 'accent' && size.value === 'md' && !isIndeterminate;
            window.parent.postMessage({
                type: 'jds:progress-options',
                value: value.valueAsNumber,
                size: size.value,
                color: color.value,
                isIndeterminate,
            }, '*');
        }

        new ResizeObserver(() => {
            const height = Math.ceil(document.body.getBoundingClientRect().height);
            window.parent.postMessage({type: 'jds:field-preview-height', height}, '*');
        }).observe(document.body);

        toggle.addEventListener('click', () => setOpen(form.inert));
        form.addEventListener('input', update);
        form.addEventListener('reset', () => {
            const restoreFocus = document.activeElement === reset;
            requestAnimationFrame(() => {
                update();
                if (restoreFocus) value.focus();
            });
        });
        document.addEventListener('keydown', event => {
            if (event.key !== 'Escape' || event.defaultPrevented || form.inert) return;
            if (CSS.supports('selector(:open)') && color.matches(':open')) return;

            setOpen(false);
            toggle.focus();
        });
    })();
</script>

<style>
    body[data-playground] {
        --progress-panel-width: 240px;
        --progress-panel-ease: cubic-bezier(.23, 1, .32, 1);
        min-height: 340px;
    }
    body[data-playground] .demo-actions {
        min-height: 340px;
        padding: 16px;
    }
    body:has(#progress-playground) .demo-actions { margin-inline-end: 0; }
    body[data-playground] .playground-toggle {
        color: color-mix(in oklab, var(--jds-muted) 82%, var(--jds-background));
    }
    body[data-playground] .playground-toggle:is(:hover, [aria-expanded="true"]) {
        color: var(--jds-foreground);
    }

    #progress-playground {
        position: static;
        width: 100%;
        padding: 12px 16px 24px;
        gap: 20px;
        background: transparent;
    }
    #progress-playground[inert] { display: none; }
    #progress-playground :is(.playground-field label, legend, .jds-switch__content > span:not(.jds-switch__control), output) {
        color: var(--jds-muted);
        font: 400 12px/16px "JetBrains Mono Variable", "JetBrains Mono", ui-monospace, monospace;
    }
    #progress-playground output { color: var(--jds-foreground); }
    #progress-playground .jds-switch__content { width: 100%; height: 24px; justify-content: space-between; }

    .progress-playground-reset { display: flex; align-items: center; height: 32px; }
    #progress-playground .playground-reset {
        align-self: center;
        height: 28px;
        margin-inline-start: -10px;
        padding-inline: 10px;
        gap: 6px;
        border-radius: 9999px;
        color: var(--jds-muted);
        font-size: 12px;
    }
    #progress-playground .playground-reset:disabled { opacity: .5; }
    #progress-playground .playground-reset:hover:enabled { background: var(--jds-default); color: var(--jds-foreground); }
    #progress-playground .playground-reset svg { width: 14px; height: 14px; }

    #progress-playground [type="range"] {
        --progress-slider-stop: calc(14px + (100% - 28px) * var(--progress-slider-ratio, .6));
        display: block;
        appearance: none;
        width: 100%;
        height: 20px;
        margin: 0;
        padding: 0;
        border: 0;
        border-radius: 9999px;
        background: linear-gradient(to right, var(--jds-accent) var(--progress-slider-stop), var(--jds-default) var(--progress-slider-stop));
        cursor: grab;
    }
    #progress-playground [type="range"]:active { cursor: grabbing; }
    #progress-playground [type="range"]:focus-visible { outline: 2px solid var(--jds-focus); outline-offset: 2px; }
    #progress-playground [type="range"]::-webkit-slider-thumb {
        appearance: none;
        box-sizing: border-box;
        width: 28px;
        height: 20px;
        border: 2px solid var(--jds-accent);
        border-radius: 9999px;
        background: var(--jds-accent-foreground);
    }
    #progress-playground [type="range"]::-moz-range-thumb {
        box-sizing: border-box;
        width: 28px;
        height: 20px;
        border: 2px solid var(--jds-accent);
        border-radius: 9999px;
        background: var(--jds-accent-foreground);
    }

    .progress-playground-select { position: relative; }
    .progress-playground-select select { display: block; appearance: none; padding-inline-end: 2rem; cursor: pointer; }
    .progress-playground-select::after {
        position: absolute;
        inset-inline-end: 13px;
        inset-block-start: calc(50% - 5px);
        width: 6px;
        height: 6px;
        border: solid var(--jds-muted);
        border-width: 0 1.5px 1.5px 0;
        transform: rotate(45deg);
        pointer-events: none;
        content: "";
    }

    @supports (appearance: base-select) {
        .progress-playground-select select,
        .progress-playground-select select::picker(select) {
            appearance: base-select;
        }
        .progress-playground-select select::picker-icon { display: none; }
        .progress-playground-select select::picker(select) {
            padding: 3px;
            border: 1px solid var(--jds-border);
            border-radius: 20px;
            background: var(--jds-overlay);
            color: var(--jds-overlay-foreground);
            box-shadow: var(--jds-overlay-shadow);
            font: 500 .875rem/1.25rem "Pretendard Variable", "Pretendard", system-ui, sans-serif;
        }
        .progress-playground-select option {
            box-sizing: border-box;
            min-height: 40px;
            align-items: center;
            padding-inline: 12px;
            border-radius: 12px;
            cursor: pointer;
        }
        .progress-playground-select option:is(:hover, :focus-visible) {
            background: var(--jds-default);
        }
        .progress-playground-select option::checkmark {
            order: 1;
            margin-inline-start: auto;
            font-size: 12px;
        }
    }

    #progress-playground .playground-segments { border-radius: 16px; }
    #progress-playground .playground-segments label { border-radius: 14px; color: var(--jds-muted); font-size: 12px; }
    #progress-playground .playground-segments label:hover { color: var(--jds-foreground); }
    #progress-playground .playground-segments label:has(:checked) {
        background: var(--jds-surface);
        box-shadow: 0 1px 2px rgb(0 0 0 / .06);
        color: var(--jds-foreground);
    }
    :root[data-jds-theme="dark"] #progress-playground .playground-segments label:has(:checked) {
        background: color-mix(in oklab, var(--jds-default) 88%, var(--jds-foreground));
    }

    :root[data-preview-sm] body[data-playground] .demo-actions { padding: 32px; }
    :root[data-preview-md] body[data-playground] .demo-actions:where([data-progress-controls-used] *) {
        transition: padding-inline-end 300ms var(--progress-panel-ease);
    }
    :root[data-preview-md] body[data-playground]:has(#progress-playground:not([inert])) .demo-actions {
        padding-inline-end: var(--progress-panel-width);
    }
    :root[data-preview-md] #progress-playground {
        position: absolute;
        inset: 0 0 0 auto;
        display: flex;
        width: var(--progress-panel-width);
        transition: opacity 200ms var(--progress-panel-ease), transform 300ms var(--progress-panel-ease), visibility 0s;
    }
    :root[data-preview-md] #progress-playground[inert] {
        visibility: hidden;
        opacity: 0;
        transform: translateX(8px);
        transition: opacity 150ms ease-out, transform 150ms ease-out, visibility 0s 150ms;
    }

    :root:not([data-preview-md]) #progress-playground:not([inert]) { animation: progress-panel-enter 200ms var(--progress-panel-ease); }
    @keyframes progress-panel-enter {
        from { opacity: 0; transform: translateY(-4px); }
    }
    @media (prefers-reduced-motion: reduce) {
        :root:not([data-preview-md]) #progress-playground:not([inert]) { animation: none; }
        :root[data-preview-md] body[data-playground] .demo-actions,
        :root[data-preview-md] #progress-playground,
        :root[data-preview-md] #progress-playground[inert] { transition: none; }
    }
</style>
