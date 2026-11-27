<div style="display: grid; width: min(100%, 16rem); gap: 1.5rem;">
    @foreach (['default', 'accent', 'success', 'warning', 'danger'] as $color)
        <x-jds::meter :color="$color" value="50">
            <x-jds::label>{{ ucfirst($color) }}</x-jds::label>
            <x-jds::meter.output />
            <x-jds::meter.track>
                <x-jds::meter.fill />
            </x-jds::meter.track>
        </x-jds::meter>
    @endforeach
</div>
