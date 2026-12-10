@php
    $views = ['정면', '옆면', '뒤꿈치', '윗면', '디테일', '밑창'];
    $imageBase = 'https://nextuipro.nyc3.cdn.digitaloceanspaces.com/components-images/shoes/product-view';
@endphp

<x-jds::carousel type="modal" loop aria-label="크게 보기 갤러리"
    style="width:min(100%,28.25rem);grid-template-columns:minmax(2rem,1fr) min(16rem,calc(100% - 4rem - 2 * var(--jds-carousel-modal-gap))) minmax(2rem,1fr);--jds-carousel-viewport-radius:calc(var(--jds-radius)*3)">
    <x-jds::carousel.content>
        @foreach ($views as $index => $view)
            <x-jds::carousel.item :aria-label="$view">
                <img src="{{ $imageBase }}/{{ $index + 1 }}.jpeg" alt="운동화 {{ $view }}" draggable="false"
                    style="display:block;width:100%;aspect-ratio:4 / 3;object-fit:cover;background:var(--jds-surface-secondary)">
            </x-jds::carousel.item>
        @endforeach
    </x-jds::carousel.content>
    <x-jds::carousel.previous />
    <x-jds::carousel.next />
    <x-jds::carousel.thumbnails>
        @foreach ($views as $index => $view)
            <x-jds::carousel.thumbnail :index="$index" :src="$imageBase.'/'.($index + 1).'.jpeg'" :aria-label="$view" />
        @endforeach
    </x-jds::carousel.thumbnails>
</x-jds::carousel>
