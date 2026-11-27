<div style="display: grid; width: min(100%, 16rem); gap: 1.5rem;">
    @foreach ([['sm', 'success', 'Small', 40], ['md', 'accent', 'Medium', 60], ['lg', 'warning', 'Large', 80]] as [$size, $color, $label, $value])
        <x-jds::meter :size="$size" :color="$color" :value="$value">
            <x-jds::label>{{ $label }}</x-jds::label>
            <x-jds::meter.output />
            <x-jds::meter.track>
                <x-jds::meter.fill />
            </x-jds::meter.track>
        </x-jds::meter>
    @endforeach
</div>
