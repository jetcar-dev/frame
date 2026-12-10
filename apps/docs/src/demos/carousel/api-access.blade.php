<div style="display:grid;width:min(100%,20rem);gap:.75rem">
    <x-jds::carousel id="gallery-api" aria-label="현재 위치를 표시하는 캐러셀" style="--jds-carousel-viewport-radius:calc(var(--jds-radius)*2)">
        <x-jds::carousel.content>
            @foreach (range(1, 5) as $number)
                <x-jds::carousel.item>
                    <div style="display:grid;place-items:center;aspect-ratio:1;background:var(--jds-surface-secondary);font-size:2.25rem;font-weight:600">{{ $number }}</div>
                </x-jds::carousel.item>
            @endforeach
        </x-jds::carousel.content>
        <x-jds::carousel.previous />
        <x-jds::carousel.next />
    </x-jds::carousel>
    <p id="gallery-position" lang="en" style="margin:0;text-align:center;color:var(--jds-muted);font-size:.875rem">Slide 1 of 5</p>
</div>

<script type="module">
    const carousel = document.getElementById('gallery-api');
    const position = document.getElementById('gallery-position');
    const showPosition = () => {
        const count = carousel.scrollSnapCount;
        if (count) position.textContent = `Slide ${carousel.selectedIndex + 1} of ${count}`;
    };

    carousel.addEventListener('change', showPosition);
    showPosition();
</script>
