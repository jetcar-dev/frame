<div class="skeleton-custom-card">
    <x-jds::skeleton animation-type="none" style="height: 8rem;" />
    <div style="display: grid; gap: .75rem;">
        <x-jds::skeleton animation-type="none" style="width: 60%; height: .75rem;" />
        <x-jds::skeleton animation-type="none" style="width: 80%; height: .75rem;" />
        <x-jds::skeleton animation-type="none" style="width: 40%; height: .75rem;" />
    </div>
</div>

<style>
    .skeleton-custom-card {
        --skeleton-example-background: oklch(.922 0 0);
        --skeleton-example-ring: rgb(0 0 0 / .05);
        --skeleton-example-shine: rgb(255 255 255 / .3);
        --skeleton-example-shine-tail: rgb(255 255 255 / .1);
        box-sizing: border-box;
        width: min(100%, 250px);
        display: grid;
        gap: 1.25rem;
        padding: 1rem;
        border: 1px solid color-mix(in oklab, var(--jds-border) 80%, transparent);
        border-radius: calc(var(--jds-radius) * 1.5);
        background: var(--jds-surface);
        box-shadow: 0 0 0 1px var(--skeleton-example-ring), 0 1px 3px rgb(0 0 0 / .1), 0 1px 2px -1px rgb(0 0 0 / .1);
    }
    [data-jds-theme="dark"] .skeleton-custom-card {
        --skeleton-example-background: oklch(.269 0 0);
        --skeleton-example-ring: rgb(255 255 255 / .1);
        --skeleton-example-shine: rgb(255 255 255 / .1);
        --skeleton-example-shine-tail: rgb(255 255 255 / .04);
    }
    .skeleton-custom-card .jds-skeleton {
        border-radius: var(--jds-radius);
        background: color-mix(in oklab, var(--skeleton-example-background) 90%, transparent);
    }
    .skeleton-custom-card .jds-skeleton::after {
        position: absolute;
        inset: 0;
        content: "";
        background: linear-gradient(120deg, transparent 10%, var(--skeleton-example-shine) 45%, var(--skeleton-example-shine-tail) 55%, transparent 90%);
        animation: skeleton-example-shine 3s ease-in-out infinite;
    }
    @keyframes skeleton-example-shine {
        from { translate: -100% 0; }
        to { translate: 100% 0; }
    }
    @media (prefers-reduced-motion: reduce) {
        .skeleton-custom-card .jds-skeleton::after { content: none; }
    }
    [data-reduce-motion="true"] .skeleton-custom-card .jds-skeleton::after { content: none; }
</style>
