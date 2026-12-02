<x-jds::slider :default-value="[100, 500]" :max-value="1000" :step="50"
    locale="en-US" :format-options="['style' => 'currency', 'currency' => 'USD']" style="max-width: 20rem;">
    <x-jds::label>가격 범위</x-jds::label>
    <x-jds::slider.output />
    <x-jds::slider.track>
        <x-jds::slider.fill />
        <x-jds::slider.thumb :index="0" aria-label="시작 값" />
        <x-jds::slider.thumb :index="1" aria-label="끝 값" />
    </x-jds::slider.track>
</x-jds::slider>
