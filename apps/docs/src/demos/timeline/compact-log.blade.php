{{-- Marker SVGs: Gravity UI Icons 2.23.1 (MIT), see NOTICE. --}}
@php
    $markerPaths = [
        'm3.003 4.702 4.22-2.025a1.8 1.8 0 0 1 1.554 0l4.22 2.025a.89.89 0 0 1 .503.8V6a8.55 8.55 0 0 1-3.941 7.201l-.986.631a1.06 1.06 0 0 1-1.146 0l-.986-.63A8.55 8.55 0 0 1 2.5 6v-.498c0-.341.196-.652.503-.8m3.57-3.377L2.354 3.35A2.39 2.39 0 0 0 1 5.502V6a10.05 10.05 0 0 0 4.632 8.465l.986.63a2.56 2.56 0 0 0 2.764 0l.986-.63A10.05 10.05 0 0 0 15 6v-.498c0-.918-.526-1.755-1.354-2.152l-4.22-2.025a3.3 3.3 0 0 0-2.852 0M8 4.75a.75.75 0 0 1 .75.75v2a.75.75 0 0 1-1.5 0v-2A.75.75 0 0 1 8 4.75m1 5.75a1 1 0 1 1-2 0 1 1 0 0 1 2 0',
        'M12.5 4h-9A1.5 1.5 0 0 0 2 5.5h12A1.5 1.5 0 0 0 12.5 4M2 10.5V7h12v3.5a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 2 10.5m1.5-8a3 3 0 0 0-3 3v5a3 3 0 0 0 3 3h9a3 3 0 0 0 3-3v-5a3 3 0 0 0-3-3zM4.25 9a.75.75 0 0 0 0 1.5h2.5a.75.75 0 0 0 0-1.5z',
        'M13.5 8a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0M15 8A7 7 0 1 1 1 8a7 7 0 0 1 14 0m-3.9-1.55a.75.75 0 1 0-1.2-.9L7.419 8.858 6.03 7.47a.75.75 0 0 0-1.06 1.06l2 2a.75.75 0 0 0 1.13-.08z',
        'M6.3 2 3.9.5 2 2v13.5l1.5-.776L4.9 14l2.4 1.5L9.7 14l2.4 1.5L14 14V.5l-1.5.776L11.1 2 8.7.5zm2.4.269L7.095 3.272l-.795.497-.795-.497-1.504-.94-.501.395v10.308l.71-.367.76-.393.725.453L7.3 13.731l1.605-1.003.795-.497.795.497 1.504.94.501-.395V2.965l-.71.367-.76.393-.725-.453zM5 6.5a.75.75 0 0 1 .75-.75h4.5a.75.75 0 0 1 0 1.5h-4.5A.75.75 0 0 1 5 6.5m.75 2.25a.75.75 0 0 0 0 1.5h2.5a.75.75 0 0 0 0-1.5z',
    ];
    $entries = [
        ['warning', 'Chargeback case opened', '10:34', 'Finance has seven days to respond to the disputed subscription charge.'],
        ['success', 'Payment captured', '10:21', null],
        ['default', 'Payment authorized', '10:21', null],
        ['muted', 'Invoice generated', '10:20', null],
    ];
@endphp
<x-jds::timeline size="sm" density="compact" item-align="center" aria-label="Payment log" style="width:min(100%,520px)">
    @foreach ($entries as [$status, $title, $time, $description])
        <x-jds::timeline.item :$status :align="$description ? 'start' : 'center'">
            <x-jds::timeline.rail>
                <x-jds::timeline.marker><svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="{{ $markerPaths[$loop->index] }}"/></svg></x-jds::timeline.marker>
                <x-jds::timeline.connector />
            </x-jds::timeline.rail>
            <x-jds::timeline.content style="gap:4px;font-size:12px;line-height:15px">
                <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:0 12px">
                    <h3 style="font:inherit;font-weight:500;margin:0">{{ $title }}</h3>
                    <time datetime="2026-03-06T{{ $time }}" style="color:var(--jds-muted);font-size:12px">Mar 6, {{ $time }} AM</time>
                </div>
                @if ($description)<p style="margin:0;color:var(--jds-muted);line-height:1.375">{{ $description }}</p>@endif
            </x-jds::timeline.content>
        </x-jds::timeline.item>
    @endforeach
</x-jds::timeline>
