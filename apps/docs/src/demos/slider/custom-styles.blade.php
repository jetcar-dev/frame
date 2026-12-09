<style>
    .demo-brightness .jds-slider__output {
        color: var(--jds-muted);
        font-size: 0.75rem;
        line-height: 1rem;
    }
</style>
<x-jds::slider class="demo-brightness" :default-value="40" style="max-width: 20rem;">
    <x-jds::label>밝기</x-jds::label>
    <x-jds::slider.output />
    <x-jds::slider.track>
        <x-jds::slider.fill />
        <x-jds::slider.thumb />
    </x-jds::slider.track>
</x-jds::slider>
