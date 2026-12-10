@php
    $loads = [['서버 부하', 38, 'success'], ['서버 부하', 98, 'danger'], ['평균 메모리 사용률', 64, 'warning']];
@endphp

<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, max(15.625rem, calc((100% - 12px) / 2))), 1fr)); gap: 12px; width: min(100%, 900px); padding: 24px;">
    @foreach ($loads as [$title, $value, $status])
        <x-jds::kpi>
            <x-jds::kpi.header>
                <x-jds::kpi.icon :status="$status"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 3h14a2 2 0 0 1 2 2v5H3V5a2 2 0 0 1 2-2Zm-2 7v9a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-9M7 7h.01M7 15h.01" /></svg></x-jds::kpi.icon>
                <x-jds::kpi.title>{{ $title }}</x-jds::kpi.title>
            </x-jds::kpi.header>
            <x-jds::kpi.content>
                <x-jds::kpi.value :value="$value / 100" format="percent" />
                <x-jds::kpi.progress :value="$value" :status="$status" :aria-label="$title" />
            </x-jds::kpi.content>
        </x-jds::kpi>
    @endforeach
</div>
