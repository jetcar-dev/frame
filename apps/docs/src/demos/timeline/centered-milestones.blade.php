{{-- Marker SVGs: Gravity UI Icons 2.23.1 (MIT), see NOTICE. --}}
@php
    $markerPaths = [
        'M5.5 6a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3m0 1.5a3 3 0 1 0 0-6 3 3 0 0 0 0 6m-3.029 2.886c-.777.54-.971 1.063-.971 1.306 0 .446.362.808.808.808h6.384a.81.81 0 0 0 .808-.808c0-.244-.194-.767-.971-1.306C7.792 9.875 6.719 9.5 5.5 9.5s-2.292.375-3.029.886M0 11.692C0 9.846 2.475 8 5.5 8c1.18 0 2.278.281 3.177.734A5.67 5.67 0 0 1 11.5 8c2.475 0 4.5 1.538 4.5 3.077A1.923 1.923 0 0 1 14.077 13h-3.483c-.416.604-1.113 1-1.902 1H2.308A2.31 2.31 0 0 1 0 11.692m10.991-.192h3.086c.234 0 .423-.19.423-.423 0-.103-.096-.472-.688-.89-.554-.393-1.375-.687-2.312-.687-.517 0-.999.09-1.42.236.526.534.854 1.146.911 1.764M12.5 5a1 1 0 1 1-2 0 1 1 0 0 1 2 0M14 5a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0',
        'M15.326 1.27a.75.75 0 0 1-.096 1.056l-3.674 3.062a2.75 2.75 0 0 1-2.55.522l-2.869-.86a1.25 1.25 0 0 0-1.214.285l-3.16 2.962A.75.75 0 1 1 .737 7.203l3.16-2.963a2.75 2.75 0 0 1 2.671-.628l2.868.86c.402.121.837.032 1.16-.236l3.674-3.062a.75.75 0 0 1 1.056.096m.113 6.185a.75.75 0 0 1-.393.984l-4.398 1.885a2.75 2.75 0 0 1-2.313-.068L6.186 9.182a1.25 1.25 0 0 0-1.238.068l-3.29 2.13a.75.75 0 0 1-.815-1.26l3.29-2.129a2.75 2.75 0 0 1 2.724-.15l2.149 1.073a1.25 1.25 0 0 0 1.051.031l4.398-1.884a.75.75 0 0 1 .984.394M1.25 12.5a.75.75 0 0 0 0 1.5h13.5a.75.75 0 0 0 0-1.5z',
        'M9.208 12.346c-.485 1-.953 1.154-1.208 1.154s-.723-.154-1.208-1.154c-.372-.768-.647-1.858-.749-3.187a21 21 0 0 0 3.914 0c-.102 1.329-.377 2.419-.75 3.187m.788-4.699C9.358 7.714 8.69 7.75 8 7.75s-1.358-.036-1.996-.103c.037-1.696.343-3.075.788-3.993C7.277 2.654 7.745 2.5 8 2.5s.723.154 1.208 1.154c.445.918.75 2.297.788 3.993m1.478 1.306c-.085 1.516-.375 2.848-.836 3.874a5.5 5.5 0 0 0 2.843-4.364c-.621.199-1.295.364-2.007.49m1.918-2.043c-.572.204-1.21.379-1.901.514-.056-1.671-.354-3.14-.853-4.251a5.5 5.5 0 0 1 2.754 3.737m-8.883.514c.056-1.671.354-3.14.853-4.251A5.5 5.5 0 0 0 2.608 6.91c.572.204 1.21.379 1.901.514M2.52 8.463a5.5 5.5 0 0 0 2.843 4.364c-.46-1.026-.75-2.358-.836-3.874a15.5 15.5 0 0 1-2.007-.49M15 8A7 7 0 1 0 1 8a7 7 0 0 0 14 0',
        'M7.47 3.588a4.45 4.45 0 0 0-4.15-.224.55.55 0 0 0-.32.499v5.533a6.25 6.25 0 0 1 5.547.439l.344.207a4.02 4.02 0 0 0 3.865.148.44.44 0 0 0 .244-.395V4.182a6.26 6.26 0 0 1-5.386-.508zm5.957 7.944a5.52 5.52 0 0 1-5.307-.204l-.345-.207a4.75 4.75 0 0 0-4.314-.293L3 11.026v3.255a.75.75 0 0 1-1.5 0V3.863c0-.8.465-1.526 1.19-1.861a5.95 5.95 0 0 1 5.552.3l.144.086a4.76 4.76 0 0 0 4.447.24l.603-.278a.75.75 0 0 1 1.064.681v6.764c0 .735-.416 1.408-1.073 1.737',
        'm3.003 4.702 4.22-2.025a1.8 1.8 0 0 1 1.554 0l4.22 2.025a.89.89 0 0 1 .503.8V6a8.55 8.55 0 0 1-3.941 7.201l-.986.631a1.06 1.06 0 0 1-1.146 0l-.986-.63A8.55 8.55 0 0 1 2.5 6v-.498c0-.341.196-.652.503-.8m3.57-3.377L2.354 3.35A2.39 2.39 0 0 0 1 5.502V6a10.05 10.05 0 0 0 4.632 8.465l.986.63a2.56 2.56 0 0 0 2.764 0l.986-.63A10.05 10.05 0 0 0 15 6v-.498c0-.918-.526-1.755-1.354-2.152l-4.22-2.025a3.3 3.3 0 0 0-2.852 0M11.1 6.45a.75.75 0 1 0-1.2-.9L7.419 8.858 6.03 7.47a.75.75 0 0 0-1.06 1.06l2 2a.75.75 0 0 0 1.13-.08z',
        'M11.113 11.615c.374.814.713.885.887.885s.513-.071.887-.885c.377-.816.613-2.077.613-3.615s-.236-2.799-.613-3.615C12.513 3.57 12.175 3.5 12 3.5s-.513.071-.887.885C10.736 5.2 10.5 6.462 10.5 8s.236 2.799.613 3.615M9 8c0 1.469.197 2.815.59 3.858L2.902 9.31a1.402 1.402 0 0 1 0-2.62l6.686-2.548C9.196 5.185 9 6.532 9 8m3 6c2 0 3-2.686 3-6s-1-6-3-6c-.661 0-1.317.12-1.934.356L2.369 5.288a2.902 2.902 0 0 0 0 5.424l.827.315a2.5 2.5 0 1 0 4.67 1.78l2.2.837A5.4 5.4 0 0 0 12 14m-5.537-1.729L4.6 11.563a1 1 0 1 0 1.862.71',
    ];
    $milestones = [
        ['2026-01', 'Jan 2026', 'Research', 'Private beta', 'Design partners trial billing and permissions.', '24 teams'],
        ['2026-03', 'Mar 2026', 'Billing', 'Usage-based pricing', 'Metered plans reach sandbox workspaces.', '3 plans'],
        ['2026-05', 'May 2026', 'Expansion', 'Regional launch', 'EU data residency and local support launch.', '2 regions'],
        ['2026-08', 'Aug 2026', 'Marketplace', 'Partner network', 'The first certified integrations ship.', '8 partners'],
        ['2026-10', 'Oct 2026', 'Governance', 'Enterprise controls', 'Admins gain SSO and audit exports.', '5 controls'],
        ['2026-12', 'Dec 2026', 'Adoption', 'Scale motion', 'Education and release updates share one calendar.', '12 touchpoints'],
    ];
