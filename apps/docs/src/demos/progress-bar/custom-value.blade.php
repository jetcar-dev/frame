<div class="progress-scale">
    <div class="progress-scale__preview">
        <x-jds::progress-bar id="revenue-progress" value="750" max-value="1000" aria-label="Revenue" style="max-width: 13rem;">
            <x-jds::label>Progress</x-jds::label>
            <x-jds::progress-bar.output id="revenue-progress-output" />
            <x-jds::progress-bar.track>
                <x-jds::progress-bar.fill />
            </x-jds::progress-bar.track>
        </x-jds::progress-bar>
    </div>

    <x-jds::separator class="progress-scale__horizontal" is-decorative />
    <x-jds::separator class="progress-scale__vertical" orientation="vertical" is-decorative />

    <fieldset class="progress-scale__options">
        <legend>Options</legend>
        @foreach ([['value', 'Value', 750, 0, 1000], ['min', 'Min Value', 0, 0, 999], ['max', 'Max Value', 1000, 1, 2000]] as [$key, $label, $initial, $min, $max])
            <div class="progress-scale__field">
                <x-jds::label for="progress-{{ $key }}">{{ $label }}</x-jds::label>
                <x-jds::input-group variant="secondary" full-width>
                    <button class="progress-scale__step" type="button" data-step="-1" aria-label="Decrease {{ $label }}" @disabled($initial === $min)></button>
                    <x-jds::input-group.input type="number" id="progress-{{ $key }}" :value="$initial" :min="$min" :max="$max" />
                    <button class="progress-scale__step" type="button" data-step="1" aria-label="Increase {{ $label }}"></button>
                    <span class="progress-scale__number" aria-hidden="true">{{ number_format($initial) }}</span>
                </x-jds::input-group>
            </div>
        @endforeach
        <div class="progress-scale__field">
            <x-jds::label for="progress-format">Format</x-jds::label>
            <div class="progress-scale__select">
                <select id="progress-format">
                    <option value="currency">Currency</option>
                    <option value="percent" selected>Percent</option>
                    <option value="decimal">Decimal</option>
                    <option value="unit">Unit</option>
                </select>
            </div>
        </div>
    </fieldset>
</div>

<script>
    (() => {
        const preview = document.getElementById('revenue-progress');
        const output = document.getElementById('revenue-progress-output');
        const value = document.getElementById('progress-value');
        const min = document.getElementById('progress-min');
        const max = document.getElementById('progress-max');
        const format = document.getElementById('progress-format');
        const controls = format.closest('fieldset');
        const numberFormat = new Intl.NumberFormat('en-US');
        const formats = {
            currency: {style: 'currency', currency: 'USD'},
            percent: {style: 'percent'},
            decimal: {style: 'decimal'},
            unit: {style: 'unit', unit: 'mile'},
        };
        const clamp = (number, lower, upper) => Math.max(lower, Math.min(number, upper));

        function updateProgress(commit = false) {
            const numbers = [value.valueAsNumber, min.valueAsNumber, max.valueAsNumber];
            if (numbers.some(number => !Number.isFinite(number))) {
                if (commit) {
                    value.value = preview.getAttribute('aria-valuenow');
                    min.value = preview.getAttribute('aria-valuemin');
                    max.value = preview.getAttribute('aria-valuemax');
                }
                return;
            }
            const upper = clamp(max.valueAsNumber, 1, 2000);
            const lower = clamp(min.valueAsNumber, 0, upper - 1);
            const current = clamp(value.valueAsNumber, lower, upper);
            const fraction = (current - lower) / (upper - lower);
            const label = new Intl.NumberFormat('en-US', formats[format.value])
                .format(format.value === 'percent' ? fraction : current);

            min.max = upper - 1;
            max.min = lower + 1;
            value.min = lower;
            value.max = upper;
            for (const [field, amount] of [[value, current], [min, lower], [max, upper]]) {
                field.parentElement.querySelector('.progress-scale__number').textContent = numberFormat.format(amount);
                field.previousElementSibling.disabled = amount <= Number(field.min);
                field.nextElementSibling.disabled = amount >= Number(field.max);
            }
            if (commit) {
                value.value = current;
                min.value = lower;
                max.value = upper;
            }
            preview.setAttribute('aria-valuemin', lower);
            preview.setAttribute('aria-valuemax', upper);
            preview.setAttribute('aria-valuenow', current);
            preview.setAttribute('aria-valuetext', label);
            preview.style.setProperty('--progress-bar-percentage', `${fraction * 100}%`);
            output.textContent = label;
        }

        controls.addEventListener('input', () => updateProgress());
        controls.addEventListener('change', () => updateProgress(true));
        controls.addEventListener('click', event => {
            const button = event.target.closest('[data-step]');
            if (!button) return;
            const input = button.parentElement.querySelector('input');
            if (button.dataset.step === '1') input.stepUp();
            else input.stepDown();
            updateProgress(true);
        });
    })();
