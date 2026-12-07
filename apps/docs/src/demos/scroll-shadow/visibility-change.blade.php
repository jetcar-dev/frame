@php
    $images = [
        ['robot1.jpeg', 'A robot'],
        ['avocado.jpeg', 'An avocado'],
        ['oranges.jpeg', 'Oranges'],
    ];
@endphp

<div style="display:grid;gap:2rem;width:100%;max-width:24rem;line-height:1.5">
    @foreach (['vertical' => 'Vertical', 'horizontal' => 'Horizontal'] as $orientation => $label)
        <div style="display:grid;gap:.5rem;min-width:0">
            <p style="margin:0;border-radius:.25rem;padding:1rem;background:var(--default);font-size:.875rem;font-weight:600">
                {{ $label }} Shadow State: <output id="{{ $orientation }}-shadow-state">none</output>
            </p>
            <x-jds::scroll-shadow id="{{ $orientation }}-shadow" :orientation="$orientation"
                style="max-height:240px;padding:1rem;box-sizing:border-box"
                tabindex="0" role="region" aria-label="{{ $label }} scroll">
                @if ($orientation === 'vertical')
                    <div style="display:grid;gap:1rem">
                        @for ($i = 0; $i < 10; $i++)
                            <p style="margin:0">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam pulvinar risus non
                                risus hendrerit venenatis. Pellentesque sit amet hendrerit risus, sed porttitor quam.
                                Morbi accumsan cursus enim, sed ultricies sapien.
                            </p>
                        @endfor
                    </div>
                @else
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
                @endif
            </x-jds::scroll-shadow>
        </div>
    @endforeach
</div>

<script>
    for (const direction of ['vertical', 'horizontal']) {
        const shadow = document.getElementById(`${direction}-shadow`);
        const state = document.getElementById(`${direction}-shadow-state`);

        shadow.addEventListener('jds:scroll-shadow-visibility-change', event => {
            state.value = event.detail.visibility;
        });
    }
</script>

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
