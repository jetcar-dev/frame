<x-jds::slider :default-value="[0.2, 0.8]" :max-value="1" :step="0.1" style="max-width: 20rem;">
    <x-jds::label>범위</x-jds::label>
    <x-jds::slider.output />
    <x-jds::slider.track>
        <x-jds::slider.fill />
        <x-jds::slider.steps />
        <x-jds::slider.thumb :index="0" aria-label="시작 값" />
        <x-jds::slider.thumb :index="1" aria-label="끝 값" />
    </x-jds::slider.track>
    <x-jds::slider.marks>
        <x-jds::slider.mark :value="0" />
        <x-jds::slider.mark :value="0.5" />
        <x-jds::slider.mark :value="1" />
    </x-jds::slider.marks>
</x-jds::slider>
