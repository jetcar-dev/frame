<x-jds::surface class="billing-surface">
    <h3>Billing overview</h3>
    <p>View invoices and payment methods in one place.</p>
</x-jds::surface>

<style>
    .billing-surface {
        width: min(100%, 24rem);
        padding: 1rem;
        border: 1px solid color-mix(in oklab, var(--jds-accent) 15%, transparent);
        border-radius: 12px;
        background-image: linear-gradient(
            to bottom right in oklab,
            color-mix(in oklab, var(--jds-accent) 8%, transparent),
            var(--jds-surface),
            var(--jds-surface-secondary)
        );
    }

    .billing-surface h3,
    .billing-surface p { font-size: .875rem; line-height: 1.25rem; }
    .billing-surface h3 { font-weight: 600; }
    .billing-surface p { color: var(--jds-muted); }
</style>
