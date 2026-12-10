@php($usage_options = [
    ['security', '보안', '실시간 위협 감지 및 방지', '', '', ''],
    ['storage', '스토리지', '자동 백업을 지원하는 클라우드 저장소', '', '', ''],
    ['analytics', '분석', '사용량 보고서와 성능 대시보드', '', '', ''],
])

<x-jds::checkbox-button-group name="checkbox-cards-usage[]" :default-value="['security', 'storage']" variant="secondary" style="width: 100%; max-width: 360px;">
    <x-jds::label>사용할 기능</x-jds::label>
    <x-jds::description>프로젝트에 필요한 기능을 모두 선택하세요.</x-jds::description>
    @foreach($usage_options as [$option, $title, $description, $price, $icon, $badge])
        <x-jds::checkbox-button-group.item :value="$option" aria-labelledby="checkbox-cards-usage-{{ $option }}-title" aria-describedby="checkbox-cards-usage-{{ $option }}-description">
            <x-jds::checkbox-button-group.item-content>
                <span id="checkbox-cards-usage-{{ $option }}-title">{{ $title }}</span>
                <span id="checkbox-cards-usage-{{ $option }}-description" class="choice-demo-description" style="color: var(--jds-muted); font-size: .75rem; line-height: 1rem;">{{ $description }}</span>
            </x-jds::checkbox-button-group.item-content>
            <x-jds::checkbox-button-group.indicator />
        </x-jds::checkbox-button-group.item>
    @endforeach
</x-jds::checkbox-button-group>
