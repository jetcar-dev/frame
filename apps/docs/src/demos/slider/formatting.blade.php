<x-jds::slider locale="en-US" :default-value="60"
    :format-options="['style' => 'currency', 'currency' => 'USD']" style="max-width: 20rem;">
    <x-jds::label>가격</x-jds::label>
    <x-jds::slider.output />
    <x-jds::slider.track>
        <x-jds::slider.fill />
        <x-jds::slider.thumb />
    </x-jds::slider.track>
</x-jds::slider>
