@php
    $income = [];
    foreach ([11800, 12600, 12200, 14600, 14100, 16500, 17100, 16600, 18500, 19400, 18900, 21300] as $index => $value) {
        $income[] = ['label' => ($index + 1).'주 차', 'value' => $value];
    }
@endphp

<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, max(15.625rem, calc((100% - 12px) / 2))), 1fr)); gap: 12px; width: min(100%, 900px); padding: 24px;">
<x-jds::kpi>
    <x-jds::kpi.header>
        <x-jds::kpi.icon status="success">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9" /><path d="M12 6v12m3-9H11a1.5 1.5 0 0 0 0 3h2a1.5 1.5 0 0 1 0 3H9" /></svg>
        </x-jds::kpi.icon>
        <x-jds::kpi.title>월 매출</x-jds::kpi.title>
    </x-jds::kpi.header>
    <x-jds::kpi.content style="align-items: end; grid-template-columns: minmax(min(8rem, 58%), 1fr) minmax(0, 1fr);">
        <div style="display: grid; gap: 4px; justify-items: start;">
            <x-jds::kpi.value :value="21300" format="currency" currency="USD" :maximum-fraction-digits="0" style="font-size: 1.875rem; line-height: 2.25rem;" />
            <x-jds::kpi.trend variant="tertiary">11.5%<x-slot:suffix>최근 30일</x-slot:suffix></x-jds::kpi.trend>
        </div>
        <x-jds::kpi.chart :data="$income" placement="inline" :height="70" :domain="[0, 22000]" color="var(--jds-success)" label="주별 매출">
            <x-slot:tooltip>
                <x-jds::chart-tooltip>
                    <x-jds::chart-tooltip.header>—</x-jds::chart-tooltip.header>
                    <x-jds::chart-tooltip.item>
                        <x-jds::chart-tooltip.indicator color="var(--jds-kpi-line-color)" />
                        <x-jds::chart-tooltip.label>매출</x-jds::chart-tooltip.label>
                        <x-jds::chart-tooltip.value>
                            <x-jds::number-value :value="0" format="currency" currency="USD" :maximum-fraction-digits="0" />
                        </x-jds::chart-tooltip.value>
                    </x-jds::chart-tooltip.item>
                </x-jds::chart-tooltip>
            </x-slot:tooltip>
        </x-jds::kpi.chart>
    </x-jds::kpi.content>
</x-jds::kpi>
</div>
