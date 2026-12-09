<button type="button" class="playground-toggle" aria-label="Switch 설정" aria-expanded="false" aria-controls="switch-playground">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true">
        <path d="M3 8h6m5 0h7M3 16h9m5 0h4" />
        <circle cx="11.5" cy="8" r="2.5" />
        <circle cx="14.5" cy="16" r="2.5" />
    </svg>
</button>

<form id="switch-playground" data-demo-playground aria-label="Switch 설정" inert>
    <div class="switch-playground-reset-row">
        <button type="reset" class="playground-reset" disabled>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 11a8 8 0 1 1 2.3 6M4 5v6h6" />
            </svg>
            Reset
        </button>
    </div>

    <fieldset class="playground-size">
        <legend>size</legend>
        <div class="playground-segments">
            <label><input type="radio" name="size" value="sm">sm</label>
            <label><input type="radio" name="size" value="md" checked>md</label>
            <label><input type="radio" name="size" value="lg">lg</label>
        </div>
    </fieldset>

    <div class="switch-playground-states">
        @foreach (['disabled' => 'disabled', 'readonly' => 'is-read-only'] as $name => $label)
            <x-jds::switch :name="$name">
                <x-slot:content>
                    <span>{{ $label }}</span>
                    <x-jds::switch.control>
                        <x-jds::switch.thumb />
                    </x-jds::switch.control>
                </x-slot:content>
            </x-jds::switch>
        @endforeach
    </div>
</form>

<script>
    const playground = document.getElementById('switch-playground');
    const toggle = document.querySelector('.playground-toggle');
    const field = document.querySelector('.demo-actions [data-slot="switch"]');
    const input = field.querySelector('input');
    const sizes = [...playground.querySelectorAll('[name="size"]')].map(option => 'jds-switch--' + option.value);
    const reset = playground.querySelector('[type="reset"]');
    const size = playground.elements.namedItem('size');
    const disabled = playground.elements.namedItem('disabled');
    const readOnly = playground.elements.namedItem('readonly');

    function syncReset() {
        reset.disabled = size.value === 'md' && !disabled.checked
            && !readOnly.checked && input.checked === input.defaultChecked;
    }

    function updatePreview() {
        field.classList.remove(...sizes);
        field.classList.add('jds-switch--' + size.value);
        input.disabled = disabled.checked;
        if (readOnly.checked) input.setAttribute('aria-readonly', 'true');
        else input.removeAttribute('aria-readonly');
        syncReset();
    }

    function setOpen(open) {
        playground.inert = !open;
        toggle.setAttribute('aria-expanded', String(open));
    }

    new ResizeObserver(() => {
        const height = Math.ceil(document.body.getBoundingClientRect().height);
        window.parent.postMessage({type: 'jds:field-preview-height', height}, '*');
    }).observe(document.body);

    toggle.addEventListener('click', () => setOpen(playground.inert));
    input.addEventListener('change', syncReset);
    playground.addEventListener('change', updatePreview);
    playground.addEventListener('reset', () => {
        const restoreFocus = document.activeElement === reset;
        requestAnimationFrame(() => {
            input.checked = input.defaultChecked;
            input.dispatchEvent(new Event('change', {bubbles: true}));
            updatePreview();
            if (restoreFocus) playground.querySelector('[name="size"]:checked')?.focus();
        });
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !playground.inert) {
            setOpen(false);
            toggle.focus();
        }
    });
</script>

<style>
    body[data-component="switch"][data-playground] {
        --switch-panel-width: 240px;
        --switch-panel-ease: cubic-bezier(.23, 1, .32, 1);
        min-height: 340px;
    }

    body[data-component="switch"][data-playground] .demo-actions {
        margin-inline-end: 0;
        min-height: 340px;
        padding: 16px;
    }

    body[data-component="switch"] .playground-toggle {
        color: color-mix(in oklab, var(--jds-muted) 82%, var(--jds-background));
    }

    body[data-component="switch"] .playground-toggle:is(:hover, [aria-expanded="true"]) {
        color: var(--jds-foreground);
    }

    #switch-playground {
        position: static;
        width: 100%;
        gap: 20px;
        padding: 12px 16px 24px;
        background: transparent;
    }

    #switch-playground[inert] { display: none; }
    :root:not([data-preview-md]) #switch-playground:not([inert]) {
        animation: switch-panel-enter 200ms var(--switch-panel-ease);
    }

    @keyframes switch-panel-enter {
        from { opacity: 0; transform: translateY(-4px); }
    }

    #switch-playground .playground-size legend,
    #switch-playground .switch-playground-states .jds-switch__content > span:not(.jds-switch__control) {
        color: var(--jds-muted);
        font: 400 12px/16px "JetBrains Mono Variable", "JetBrains Mono", ui-monospace, monospace;
    }

    #switch-playground .playground-segments { border-radius: 16px; }
    #switch-playground .playground-segments label {
        border-radius: 14px;
        color: var(--jds-muted);
        font-size: 12px;
        font-weight: 500;
        line-height: calc(1.25 / .875);
    }
    #switch-playground .playground-segments label:hover { color: var(--jds-foreground); }
    #switch-playground .playground-segments label:has(:checked) {
        background: var(--jds-surface);
        box-shadow: 0 1px 2px rgb(0 0 0 / .06);
        color: var(--jds-foreground);
    }
    :root[data-jds-theme="dark"] #switch-playground .playground-segments label:has(:checked) {
        background: color-mix(in oklab, var(--jds-default) 88%, var(--jds-foreground));
    }

    .switch-playground-reset-row { display: flex; align-items: center; height: 32px; }
    #switch-playground .playground-reset {
        align-self: center;
        height: 28px;
        margin-inline-start: -10px;
        padding-inline: 10px;
        gap: 6px;
        border-radius: 9999px;
        color: var(--jds-muted);
        font-size: 12px;
    }
    #switch-playground .playground-reset:hover:enabled { background: var(--jds-default); color: var(--jds-foreground); }
    #switch-playground .playground-reset:disabled { opacity: .5; }
    #switch-playground .playground-reset svg { width: 14px; height: 14px; }

    .switch-playground-states { display: grid; gap: 12px; }
    .switch-playground-states .jds-switch__content { justify-content: space-between; width: 100%; height: 24px; }

    :root[data-preview-sm] body[data-component="switch"][data-playground] .demo-actions { padding: 32px; }

    :root[data-preview-md] body[data-component="switch"][data-playground] .demo-actions {
        transition: padding-inline-end 300ms var(--switch-panel-ease);
    }
    :root[data-preview-md] body[data-component="switch"][data-playground]:has(#switch-playground:not([inert])) .demo-actions {
        padding-inline-end: var(--switch-panel-width);
    }

    :root[data-preview-md] #switch-playground {
        position: absolute;
        inset: 0 0 0 auto;
        display: flex;
        width: var(--switch-panel-width);
        transition: opacity 200ms var(--switch-panel-ease), transform 300ms var(--switch-panel-ease), visibility 0s;
    }
    :root[data-preview-md] #switch-playground[inert] {
        visibility: hidden;
        opacity: 0;
        transform: translateX(8px);
        transition: opacity 150ms ease-out, transform 150ms ease-out, visibility 0s 150ms;
    }

    @media (prefers-reduced-motion: reduce) {
        :root:not([data-preview-md]) #switch-playground:not([inert]) { animation: none; }
        :root[data-preview-md] body[data-component="switch"][data-playground] .demo-actions,
        :root[data-preview-md] #switch-playground,
        :root[data-preview-md] #switch-playground[inert] { transition: none; }
    }
</style>
