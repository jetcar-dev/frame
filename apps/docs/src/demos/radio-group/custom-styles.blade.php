<x-jds::radio-group name="billing" default-value="yearly" variant="secondary" class="billing-cycle">
    <x-jds::label>Billing cycle</x-jds::label>
    <x-jds::description>Choose how often you are charged.</x-jds::description>
    <x-jds::radio value="monthly">
        <x-jds::radio.content class="billing-option">
            <x-jds::radio.control class="billing-control">
                <x-jds::radio.indicator />
            </x-jds::radio.control>
            <span class="billing-details"><span>Monthly</span><x-jds::description element-type="span">$12 billed every month</x-jds::description></span>
        </x-jds::radio.content>
    </x-jds::radio>
    <x-jds::radio value="yearly">
        <x-jds::radio.content class="billing-option">
            <x-jds::radio.control class="billing-control">
                <x-jds::radio.indicator />
            </x-jds::radio.control>
            <span class="billing-details"><span>Yearly</span><x-jds::description element-type="span">$120 billed once a year</x-jds::description></span>
        </x-jds::radio.content>
    </x-jds::radio>
</x-jds::radio-group>

<style>
    .billing-cycle { width: min(100%, 24rem); gap: .75rem; }
    .billing-cycle[data-orientation="vertical"] .jds-radio { margin: 0; }
    .billing-option {
        box-sizing: border-box;
        width: 100%;
        align-items: start;
        padding: .75rem 1rem;
        border: 1px solid color-mix(in oklab, var(--jds-success) 10%, transparent);
        border-radius: .75rem;
        background: color-mix(in oklab, var(--jds-success-soft) 30%, transparent);
        transition: background-color 150ms var(--jds-ease-out), border-color 150ms var(--jds-ease-out);
    }
    .billing-details { display: flex; flex-direction: column; gap: .125rem; }
    .billing-option:has(:checked) {
        --jds-accent: var(--jds-success);
        --jds-accent-hover: var(--jds-success-hover);
        --jds-accent-foreground: var(--jds-success-foreground);
        border-color: color-mix(in oklab, var(--jds-success) 30%, transparent);
        background: var(--jds-success-soft);
        color: var(--jds-success-soft-foreground);
    }
    .billing-option:has(:checked) .jds-description {
        color: color-mix(in oklab, var(--jds-success-soft-foreground) 80%, transparent);
    }
    .billing-option[data-hovered="true"] { background: var(--jds-success-soft-hover); }
    .billing-option[data-focus-visible="true"] { box-shadow: 0 0 0 2px color-mix(in oklab, var(--jds-success) 15%, transparent); }
    .billing-option .billing-control {
        width: 1.25rem;
        height: 1.25rem;
        margin-block-start: .125rem;
        border: 1px solid var(--jds-border);
        border-radius: 50%;
    }
    .billing-option:has(:checked) .billing-control { border-color: transparent; }
    .billing-option .jds-radio__indicator:empty::before { border-radius: 50%; }
    .billing-option:has(:checked):not([data-pressed="true"]) .jds-radio__indicator:empty::before { scale: .5; }
    @media (prefers-reduced-motion: reduce) { .billing-option { transition: none; } }
</style>
