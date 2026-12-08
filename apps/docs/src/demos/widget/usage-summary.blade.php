@php
    $usage = [
        ['Total API Requests', '33.1K', 66, 'default'],
        ['Input Tokens', '98.2M', 74, 'accent'],
        ['Output Tokens', '59M', 45, 'accent'],
        ['Total Spend', '$149.61', 60, 'accent'],
    ];
@endphp
<x-jds::widget as="section" aria-label="Usage summary" style="width:min(100%,520px)">
    <x-jds::widget.header style="display:grid;grid-template-columns:minmax(0,5fr) minmax(0,2fr);gap:0;margin-top:0;padding-inline:20px" aria-hidden="true">
        <x-jds::widget.description>Usage Type</x-jds::widget.description>
        <x-jds::widget.description>Amount</x-jds::widget.description>
    </x-jds::widget.header>
    <x-jds::widget.content style="padding:0;overflow:hidden">
        <x-jds::table variant="secondary">
            <x-jds::table.scroll-container>
                <x-jds::table.content aria-label="Usage summary" style="table-layout:fixed">
                    <x-jds::table.header style="position:absolute;width:1px;height:1px;clip-path:inset(50%);overflow:hidden">
                        <x-jds::table.column is-row-header>Usage Type</x-jds::table.column>
                        <x-jds::table.column>Amount</x-jds::table.column>
                    </x-jds::table.header>
                    <x-jds::table.body>
                        @foreach ($usage as [$label, $amount, $progress, $color])
                            <x-jds::table.row>
                                <x-jds::table.cell is-row-header style="width:71.4%">
                                    <span style="display:flex;gap:.5rem;align-items:center">
                                        <x-jds::progress-circle size="sm" :value="$progress" :color="$color" :aria-label="$label.' quota'" style="flex:none">
                                            <x-jds::progress-circle.track><x-jds::progress-circle.track-circle /><x-jds::progress-circle.fill-circle /></x-jds::progress-circle.track>
                                        </x-jds::progress-circle>
                                        {{ $label }}
                                    </span>
                                </x-jds::table.cell>
                                <x-jds::table.cell style="font-variant-numeric:tabular-nums">{{ $amount }}</x-jds::table.cell>
                            </x-jds::table.row>
                        @endforeach
                    </x-jds::table.body>
                </x-jds::table.content>
            </x-jds::table.scroll-container>
        </x-jds::table>
    </x-jds::widget.content>
</x-jds::widget>
