<x-jds::slider :default-value="[25, 75]" style="max-width: 20rem;">
    <x-jds::label>범위</x-jds::label>
    <x-jds::slider.output>
        <span data-jds-slider-value="0">25</span> – <span data-jds-slider-value="1">75</span>
    </x-jds::slider.output>
    <x-jds::slider.track>
        <x-jds::slider.fill />
        <x-jds::slider.thumb :index="0" aria-label="시작 값" />
        <x-jds::slider.thumb :index="1" aria-label="끝 값" />
    </x-jds::slider.track>
</x-jds::slider>
