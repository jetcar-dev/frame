<div style="display: flex; align-items: flex-end; gap: 1.5rem;">
    @foreach ([['Thin circle', 17, 2], ['Default circle', 16, 4], ['Thick circle', 15, 6]] as [$label, $radius, $strokeWidth])
        <x-jds::progress-circle value="60" :aria-label="$label">
            <x-jds::progress-circle.track>
                <x-jds::progress-circle.track-circle :r="$radius" :stroke-width="$strokeWidth" />
                <x-jds::progress-circle.fill-circle :r="$radius" :stroke-width="$strokeWidth" />
            </x-jds::progress-circle.track>
        </x-jds::progress-circle>
    @endforeach
</div>
