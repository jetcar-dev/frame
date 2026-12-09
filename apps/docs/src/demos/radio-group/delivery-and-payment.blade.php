<div class="purchase-options">
    <x-jds::radio-group name="delivery" default-value="express" variant="secondary">
        <x-jds::label>Delivery method</x-jds::label>
        <div class="purchase-grid delivery-grid">
            <x-jds::radio value="standard">
                <x-jds::radio.content class="purchase-option delivery-option">
                    <x-jds::radio.control class="purchase-control">
                        <x-jds::radio.indicator />
                    </x-jds::radio.control>
                    <span class="purchase-details">
                        <span>Standard</span>
                        <x-jds::description element-type="span">4-10 business days</x-jds::description>
                    </span>
                    <strong>$5.00</strong>
                </x-jds::radio.content>
            </x-jds::radio>
            <x-jds::radio value="express">
                <x-jds::radio.content class="purchase-option delivery-option">
                    <x-jds::radio.control class="purchase-control">
                        <x-jds::radio.indicator />
                    </x-jds::radio.control>
                    <span class="purchase-details">
                        <span>Express</span>
                        <x-jds::description element-type="span">2-5 business days</x-jds::description>
                    </span>
                    <strong>$16.00</strong>
                </x-jds::radio.content>
            </x-jds::radio>
            <x-jds::radio value="super-fast">
                <x-jds::radio.content class="purchase-option delivery-option">
                    <x-jds::radio.control class="purchase-control">
                        <x-jds::radio.indicator />
                    </x-jds::radio.control>
                    <span class="purchase-details">
                        <span>Super Fast</span>
                        <x-jds::description element-type="span">1 business day</x-jds::description>
                    </span>
                    <strong>$25.00</strong>
                </x-jds::radio.content>
            </x-jds::radio>
        </div>
    </x-jds::radio-group>
    <x-jds::radio-group name="payment" default-value="visa" variant="secondary">
        <x-jds::label>Payment method</x-jds::label>
        <div class="purchase-grid payment-grid">
            <x-jds::radio value="mastercard" aria-label="Mastercard ending in 8304">
                <x-jds::radio.content class="purchase-option payment-option">
                    <x-jds::radio.control class="purchase-control">
                        <x-jds::radio.indicator />
                    </x-jds::radio.control>
                    <span class="payment-mark" aria-hidden="true">MC</span>
                    <span class="purchase-details">
                        <span>**** 8304</span>
                        <x-jds::description element-type="span">Exp. on 01/2026</x-jds::description>
                    </span>
                </x-jds::radio.content>
            </x-jds::radio>
            <x-jds::radio value="visa" aria-label="Visa ending in 0123">
                <x-jds::radio.content class="purchase-option payment-option">
                    <x-jds::radio.control class="purchase-control">
                        <x-jds::radio.indicator />
                    </x-jds::radio.control>
                    <span class="payment-mark" aria-hidden="true">VISA</span>
                    <span class="purchase-details">
                        <span>**** 0123</span>
                        <x-jds::description element-type="span">Exp. on 01/2026</x-jds::description>
                    </span>
                </x-jds::radio.content>
            </x-jds::radio>
            <x-jds::radio value="paypal">
                <x-jds::radio.content class="purchase-option payment-option">
                    <x-jds::radio.control class="purchase-control">
                        <x-jds::radio.indicator />
                    </x-jds::radio.control>
                    <span class="payment-mark" aria-hidden="true">P</span>
                    <span class="purchase-details">
                        <span>PayPal</span>
                        <x-jds::description element-type="span">Pay with PayPal</x-jds::description>
                    </span>
                </x-jds::radio.content>
            </x-jds::radio>
        </div>
    </x-jds::radio-group>
</div>

<style>
    .purchase-options {
        --jds-accent: #006fee;
        --jds-accent-hover: var(--jds-accent);
        --jds-accent-foreground: var(--jds-white);
        --jds-focus: var(--jds-accent);
        --jds-field-border-width: 2px;
        display: grid;
        gap: 2.5rem;
        width: min(100%, 32rem);
    }
    .purchase-grid { display: grid; gap: 0 1rem; }
    .purchase-option {
        box-sizing: border-box;
        width: 100%;
        padding: 1rem 1.25rem;
        border: 1px solid transparent;
        border-radius: .75rem;
        background: var(--jds-surface);
        transition: background-color 150ms var(--jds-ease-out), border-color 150ms var(--jds-ease-out);
    }
    .purchase-option:has(:checked), .delivery-option[data-focus-visible="true"] {
        border-color: var(--jds-accent);
        background: color-mix(in oklab, var(--jds-accent) 10%, transparent);
    }
    .purchase-option .purchase-control {
        position: absolute; inset-block-start: .75rem; inset-inline-end: 1rem; width: 1.25rem; height: 1.25rem;
    }
    .delivery-option { flex-direction: column; gap: 1.5rem; }
    .delivery-option strong { font-weight: 600; }
    .payment-option { align-items: flex-start; gap: 1rem; }
    .payment-mark { display: grid; flex: none; place-items: center; width: 1.5rem; height: 1.5rem; font-size: .625rem; font-weight: 700; }
    .purchase-details { display: flex; flex-direction: column; gap: .25rem; }
    @media (width >= 32rem) {
        .delivery-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .payment-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (prefers-reduced-motion: reduce) { .purchase-option { transition: none; } }
</style>
