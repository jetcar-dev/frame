{{-- Marker SVGs: Gravity UI Icons 2.23.1 (MIT), see NOTICE. --}}
@php
    $markerPaths = [
        'M7.47 3.588a4.45 4.45 0 0 0-4.15-.224.55.55 0 0 0-.32.499v5.533a6.25 6.25 0 0 1 5.547.439l.344.207a4.02 4.02 0 0 0 3.865.148.44.44 0 0 0 .244-.395V4.182a6.26 6.26 0 0 1-5.386-.508zm5.957 7.944a5.52 5.52 0 0 1-5.307-.204l-.345-.207a4.75 4.75 0 0 0-4.314-.293L3 11.026v3.255a.75.75 0 0 1-1.5 0V3.863c0-.8.465-1.526 1.19-1.861a5.95 5.95 0 0 1 5.552.3l.144.086a4.76 4.76 0 0 0 4.447.24l.603-.278a.75.75 0 0 1 1.064.681v6.764c0 .735-.416 1.408-1.073 1.737',
        'm3.003 4.702 4.22-2.025a1.8 1.8 0 0 1 1.554 0l4.22 2.025a.89.89 0 0 1 .503.8V6a8.55 8.55 0 0 1-3.941 7.201l-.986.631a1.06 1.06 0 0 1-1.146 0l-.986-.63A8.55 8.55 0 0 1 2.5 6v-.498c0-.341.196-.652.503-.8m3.57-3.377L2.354 3.35A2.39 2.39 0 0 0 1 5.502V6a10.05 10.05 0 0 0 4.632 8.465l.986.63a2.56 2.56 0 0 0 2.764 0l.986-.63A10.05 10.05 0 0 0 15 6v-.498c0-.918-.526-1.755-1.354-2.152l-4.22-2.025a3.3 3.3 0 0 0-2.852 0M11.1 6.45a.75.75 0 1 0-1.2-.9L7.419 8.858 6.03 7.47a.75.75 0 0 0-1.06 1.06l2 2a.75.75 0 0 0 1.13-.08z',
        'M15.326 1.27a.75.75 0 0 1-.096 1.056l-3.674 3.062a2.75 2.75 0 0 1-2.55.522l-2.869-.86a1.25 1.25 0 0 0-1.214.285l-3.16 2.962A.75.75 0 1 1 .737 7.203l3.16-2.963a2.75 2.75 0 0 1 2.671-.628l2.868.86c.402.121.837.032 1.16-.236l3.674-3.062a.75.75 0 0 1 1.056.096m.113 6.185a.75.75 0 0 1-.393.984l-4.398 1.885a2.75 2.75 0 0 1-2.313-.068L6.186 9.182a1.25 1.25 0 0 0-1.238.068l-3.29 2.13a.75.75 0 0 1-.815-1.26l3.29-2.129a2.75 2.75 0 0 1 2.724-.15l2.149 1.073a1.25 1.25 0 0 0 1.051.031l4.398-1.884a.75.75 0 0 1 .984.394M1.25 12.5a.75.75 0 0 0 0 1.5h13.5a.75.75 0 0 0 0-1.5z',
        'M11.113 11.615c.374.814.713.885.887.885s.513-.071.887-.885c.377-.816.613-2.077.613-3.615s-.236-2.799-.613-3.615C12.513 3.57 12.175 3.5 12 3.5s-.513.071-.887.885C10.736 5.2 10.5 6.462 10.5 8s.236 2.799.613 3.615M9 8c0 1.469.197 2.815.59 3.858L2.902 9.31a1.402 1.402 0 0 1 0-2.62l6.686-2.548C9.196 5.185 9 6.532 9 8m3 6c2 0 3-2.686 3-6s-1-6-3-6c-.661 0-1.317.12-1.934.356L2.369 5.288a2.902 2.902 0 0 0 0 5.424l.827.315a2.5 2.5 0 1 0 4.67 1.78l2.2.837A5.4 5.4 0 0 0 12 14m-5.537-1.729L4.6 11.563a1 1 0 1 0 1.862.71',
        'M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14m3.1-8.55a.75.75 0 1 0-1.2-.9L7.419 8.858 6.03 7.47a.75.75 0 0 0-1.06 1.06l2 2a.75.75 0 0 0 1.13-.08z',
    ];
    $sessions = [
        ['09:15', 'Design', 'Nina Park', 'Checkout language approved', 'Reviewed billing text across invoices, seat changes and empty states.', 'Screens', '18', 'Open notes', '2', 'default'],
        ['10:40', 'Risk', 'Omar Lee', 'Upgrade holds confirmed', 'High-value upgrades now need manual review during rollout.', 'Threshold', '$750', 'Review SLA', '4 h', 'warning'],
        ['12:05', 'Data', 'Maya Hart', 'Metrics dashboard connected', 'Release dashboards now receive billing events by workspace and plan.', 'Events', '12', 'Lag', '42 s', 'default'],
        ['13:30', 'Ops', 'Priya Shah', 'Customer messaging staged', 'Support replies, routing and release updates are ready.', 'Macros', '6', 'Regions', '3', 'default'],
        ['15:00', 'Launch', 'Eli Wong', 'Release checklist signed', 'Final checks include dashboards and contact details for rollback.', 'Checks', '9/9', 'Window', '15 min', 'success'],
    ];
@endphp
<x-jds::timeline axis="center" size="sm" aria-label="Release preparations" style="width:min(100%,680px)">
    @foreach ($sessions as [$time, $team, $owner, $title, $description, $metric1, $value1, $metric2, $value2, $status])
        <x-jds::timeline.item :$status>
            <x-jds::timeline.content side="start" style="gap:.375rem;font-size:12px;line-height:20px">
                <div style="display:flex;justify-content:flex-end;align-items:center;gap:.5rem;flex-wrap:wrap">
                    <time datetime="{{ $time }}" style="font-weight:500">{{ $time }}</time>
                    <x-jds::chip size="sm" variant="soft">{{ $team }}</x-jds::chip>
                </div>
                <span style="color:var(--jds-muted)">{{ $owner }}</span>
            </x-jds::timeline.content>
            <x-jds::timeline.rail>
                <x-jds::timeline.marker><svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="{{ $markerPaths[$loop->index] }}"/></svg></x-jds::timeline.marker>
                <x-jds::timeline.connector />
            </x-jds::timeline.rail>
            <x-jds::timeline.content side="end" style="width:min(100%,320px);gap:.5rem;font-size:12px;line-height:20px">
                <h3 style="font:inherit;font-size:14px;font-weight:500;margin:0">{{ $title }}</h3>
                <x-jds::card variant="transparent" style="box-sizing:border-box;width:100%;border:1px solid var(--jds-border);border-radius:calc(var(--jds-radius) * 3);padding:12px;gap:12px">
                    <p style="margin:0;color:var(--jds-muted)">{{ $description }}</p>
                    <dl style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,7rem),1fr));gap:.5rem;margin:0">
                        <div><dt style="color:var(--jds-muted)">{{ $metric1 }}</dt><dd style="margin:0;font-weight:500">{{ $value1 }}</dd></div>
                        <div><dt style="color:var(--jds-muted)">{{ $metric2 }}</dt><dd style="margin:0;font-weight:500">{{ $value2 }}</dd></div>
                    </dl>
                </x-jds::card>
            </x-jds::timeline.content>
        </x-jds::timeline.item>
    @endforeach
</x-jds::timeline>
