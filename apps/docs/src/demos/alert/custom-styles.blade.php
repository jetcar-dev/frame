<x-jds::alert status="warning" class="billing-alert">
    <x-jds::alert.indicator />
    <x-jds::alert.content>
        <x-jds::alert.title>Payment method expires soon</x-jds::alert.title>
        <x-jds::alert.description>
            The card on file expires on March 28. Enter a new card to keep your paid subscription active and avoid a lapse in service.
        </x-jds::alert.description>
        <x-jds::button class="billing-alert__narrow-action" size="sm" variant="tertiary">Update billing</x-jds::button>
    </x-jds::alert.content>
    <x-jds::button class="billing-alert__wide-action" size="sm" variant="tertiary">Update billing</x-jds::button>
    <x-jds::close-button />
</x-jds::alert>

<style>
    .billing-alert {
        --billing-border: 20%;
        --billing-from: 10%;
        --billing-to: var(--jds-surface-secondary);
        --billing-glow: 15%;

        position: relative;
        width: min(100%, 36rem);
        overflow: hidden;
        border: 1px solid color-mix(in oklab, var(--jds-warning) var(--billing-border), transparent);
        border-radius: calc(var(--jds-radius) * 1.5);
        background-image: linear-gradient(
            to bottom right in oklab,
            color-mix(in oklab, var(--jds-warning) var(--billing-from), transparent),
            var(--jds-surface),
            var(--billing-to)
        );
        box-shadow: 0 1px 3px rgb(0 0 0 / 10%), 0 1px 2px -1px rgb(0 0 0 / 10%);
    }

    [data-jds-theme="dark"] .billing-alert {
        --billing-border: 30%;
        --billing-from: 15%;
        --billing-to: color-mix(in oklab, var(--jds-warning) 5%, transparent);
        --billing-glow: 25%;
    }

    .billing-alert::before {
        position: absolute;
        inset: -2rem -2rem auto auto;
        width: 7rem;
        height: 7rem;
        border-radius: 50%;
        background: color-mix(in oklab, var(--jds-warning) var(--billing-glow), transparent);
        filter: blur(1.5rem);
        pointer-events: none;
        content: "";
    }

    .billing-alert > * { position: relative; }
    .billing-alert .jds-alert__indicator { color: var(--jds-warning); }
    .billing-alert__narrow-action { margin-block-start: .75rem; }
    .billing-alert .billing-alert__wide-action { display: none; }

    @media (width >= 40rem) {
        .billing-alert .billing-alert__narrow-action { display: none; }
        .billing-alert .billing-alert__wide-action { display: inline-flex; }
    }
</style>
