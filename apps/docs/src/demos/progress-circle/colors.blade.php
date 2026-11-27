<div style="display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 1.5rem;">
    @foreach (['default', 'accent', 'success', 'warning', 'danger'] as $color)
        <x-jds::progress-circle :color="$color" value="60" :aria-label="ucfirst($color)">
            <x-jds::progress-circle.track>
                <x-jds::progress-circle.track-circle />
                <x-jds::progress-circle.fill-circle />
            </x-jds::progress-circle.track>
        </x-jds::progress-circle>
    @endforeach
</div>
