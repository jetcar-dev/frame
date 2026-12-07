@php
    $images = [
        ['robot1.jpeg', 'A robot'],
        ['avocado.jpeg', 'An avocado'],
        ['oranges.jpeg', 'Oranges'],
    ];
@endphp

<div style="width:100%;max-width:24rem;line-height:1.5">
    <div style="margin-bottom:2rem">
        <h4 id="vertical-scroll-heading" style="margin:0 0 .5rem;font-size:.875rem;font-weight:600">Vertical</h4>
        <x-jds::card style="padding:0">
            <x-jds::scroll-shadow orientation="vertical" style="max-height:240px;padding:1rem"
                tabindex="0" role="region" aria-labelledby="vertical-scroll-heading">
                <div style="display:grid;gap:1rem">
                    @for ($i = 0; $i < 10; $i++)
                        <p>
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam pulvinar risus non
                            risus hendrerit venenatis. Pellentesque sit amet hendrerit risus, sed porttitor quam.
                            Morbi accumsan cursus enim, sed ultricies sapien.
                        </p>
                    @endfor
                </div>
            </x-jds::scroll-shadow>
        </x-jds::card>
    </div>

    <h4 id="horizontal-scroll-heading" style="margin:0 0 .5rem;font-size:.875rem;font-weight:600">Horizontal</h4>
    <x-jds::card style="padding:0">
        <x-jds::scroll-shadow orientation="horizontal" style="padding:1rem"
            tabindex="0" role="region" aria-labelledby="horizontal-scroll-heading">
            <div style="display:flex;gap:1rem">
                @for ($i = 0; $i < 10; $i++)
                    @php([$image, $alt] = $images[$i % count($images)])
                    <x-jds::card variant="transparent" style="min-width:200px;flex-direction:row;gap:.75rem;padding:.25rem">
                        <img class="scroll-shadow-demo-image" src="https://heroui-assets.nyc3.cdn.digitaloceanspaces.com/docs/{{ $image }}"
                            alt="{{ $alt }}" loading="lazy">
                        <div style="display:flex;flex:1;flex-direction:column;justify-content:center;gap:.25rem">
                            <x-jds::card.title style="font-size:.875rem;line-height:1.25rem">Bridging the Future</x-jds::card.title>
                            <x-jds::card.description style="font-size:.75rem;line-height:1rem">Today, 6:30 PM</x-jds::card.description>
                        </div>
                    </x-jds::card>
                @endfor
            </div>
        </x-jds::scroll-shadow>
    </x-jds::card>
</div>

<style>
    .scroll-shadow-demo-image {
        width: 4rem;
        aspect-ratio: 1;
        flex-shrink: 0;
        border-radius: .75rem;
        object-fit: cover;
        user-select: none;
    }

    @media (min-width: 40rem) {
        .scroll-shadow-demo-image { width: 5rem; }
    }
</style>