@endphp
<style>
    .milestone-preview { container-type: inline-size; width: min(100%, 700px); }
    @container (max-width: 36rem) {
        .milestone-preview .jds-timeline--axis-center { --timeline-columns: var(--timeline-rail-width) minmax(0, 1fr); --timeline-rail-column: 1; --timeline-content-column: 2; --timeline-item-gap: .75rem; --timeline-start-content-column: 2; --timeline-start-content-justify: start; --timeline-start-content-align: start; }
    }
</style>
<div class="milestone-preview">
    <x-jds::timeline axis="center" placement="alternate" size="sm" item-align="center" aria-label="Launch milestones">
        @foreach ($milestones as [$date, $month, $phase, $title, $text, $count])
            <x-jds::timeline.item>
                <x-jds::timeline.rail>
                    <x-jds::timeline.marker><svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="{{ $markerPaths[$loop->index] }}"/></svg></x-jds::timeline.marker>
                    <x-jds::timeline.connector />
                </x-jds::timeline.rail>
                <x-jds::timeline.content style="width:min(100%,260px);gap:.375rem;font-size:12px;line-height:20px">
                    <div style="display:flex;align-items:center;gap:.375rem;flex-wrap:wrap">
                        <time datetime="{{ $date }}" style="font-size:12px;color:var(--jds-muted)">{{ $month }}</time>
                        <x-jds::chip size="sm" variant="soft">{{ $phase }}</x-jds::chip>
                    </div>
                    <h3 style="font:inherit;font-size:14px;font-weight:500;margin:0">{{ $title }}</h3>
                    <p style="color:var(--jds-muted);margin:0">{{ $text }}</p>
                    <span style="color:var(--jds-muted)">{{ $count }}</span>
                </x-jds::timeline.content>
            </x-jds::timeline.item>
        @endforeach
    </x-jds::timeline>
</div>
