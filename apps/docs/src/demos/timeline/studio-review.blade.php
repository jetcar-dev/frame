@php
    $reviews = [
        ['current', 'MS', 'Mina Sol', '10:18', 'Product asset uploaded', 'The hero image and three alternate crops are ready for retouching.'],
        ['warning', 'OV', 'Orin Vale', '10:27', 'Lighting pass reviewed', 'Keep the shadow soft so the sole texture remains visible.'],
        ['default', 'PK', 'Paz Kim', '10:43', 'Copy note resolved', 'The launch tile and product badge now use the approved wording.'],
        ['success', 'MS', 'Mina Sol', '11:06', 'Review package ready', 'The final crops are in the QA folder.'],
    ];
@endphp
<style>
    .studio-timeline { container-type: inline-size; }
    .studio-timeline__asset { display:grid; grid-template-columns:140px minmax(0,1fr); }
    .studio-timeline__image { display:block; width:100%; height:100%; min-height:140px; object-fit:cover; }
    @container (max-width: 28rem) {
        .studio-timeline__asset { grid-template-columns:minmax(0,1fr); }
        .studio-timeline__image { height:auto; min-height:0; aspect-ratio:4 / 3; }
    }
</style>
<div class="studio-timeline" style="width:min(100%,620px)">
    <h3 style="margin:0 0 1rem">Studio review</h3>
    <x-jds::timeline size="sm" density="compact" item-align="center" aria-label="Studio activity">
        @foreach ($reviews as [$status, $initials, $name, $time, $title, $description])
            <x-jds::timeline.item :$status>
                <x-jds::timeline.rail>
                    <x-jds::timeline.marker style="inline-size:24px;block-size:24px;border:0;overflow:hidden">
                        <x-jds::avatar size="sm" style="--avatar-size:24px"><x-jds::avatar.fallback style="color:var(--jds-foreground)">{{ $initials }}</x-jds::avatar.fallback></x-jds::avatar>
                    </x-jds::timeline.marker>
                    <x-jds::timeline.connector />
                </x-jds::timeline.rail>
                <x-jds::timeline.content style="gap:8px;font-size:12px;line-height:20px">
                    <div style="display:flex;align-items:center;flex-wrap:wrap;gap:.375rem">
                        <h4 style="font:inherit;font-weight:500;margin:0">{{ $title }}</h4>
                        @if ($loop->first)<x-jds::chip size="sm" variant="soft">Review</x-jds::chip>@endif
                        <span style="display:flex;gap:.5rem;flex-wrap:wrap;margin-inline-start:auto;color:var(--jds-muted)">{{ $name }} <time datetime="{{ $time }}">{{ $time }} AM</time></span>
                    </div>
                    @if ($loop->first)
                        <x-jds::card variant="transparent" style="border:1px solid var(--jds-border);padding:0;overflow:hidden">
                            <div class="studio-timeline__asset">
                                <img class="studio-timeline__image" src="/images/demo/running-shoe.svg" alt="Side view of the running shoe" />
                                <div style="display:flex;flex-direction:column;justify-content:center;gap:12px;padding:12px;min-width:0">
                                    <p style="margin:0;color:var(--jds-muted)">{{ $description }}</p>
                                    <div style="display:flex;gap:.5rem;align-items:center;flex-wrap:wrap">
                                        <x-jds::chip size="sm" variant="soft">PDP hero</x-jds::chip><x-jds::chip size="sm" variant="soft">4 crops</x-jds::chip>
                                        <x-jds::link href="/images/demo/running-shoe.svg" target="_blank" rel="noopener" style="font-size:12px">Open asset</x-jds::link>
                                    </div>
                                </div>
                            </div>
                        </x-jds::card>
                    @else
                        <p style="margin:0;color:var(--jds-muted)">{{ $description }}</p>
                    @endif
                </x-jds::timeline.content>
            </x-jds::timeline.item>
        @endforeach
    </x-jds::timeline>
</div>
