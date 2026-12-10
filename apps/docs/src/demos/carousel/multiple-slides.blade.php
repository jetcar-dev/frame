<x-jds::carousel aria-label="추천 항목" style="width:min(100%,24rem);--jds-carousel-item-basis:calc(100% / 3)">
    <x-jds::carousel.content>
        @foreach (range(1, 8) as $number)
            <x-jds::carousel.item>
                <div style="padding:.25rem">
                    <div style="display:grid;place-items:center;aspect-ratio:1;border-radius:calc(var(--jds-radius)*2);background:var(--jds-surface-secondary);font-size:2rem;font-weight:600">{{ $number }}</div>
                </div>
            </x-jds::carousel.item>
        @endforeach
    </x-jds::carousel.content>
    <x-jds::carousel.previous />
    <x-jds::carousel.next />
</x-jds::carousel>
