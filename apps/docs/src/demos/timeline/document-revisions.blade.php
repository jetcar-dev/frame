@php
    $versions = [
        ['v8', 'current', 'Draft', 'Updated billing copy, tax previews and the approval checklist.', 'Maya Chen', 'Current'],
        ['v7', 'success', 'Live', 'Published the new pricing table.', 'Nora Vazquez', 'May 22, 2026'],
        ['v6', 'default', null, 'Restored the upgrade confirmation banner and added tax notes.', 'Eli Wong', 'May 21, 2026'],
        ['v5', 'muted', null, 'Revised mobile spacing for pricing cards and invoice rows.', 'Maya Chen', 'May 20, 2026'],
        ['v4', 'muted', null, 'Imported partner terms and archived outdated enterprise copy.', 'Nora Vazquez', 'May 18, 2026'],
        ['v3', 'muted', null, 'Saved the initial draft from release planning.', 'Eli Wong', 'May 16, 2026'],
    ];
@endphp
<x-jds::card style="width:min(100%,420px)">
    <x-jds::card.header><x-jds::card.title>Version history</x-jds::card.title><x-jds::card.description>Billing and pricing updates</x-jds::card.description></x-jds::card.header>
    <x-jds::card.content style="padding:16px 20px">
        <x-jds::timeline size="sm" density="compact" aria-label="Document versions">
            @foreach ($versions as [$version, $status, $badge, $summary, $name, $time])
                <x-jds::timeline.item :$status>
                    <x-jds::timeline.rail><x-jds::timeline.marker /><x-jds::timeline.connector /></x-jds::timeline.rail>
                    <x-jds::timeline.content style="gap:6px;min-height:92px;font-size:12px;line-height:20px">
                        <div style="display:flex;align-items:center;gap:.5rem;min-height:20px"><h4 style="margin:0;font:inherit;font-weight:500">{{ $version }}</h4>@if ($badge)<x-jds::chip size="sm" variant="soft" :color="$status === 'current' ? 'accent' : 'success'">{{ $badge }}</x-jds::chip>@endif</div>
                        <p style="margin:0;color:var(--jds-muted)">{{ $summary }}</p>
                        <div style="display:flex;align-items:center;gap:.375rem;flex-wrap:wrap;color:var(--jds-muted);font-size:12px">
                            <x-jds::avatar size="sm" style="--avatar-size:16px" aria-hidden="true"><x-jds::avatar.fallback>{{ $name[0] }}</x-jds::avatar.fallback></x-jds::avatar>
                            <span>{{ $name }} · {{ $time }}</span>
                        </div>
                    </x-jds::timeline.content>
                </x-jds::timeline.item>
            @endforeach
        </x-jds::timeline>
    </x-jds::card.content>
</x-jds::card>
