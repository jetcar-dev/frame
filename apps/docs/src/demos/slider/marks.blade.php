<x-jds::slider :default-value="40" style="max-width: 20rem;">
    <x-jds::label>볼륨</x-jds::label>
    <x-jds::slider.output />
    <x-jds::slider.track>
        <x-jds::slider.fill />
        <x-jds::slider.thumb />
    </x-jds::slider.track>
    <x-jds::slider.marks>
        <x-jds::slider.mark :value="0">꺼짐</x-jds::slider.mark>
        <x-jds::slider.mark :value="20">작게</x-jds::slider.mark>
        <x-jds::slider.mark :value="60">크게</x-jds::slider.mark>
        <x-jds::slider.mark :value="100">최대</x-jds::slider.mark>
    </x-jds::slider.marks>
</x-jds::slider>
