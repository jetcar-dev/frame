@php($custom_indicator_options = [
    ['product', '제품 업데이트', '매주 제품 업데이트와 팁', '구독자 4,200명', '', ''],
    ['security', '보안 알림', '보안과 유지보수 공지', '구독자 8,100명', '', ''],
    ['marketing', '마케팅', '프로모션과 특별 할인', '구독자 2,300명', '', ''],
])

<style>
    .checkbox-cards-custom-indicator { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    @media (max-width: 540px) { .checkbox-cards-custom-indicator { grid-template-columns: 1fr; } }
</style>

<x-jds::checkbox-button-group name="checkbox-cards-custom-indicator[]" :default-value="['product', 'security']" layout="grid" class="checkbox-cards-custom-indicator" variant="secondary" style="width: 100%; max-width: 768px;">
    <x-jds::label>받을 소식</x-jds::label>
    @foreach($custom_indicator_options as [$option, $title, $description, $price, $icon, $badge])
        <x-jds::checkbox-button-group.item :value="$option" aria-labelledby="checkbox-cards-custom-indicator-{{ $option }}-title" aria-describedby="checkbox-cards-custom-indicator-{{ $option }}-description checkbox-cards-custom-indicator-{{ $option }}-price">
            <x-jds::checkbox-button-group.item-content>
                <span id="checkbox-cards-custom-indicator-{{ $option }}-title">{{ $title }}</span>
                <span id="checkbox-cards-custom-indicator-{{ $option }}-description" class="choice-demo-description" style="color: var(--jds-muted); font-size: .75rem; line-height: 1rem;">{{ $description }}</span>
                <span id="checkbox-cards-custom-indicator-{{ $option }}-price" style="margin-block-start: .75rem; font-size: .875rem; font-weight: 600; line-height: 1.25rem;">{{ $price }}</span>
            </x-jds::checkbox-button-group.item-content>
            <x-jds::checkbox-button-group.indicator><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m4 12 5 5L20 6" /></svg></x-jds::checkbox-button-group.indicator>
        </x-jds::checkbox-button-group.item>
    @endforeach
</x-jds::checkbox-button-group>