</script>

<style>
    .progress-scale { width: 100%; display: flex; flex-direction: column; gap: 1.5rem; }
    .progress-scale__preview { display: flex; flex: 1; justify-content: center; min-width: 0; max-width: 28rem; }
    .progress-scale .progress-scale__vertical { display: none; }
    .progress-scale__options {
        box-sizing: border-box;
        display: grid;
        width: min(100%, 13rem);
        min-width: 0;
        gap: .75rem;
        margin: 0;
        padding: 0;
        border: 0;
    }
    .progress-scale__options legend { padding: 0; margin-bottom: .75rem; color: var(--jds-muted); font-weight: 500; font-size: .75rem; line-height: 1rem; }
    .progress-scale__field { display: grid; }
    .progress-scale__field:has(select) { gap: .25rem; }
    .progress-scale__field :is(.jds-input-group, select) { box-sizing: border-box; height: 2.5rem; }
    .progress-scale__field > .jds-label { width: fit-content; }
    .progress-scale__field .jds-input-group {
        display: grid;
        grid-template-columns: 40px minmax(0, 1fr) 40px;
        align-items: stretch;
        overflow: hidden;
    }
    .progress-scale__field input,
    .progress-scale__number {
        grid-area: 1 / 2;
        padding-inline: .75rem;
        font-variant-numeric: tabular-nums;
    }
    .progress-scale__field input { appearance: textfield; border-radius: 0; }
    .progress-scale__field input:not(:focus) { color: transparent; }
    .progress-scale__field input::-webkit-inner-spin-button { appearance: none; }
    .progress-scale__number { display: flex; align-items: center; pointer-events: none; }
    .progress-scale__field input:focus ~ .progress-scale__number { visibility: hidden; }
    .progress-scale__step {
        display: grid;
        place-items: center;
        border: 0;
        background: transparent;
        color: var(--jds-field-foreground, var(--jds-foreground));
        cursor: pointer;
    }
    .progress-scale__step[data-step="-1"] {
        grid-area: 1 / 1;
        border-inline-end: 1px solid color-mix(in oklab, var(--jds-field-placeholder) 15%, transparent);
    }
    .progress-scale__step[data-step="1"] {
        grid-area: 1 / 3;
        border-inline-start: 1px solid color-mix(in oklab, var(--jds-field-placeholder) 15%, transparent);
    }
    .progress-scale__step::before,
    .progress-scale__step[data-step="1"]::after {
        grid-area: 1 / 1;
        width: 12px;
        height: 1.5px;
        border-radius: 1px;
        background-color: currentColor;
        content: "";
    }
    .progress-scale__step[data-step="1"]::after { transform: rotate(90deg); }
    .progress-scale__step:active:enabled { background-color: color-mix(in oklab, var(--jds-field-foreground) 10%, transparent); }
    .progress-scale__step:disabled { opacity: var(--jds-disabled-opacity); cursor: var(--jds-cursor-disabled); }
    .progress-scale__step:focus-visible { outline: 2px solid var(--jds-focus); outline-offset: -2px; }
    .progress-scale__select { position: relative; }
    .progress-scale__select::after {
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
    .progress-scale__field select {
        display: block;
        appearance: none;
        width: 100%;
        padding-inline: .75rem 2rem;
        border: 0;
        border-radius: var(--jds-field-radius);
        background: var(--jds-default);
        color: var(--jds-foreground);
        font: inherit;
        cursor: pointer;
    }
    @media (width >= 40rem) {
        .progress-scale__field { gap: .25rem; }
        .progress-scale__field :is(.jds-input-group, select) { height: 2.25rem; }
        .progress-scale__field select { font-size: .875rem; }
    }
    @media (width >= 48rem) {
        .progress-scale { flex-direction: row; align-items: center; gap: 2.5rem; }
        .progress-scale .progress-scale__horizontal { display: none; }
        .progress-scale .progress-scale__vertical { display: block; }
        .progress-scale__options { flex-shrink: 0; }
    }
</style>
