<div style="width: min(100%, 16rem); display: grid; gap: 1.5rem;">
    @foreach ([['sm', 'Small', 40], ['md', 'Medium', 60], ['lg', 'Large', 80]] as [$size, $label, $value])
        <x-jds::progress-bar :size="$size" :value="$value">
            <x-jds::label>{{ $label }}</x-jds::label>
            <x-jds::progress-bar.output />
            <x-jds::progress-bar.track>
                <x-jds::progress-bar.fill />
            </x-jds::progress-bar.track>
        </x-jds::progress-bar>
    @endforeach
</div>
