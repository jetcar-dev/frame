@php($render_prop_children_options = [
    ['backups', '백업', '매일 자동 백업', 'US$5/월', '', ''],
    ['monitoring', '모니터링', '24시간 모니터링과 알림', 'US$12/월', '', ''],
    ['support', '지원', '우선 이메일·채팅 지원', 'US$8/월', '', ''],
])

<style>
    .checkbox-cards-render-prop-children .jds-checkbox-button-group__item:has(> input:checked) .choice-demo-selected { display: inline; }
    .checkbox-cards-render-prop-children .choice-demo-selected { display: none; color: var(--jds-accent); }
</style>

<x-jds::checkbox-button-group name="checkbox-cards-render-prop-children[]" :default-value="[]" class="checkbox-cards-render-prop-children" variant="secondary" style="width: 100%; max-width: 360px;">
    <x-jds::label>선택 상태를 표시하는 추가 서비스</x-jds::label>
    @foreach($render_prop_children_options as [$option, $title, $description, $price, $icon, $badge])
        <x-jds::checkbox-button-group.item :value="$option" aria-labelledby="checkbox-cards-render-prop-children-{{ $option }}-title" aria-describedby="checkbox-cards-render-prop-children-{{ $option }}-description checkbox-cards-render-prop-children-{{ $option }}-price">
            <x-jds::checkbox-button-group.item-content>
                <strong id="checkbox-cards-render-prop-children-{{ $option }}-title" style="font-weight: 600;">{{ $title }}</strong>
                <span id="checkbox-cards-render-prop-children-{{ $option }}-description" class="choice-demo-description" style="color: var(--jds-muted); font-size: .75rem;">{{ $description }}</span>
                <span id="checkbox-cards-render-prop-children-{{ $option }}-price" style="font-size: .75rem; font-weight: 600;">{{ $price }}</span>
                <span class="choice-demo-selected" aria-hidden="true">선택됨</span>
            </x-jds::checkbox-button-group.item-content>
            <x-jds::checkbox-button-group.indicator />
        </x-jds::checkbox-button-group.item>
    @endforeach
</x-jds::checkbox-button-group>
