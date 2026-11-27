<div style="width: min(100%, 16rem); display: grid; gap: 1.5rem;">
    @foreach (['default', 'accent', 'success', 'warning', 'danger'] as $color)
        <x-jds::progress-bar :color="$color" value="50">
            <x-jds::label>{{ ucfirst($color) }}</x-jds::label>
            <x-jds::progress-bar.output />
            <x-jds::progress-bar.track>
                <x-jds::progress-bar.fill />
            </x-jds::progress-bar.track>
        </x-jds::progress-bar>
    @endforeach
</div>
