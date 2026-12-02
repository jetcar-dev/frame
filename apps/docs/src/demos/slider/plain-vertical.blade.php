<div style="height: 16rem; display: flex; align-items: center; justify-content: center;">
    <x-jds::slider orientation="vertical" :default-value="30">
        <x-jds::label>볼륨</x-jds::label>
        <x-jds::slider.output />
        <x-jds::slider.track>
            <x-jds::slider.fill />
            <x-jds::slider.thumb />
        </x-jds::slider.track>
    </x-jds::slider>
</div>
