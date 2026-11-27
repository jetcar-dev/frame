<div style="display: flex; align-items: center; gap: 1.5rem;">
    @foreach ([['sm', 40], ['md', 60], ['lg', 80]] as [$size, $value])
        <x-jds::progress-circle :size="$size" :value="$value" aria-label="Loading">
            <x-jds::progress-circle.track>
                <x-jds::progress-circle.track-circle />
                <x-jds::progress-circle.fill-circle />
            </x-jds::progress-circle.track>
        </x-jds::progress-circle>
    @endforeach
</div>
