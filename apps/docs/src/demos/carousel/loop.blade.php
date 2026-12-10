<x-jds::carousel loop aria-label="반복 캐러셀" style="width:min(100%,20rem);--jds-carousel-viewport-radius:calc(var(--jds-radius)*2)">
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
