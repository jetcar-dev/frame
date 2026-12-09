<x-jds::surface class="example-surface">
    <h3>Surface Content</h3>
    <p>This is a default surface variant. It uses bg-surface styling.</p>
</x-jds::surface>

<style>
    .example-surface {
        display: flex;
        flex-direction: column;
        min-width: min(100%, 320px);
        gap: .75rem;
        padding: 1.5rem;
        border-radius: 24px;
    }

    .example-surface h3 { font-size: 1rem; line-height: 1.5rem; font-weight: 600; }
    .example-surface p { font-size: .875rem; line-height: 1.25rem; color: var(--jds-muted); }

</style>
