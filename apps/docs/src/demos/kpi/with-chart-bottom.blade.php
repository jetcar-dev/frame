@php
    $metrics = [
        ['총매출', 228451, 'currency', 'standard', 'USD', 0, 'up', '+3.3%', 'var(--jds-success)', [24, 29, 23, 36, 32, 39, 44, 42, 48, 53, 51, 58]],
        ['Baer Limited (BAL)', 49.33, 'currency', 'standard', 'USD', 2, 'down', '-1.9%', 'var(--jds-danger)', [58, 53, 55, 48, 51, 45, 44, 42, 39, 36, 38, 34]],
        ['활성 사용자', 98000, 'decimal', 'compact', null, 0, 'up', '10.9%', 'var(--jds-accent)', [17, 21, 16, 25, 23, 28, 31, 30, 35, 38, 37, 42]],
    ];
@endphp

<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, max(15.625rem, calc((100% - 12px) / 2))), 1fr)); gap: 12px; width: min(100%, 900px); padding: 24px;">
    @foreach ($metrics as [$title, $value, $format, $notation, $currency, $digits, $trend, $change, $color, $data])
        <x-jds::kpi>
            <x-jds::kpi.header>
                @if ($loop->last)
                    <x-jds::kpi.icon status="success">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="7" r="3" /><path d="M3 20v-2a5 5 0 0 1 5-5h2a5 5 0 0 1 5 5v2M16 4a3 3 0 0 1 0 6m2 3a5 5 0 0 1 3 5v2" /></svg>
                    </x-jds::kpi.icon>
                @endif
                <x-jds::kpi.title>{{ $title }}</x-jds::kpi.title>
            </x-jds::kpi.header>
            @if ($loop->last)
                <x-jds::dropdown style="display: contents;">
                    <x-jds::kpi.actions aria-label="활성 사용자 추가 작업" />
                    <x-jds::dropdown.popover>
                        <x-jds::dropdown.menu>
                            <x-jds::dropdown.item id="active-user-report"><x-jds::label>보고서 보기</x-jds::label></x-jds::dropdown.item>
                        </x-jds::dropdown.menu>
                    </x-jds::dropdown.popover>
                </x-jds::dropdown>
            @endif
            <x-jds::kpi.content>
                <x-jds::kpi.value :value="$value" :format="$format" :notation="$notation" :currency="$currency" :maximum-fraction-digits="$digits" />
                <x-jds::kpi.trend :trend="$trend">{{ $change }}</x-jds::kpi.trend>
            </x-jds::kpi.content>
            <x-jds::kpi.chart :data="$data" :height="$loop->last ? 60 : 80" :domain="$loop->last ? [0, 52] : [0, 72]" :color="$color" :label="$title.' 추이'" />
        </x-jds::kpi>
    @endforeach
</div>
