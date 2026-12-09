{{-- Marker SVGs: Gravity UI Icons 2.23.1 (MIT), see NOTICE. --}}
@php
    $markerPaths = [
        'M8 3.25h-.008a1.25 1.25 0 1 0 .016 0zm.75-2.5v1.104a2.751 2.751 0 0 1 0 5.292v1.708a2.751 2.751 0 0 1 0 5.293v1.103a.75.75 0 0 1-1.5 0v-1.104a2.751 2.751 0 0 1 0-5.292V7.147a2.751 2.751 0 0 1 0-5.293V.75a.75.75 0 0 1 1.5 0m-.745 12h-.01a1.25 1.25 0 1 1 .01 0',
        'M4.788 3.121a1.25 1.25 0 1 1-1.076 2.257 1.25 1.25 0 0 1 1.076-2.257M3.5 6.896l-.068-.02a2.751 2.751 0 1 1 3.415-3.533L8.219 1.97A.75.75 0 0 1 9.28 3.03l-.47.47h.69a3 3 0 0 1 1.139.224A3 3 0 0 1 12.5 6.5v2.604l.068.02a2.751 2.751 0 0 1-.818 5.376A2.75 2.75 0 0 1 11 9.104V6.5q0-.116-.017-.225A1.5 1.5 0 0 0 9.5 5h-.69l.47.47a.75.75 0 0 1-1.06 1.06L6.847 5.157a2.74 2.74 0 0 1-.88 1.242c-.282.225-.61.397-.967.497v2.208l.068.02a2.751 2.751 0 1 1-1.568-.02zm-.312 4.195a1.25 1.25 0 0 0-.182.787 1.25 1.25 0 1 0 .182-.787m7.5 0a1.25 1.25 0 0 0-.181.787 1.25 1.25 0 1 0 .18-.787',
        'M13.5 8a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0M15 8A7 7 0 1 1 1 8a7 7 0 0 1 14 0M8.75 5.5a.75.75 0 0 0-1.5 0v1.75H5.5a.75.75 0 1 0 0 1.5h1.75v1.75a.75.75 0 0 0 1.5 0V8.75h1.75a.75.75 0 0 0 0-1.5H8.75z',
        'M1.87 8.515 1.641 8l.229-.515a6.708 6.708 0 0 1 12.26 0l.228.515-.229.515a6.708 6.708 0 0 1-12.259 0M.5 6.876l-.26.585a1.33 1.33 0 0 0 0 1.079l.26.584a8.208 8.208 0 0 0 15 0l.26-.584a1.33 1.33 0 0 0 0-1.08l-.26-.584a8.208 8.208 0 0 0-15 0M9.5 8a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0M11 8a3 3 0 1 1-6 0 3 3 0 0 1 6 0',
    ];
    $activity = [
        ['success', 'Committed across 4 product workspaces', 'Rina Sol', [['lumenforge/interface', '126 commits'], ['mistral-bench/checkout', '32 commits'], ['pixelwell/cli', '18 commits'], ['signalnest/webhooks', '7 commits']]],
        ['current', 'Merged a pull request in lumenforge/interface', 'Theo Park', []],
        ['warning', 'Opened 31 issues across 3 workspaces', 'Iris Moon', [['lumenforge/interface', '16 triaged'], ['pixelwell/cli', '9 resolved'], ['signalnest/webhooks', '6 open']]],
        ['default', 'Reviewed 51 pull requests in 4 workspaces', 'Mara Voss', [['lumenforge/interface', '24 reviews'], ['mistral-bench/checkout', '13 reviews'], ['pixelwell/cli', '9 reviews'], ['signalnest/webhooks', '5 reviews']]],
    ];
@endphp
<div style="width:min(100%,620px)">
    <h3 style="margin:0 0 1rem">Repository activity</h3>
    <x-jds::timeline size="sm" aria-label="Repository events">
        @foreach ($activity as [$status, $title, $name, $details])
            <x-jds::timeline.item :$status>
                <x-jds::timeline.rail><x-jds::timeline.marker><svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="{{ $markerPaths[$loop->index] }}"/></svg></x-jds::timeline.marker><x-jds::timeline.connector /></x-jds::timeline.rail>
                <x-jds::timeline.content style="gap:10px;font-size:12px;line-height:20px">
                    <div style="display:flex;flex-direction:column"><h4 style="font:inherit;font-weight:500;margin:0">{{ $title }}</h4><span style="color:var(--jds-muted)">{{ $name }}</span></div>
                    @if ($status === 'current')
                        <x-jds::card variant="transparent" style="border:1px solid var(--jds-border);padding:12px;gap:.5rem">
                            <strong>Reporting grid improvements</strong>
                            <p style="margin:0;color:var(--jds-muted)">Updated keyboard focus, empty states and column resize controls in the audit table.</p>
                            <div style="display:flex;flex-wrap:wrap;gap:.5rem"><span style="color:var(--jds-success)">+18</span><span style="color:var(--jds-danger)">−4</span><span style="color:var(--jds-muted)">· 8 comments</span></div>
                        </x-jds::card>
                    @else
                        <ul style="display:grid;gap:4px;list-style:none;padding:0;margin:0;line-height:16px">
                            @foreach ($details as [$repository, $count])
                                <li style="display:grid;grid-template-columns:minmax(0,200px) auto;gap:.75rem"><span style="color:var(--jds-accent)">{{ $repository }}</span><span style="color:var(--jds-muted)">{{ $count }}</span></li>
                            @endforeach
                        </ul>
                    @endif
                </x-jds::timeline.content>
            </x-jds::timeline.item>
        @endforeach
    </x-jds::timeline>
</div>
