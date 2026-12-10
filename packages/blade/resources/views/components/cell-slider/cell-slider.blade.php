<div {{ $rootAttributes() }}>
    @if ($slot->isEmpty() || \Jetcar\Jds\Support\SlotContent::isPlainText($slot))
        <x-jds::cell-slider.track>
            <x-jds::cell-slider.fill />
            <x-jds::cell-slider.thumb />
            <x-jds::cell-slider.label>{{ $label ?? $slot }}</x-jds::cell-slider.label>
            <x-jds::cell-slider.output />
        </x-jds::cell-slider.track>
    @else
        {{ $slot }}
    @endif
</div>
