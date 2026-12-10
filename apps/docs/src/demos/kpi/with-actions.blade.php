@php
    $metrics = [
        ['전환율', 0.038, 'percent', 'up', '+1.7%', 'success'],
        ['이탈률', 0.423, 'percent', 'down', '-5.9%', 'danger'],
        ['로드 시간', 856, 'decimal', null, null, 'warning'],
    ];
@endphp

<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, max(15.625rem, calc((100% - 12px) / 2))), 1fr)); gap: 12px; width: min(100%, 900px); padding: 24px;">
    @foreach ($metrics as [$title, $value, $format, $trend, $change, $status])
        <x-jds::kpi>
            <x-jds::kpi.header>
                <x-jds::kpi.icon :status="$status"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18M7 14l4-4 4 2 5-7" /></svg></x-jds::kpi.icon>
                <x-jds::kpi.title>{{ $title }}</x-jds::kpi.title>
            </x-jds::kpi.header>
            <x-jds::dropdown style="display: contents;">
                <x-jds::kpi.actions :aria-label="$title.' 추가 작업'" />
                <x-jds::dropdown.popover>
                    <x-jds::dropdown.menu>
                        <x-jds::dropdown.item id="detail-{{ $loop->index }}"><x-jds::label>상세 보기</x-jds::label></x-jds::dropdown.item>
                        <x-jds::dropdown.item id="share-{{ $loop->index }}"><x-jds::label>공유</x-jds::label></x-jds::dropdown.item>
                    </x-jds::dropdown.menu>
                </x-jds::dropdown.popover>
            </x-jds::dropdown>
            <x-jds::kpi.content>
                <x-jds::kpi.value :value="$value" :format="$format" :maximum-fraction-digits="1" />
                @if ($trend)
                    <x-jds::kpi.trend :trend="$trend">{{ $change }}</x-jds::kpi.trend>
                @else
                    <x-jds::kpi.progress :value="85.6" :status="$status" aria-label="로드 시간 한도 사용률" />
                @endif
            </x-jds::kpi.content>
        </x-jds::kpi>
    @endforeach
</div>
