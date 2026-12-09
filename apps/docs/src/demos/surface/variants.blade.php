<div class="surface-variants">
    @foreach ([
        'default' => 'This is a default surface variant. It uses bg-surface styling.',
        'secondary' => 'This is a secondary surface variant. It uses bg-surface-secondary styling.',
        'tertiary' => 'This is a tertiary surface variant. It uses bg-surface-tertiary styling.',
        'transparent' => 'This is a transparent surface variant. It has no background, suitable for overlays and cards with custom backgrounds.',
    ] as $variant => $description)
        <div class="surface-variant">
            <p class="surface-variant-label">{{ ucfirst($variant) }}</p>
            <x-jds::surface :variant="$variant" class="surface-variant-panel">
                <h3>Surface Content</h3>
                <p>{{ $description }}</p>
            </x-jds::surface>
        </div>
    @endforeach
</div>

<style>
    .surface-variants,
    .surface-variant,
    .surface-variant-panel {
        display: flex;
        flex-direction: column;
    }

    .surface-variants { max-width: 100%; gap: 1rem; }
    .surface-variant { gap: .5rem; }

    .surface-variant-panel {
        gap: .75rem;
        padding: 1.5rem;
        min-width: min(100%, 320px);
        border-radius: 24px;
    }

    .surface-variant-panel[data-surface-variant="transparent"] { border: 1px solid var(--jds-border); }
    .surface-variant-panel h3 { font-size: 1rem; line-height: 1.5rem; font-weight: 600; }
    .surface-variants p { margin: 0; font-size: .875rem; line-height: 1.25rem; color: var(--jds-muted); }
    .surface-variant-label { font-weight: 500; }

</style>
