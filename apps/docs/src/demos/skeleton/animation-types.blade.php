<div class="skeleton-animation-samples">
    @foreach (['shimmer' => 'Shimmer', 'pulse' => 'Pulse', 'none' => 'None'] as $animation => $label)
        <div>
            <p>{{ $label }}</p>
            <div style="display: grid; gap: .75rem; padding: 1rem;">
                <x-jds::skeleton :animation-type="$animation" style="height: 5rem; border-radius: var(--jds-radius);" />
                <x-jds::skeleton :animation-type="$animation" style="width: 60%; height: .75rem; border-radius: var(--jds-radius);" />
                <x-jds::skeleton :animation-type="$animation" style="width: 80%; height: .75rem; border-radius: var(--jds-radius);" />
            </div>
        </div>
    @endforeach
</div>

<style>
    .skeleton-animation-samples { width: min(100%, 36rem); display: grid; gap: 1.5rem; }
    .skeleton-animation-samples p { margin: 0 0 .5rem; color: var(--jds-muted); font-size: .75rem; line-height: 1rem; }
    @media (width >= 40rem) {
        .skeleton-animation-samples { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (width >= 64rem) {
        .skeleton-animation-samples { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }
</style>
