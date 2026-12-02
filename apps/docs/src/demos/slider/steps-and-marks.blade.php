<x-jds::slider :default-value="0.4" :max-value="1" :step="0.1" style="max-width: 20rem;">
    <x-jds::label>볼륨</x-jds::label>
    <x-jds::slider.output />
    <x-jds::slider.track>
        <x-jds::slider.fill />
        <x-jds::slider.steps />
        <x-jds::slider.thumb />
    </x-jds::slider.track>
    <x-jds::slider.marks>
        <x-jds::slider.mark :value="0" />
        <x-jds::slider.mark :value="0.5" />
        <x-jds::slider.mark :value="1" />
    </x-jds::slider.marks>
</x-jds::slider>
