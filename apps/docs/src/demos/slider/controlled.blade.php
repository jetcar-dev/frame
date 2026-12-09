<div style="display: grid; gap: 1rem; width: 100%; max-width: 20rem;">
    <x-jds::slider id="volume" :value="25">
        <x-jds::label>볼륨</x-jds::label>
        <x-jds::slider.output />
        <x-jds::slider.track>
            <x-jds::slider.fill />
            <x-jds::slider.thumb />
        </x-jds::slider.track>
    </x-jds::slider>
    <p style="margin: 0; font-size: 0.875rem; line-height: 1.25rem; color: var(--jds-muted);">
        현재 값: <span id="volume-value">25</span>
    </p>
</div>

<script>
    const volume = document.getElementById('volume');

    volume.addEventListener('jds:slider-change', ({detail}) => {
        volume.dispatchEvent(new CustomEvent('jds:slider-set-value', {detail}));
        document.getElementById('volume-value').textContent = detail.value;
    });
</script>
