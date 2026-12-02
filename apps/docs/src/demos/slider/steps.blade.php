<x-jds::slider :default-value="40" :step="10" style="max-width: 20rem;">
    <x-jds::label>볼륨</x-jds::label>
    <x-jds::slider.output />
    <x-jds::slider.track>
        <x-jds::slider.fill />
        <x-jds::slider.steps />
        <x-jds::slider.thumb />
    </x-jds::slider.track>
</x-jds::slider>
