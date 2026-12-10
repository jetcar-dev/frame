@php($grid_layout_options = [
    ['backups', '백업', '매일 자동 백업', 'US$5.00/월', '', ''],
    ['monitoring', '모니터링', '24시간 모니터링과 알림', 'US$12.00/월', '', ''],
    ['support', '지원', '우선 이메일·채팅 지원', 'US$8.00/월', '', ''],
])

<style>
    .checkbox-cards-grid-layout { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    @media (max-width: 540px) { .checkbox-cards-grid-layout { grid-template-columns: 1fr; } }
</style>

<x-jds::checkbox-button-group name="checkbox-cards-grid-layout[]" :default-value="['backups', 'monitoring']" layout="grid" class="checkbox-cards-grid-layout" variant="secondary" style="width: 100%; max-width: 672px;">
    <x-jds::label>추가 서비스</x-jds::label>
    @foreach($grid_layout_options as [$option, $title, $description, $price, $icon, $badge])
        <x-jds::checkbox-button-group.item :value="$option" aria-labelledby="checkbox-cards-grid-layout-{{ $option }}-title" aria-describedby="checkbox-cards-grid-layout-{{ $option }}-description checkbox-cards-grid-layout-{{ $option }}-price">
            <x-jds::checkbox-button-group.item-content>
                <strong id="checkbox-cards-grid-layout-{{ $option }}-title" style="font-weight: 600;">{{ $title }}</strong>
                <span id="checkbox-cards-grid-layout-{{ $option }}-description" class="choice-demo-description" style="color: var(--jds-muted); font-size: .75rem;">{{ $description }}</span>
                <span id="checkbox-cards-grid-layout-{{ $option }}-price" style="font-size: .75rem; font-weight: 600;">{{ $price }}</span>
            </x-jds::checkbox-button-group.item-content>
            <x-jds::checkbox-button-group.indicator />
        </x-jds::checkbox-button-group.item>
    @endforeach
</x-jds::checkbox-button-group>
