{{-- Marker SVGs: Gravity UI Icons 2.23.1 (MIT), see NOTICE. --}}
@php
    $markerPaths = [
        'M9.453.489a.751.751 0 0 1 1.287.636l-.856 5.122 2.41.003c1.113 0 1.67 1.347.883 2.134L6.03 15.528a.75.75 0 0 1-1.258-.712l1.266-5.068-2.382.003c-1.095 0-1.662-1.307-.913-2.106z',
        'M8 8.5c3.85 0 7 2.5 7 4.5a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2c0-2 3.15-4.5 7-4.5M8 10c-1.61 0-3.064.526-4.092 1.234C2.798 12.001 2.5 12.733 2.5 13a.5.5 0 0 0 .5.5h10a.5.5 0 0 0 .5-.5c0-.267-.297-1-1.408-1.766C11.064 10.526 9.609 10 8 10m0-9a3.5 3.5 0 1 1 0 7 3.5 3.5 0 0 1 0-7m0 1.5a2 2 0 1 0 0 4 2 2 0 0 0 0-4',
        'M3.5 4h9c.25 0 .485.06.692.169L8.75 7.5a1.25 1.25 0 0 1-1.5 0L2.808 4.169C3.015 4.06 3.251 4 3.5 4M2.001 5.438 2 5.5v5A1.5 1.5 0 0 0 3.5 12h9a1.5 1.5 0 0 0 1.5-1.5v-5l-.001-.062L9.65 8.7a2.75 2.75 0 0 1-3.3 0zM.5 5.5a3 3 0 0 1 3-3h9a3 3 0 0 1 3 3v5a3 3 0 0 1-3 3h-9a3 3 0 0 1-3-3z',
        'M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14m3.1-8.55a.75.75 0 1 0-1.2-.9L7.419 8.858 6.03 7.47a.75.75 0 0 0-1.06 1.06l2 2a.75.75 0 0 0 1.13-.08z',
        'M13.5 8a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0M15 8A7 7 0 1 1 1 8a7 7 0 0 1 14 0M8.75 4.5a.75.75 0 0 0-1.5 0V8a.75.75 0 0 0 .3.6l2 1.5a.75.75 0 1 0 .9-1.2l-1.7-1.275z',
    ];
    $updates = [
        ['warning', 'Escalation acknowledged by', '02:24', 'Kaito Reed', 'KR'],
        ['default', 'Incident channel joined by', '02:23', 'Mira Stone', 'MS'],
        ['default', 'Sent an update to finance-ops', '02:21', null, null],
        ['success', 'Deployed a fix to export-worker-3', '02:18', null, null],
        ['muted', 'Scheduled the postmortem reminder', '02:14', null, null],
    ];
@endphp
<style>
    .incident-timeline__composer { display:flex; align-items:center; gap:8px; }
    @media (min-width:40rem) { .incident-timeline__composer { gap:12px; } }
</style>
<div style="width:min(100%,720px)">
    <h3 style="margin:0 0 1rem">Incident response</h3>
    <x-jds::timeline size="sm" density="compact" item-align="center" aria-label="Incident updates">
        <x-jds::timeline.item>
            <x-jds::timeline.rail>
                <x-jds::timeline.marker style="inline-size:28px;block-size:28px;border:0;overflow:hidden;align-self:center"><x-jds::avatar size="lg" style="--avatar-size:28px"><x-jds::avatar.fallback>NV</x-jds::avatar.fallback></x-jds::avatar></x-jds::timeline.marker>
                <x-jds::timeline.connector style="inset-block-start:calc(50% + 14px)" />
            </x-jds::timeline.rail>
            <x-jds::timeline.content>
                <div class="incident-timeline__composer">
                    <x-jds::input variant="secondary" aria-label="Incident update" style="min-width:0;flex:1" />
                    <x-jds::button size="sm" style="flex:none">Post</x-jds::button>
                </div>
            </x-jds::timeline.content>
        </x-jds::timeline.item>
        <x-jds::timeline.item status="current" align="start" id="incident-update">
            <x-jds::timeline.rail>
                <x-jds::timeline.marker><svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="m4.843 10.944-.194 2.335a.204.204 0 0 0 .339.17l2.21-1.964.589.013L8 11.5c1.695 0 3.087-.44 4.02-1.177.89-.702 1.48-1.76 1.48-3.323s-.59-2.62-1.48-3.323C11.087 2.94 9.695 2.5 8 2.5s-3.087.44-4.02 1.177C3.09 4.38 2.5 5.437 2.5 7c0 1.648.656 2.742 1.648 3.448zm1.141 3.625 1.77-1.572Q7.875 13 8 13c3.866 0 7-2 7-6s-3.134-6-7-6-7 2-7 6c0 2.117.878 3.674 2.277 4.67l-.123 1.484a1.704 1.704 0 0 0 2.83 1.415"/></svg></x-jds::timeline.marker>
                <x-jds::timeline.connector />
            </x-jds::timeline.rail>
            <x-jds::timeline.content style="gap:10px;font-size:14px;line-height:20px">
                <div style="display:flex;align-items:center;gap:.5rem;flex-wrap:wrap;font-size:12px;line-height:20px">
                    <span style="color:var(--jds-muted)">Update from</span>
                    <x-jds::avatar size="sm" style="--avatar-size:16px" aria-hidden="true"><x-jds::avatar.fallback>NV</x-jds::avatar.fallback></x-jds::avatar>
                    <h4 style="margin:0;font:inherit;font-weight:500">Nora Vazquez</h4>
                    <x-jds::chip size="sm" variant="soft">On-call</x-jds::chip>
                    <time datetime="02:28" style="margin-inline-start:auto;color:var(--jds-muted)">2:28 AM</time>
                </div>
                <x-jds::card variant="transparent" style="border:1px solid var(--jds-border);border-radius:calc(var(--jds-radius) * 3);padding:12px;gap:12px">
                    <p style="margin:0;line-height:1.625">Only scheduled exports are delayed. The team is monitoring the backlog; API and dashboard traffic are healthy.</p>
                    <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px">
                        <x-jds::chip size="sm" variant="secondary">worker-trace.har · 42 KB</x-jds::chip>
                        <x-jds::link href="#incident-update" style="font-size:12px">Open runbook</x-jds::link>
                    </div>
                </x-jds::card>
            </x-jds::timeline.content>
        </x-jds::timeline.item>
        @foreach ($updates as [$status, $text, $time, $person, $initials])
            <x-jds::timeline.item :$status>
                <x-jds::timeline.rail><x-jds::timeline.marker><svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="{{ $markerPaths[$loop->index] }}"/></svg></x-jds::timeline.marker><x-jds::timeline.connector /></x-jds::timeline.rail>
                <x-jds::timeline.content>
                    <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:0 .75rem;font-size:14px;line-height:20px">
                        <div style="display:flex;align-items:center;flex-wrap:wrap;gap:0 .5rem">
                            <span>{{ $text }}</span>
                            @if ($person)
                                <span style="display:inline-flex;align-items:center;gap:.5rem">
                                    <x-jds::avatar size="sm" style="--avatar-size:16px" aria-hidden="true"><x-jds::avatar.fallback>{{ $initials }}</x-jds::avatar.fallback></x-jds::avatar>
                                    <span>{{ $person }}</span>
                                </span>
                            @endif
                        </div>
                        <time datetime="{{ $time }}" style="color:var(--jds-muted)">{{ ltrim($time, '0') }} AM</time>
                    </div>
                </x-jds::timeline.content>
            </x-jds::timeline.item>
        @endforeach
    </x-jds::timeline>
</div>
