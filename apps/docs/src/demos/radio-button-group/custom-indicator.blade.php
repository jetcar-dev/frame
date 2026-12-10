@php($custom_indicator_options = [
    ['newsletter', '뉴스레터', '최근 발송 1시간 전', '사용자 621명', '', ''],
    ['customers', '기존 고객', '최근 발송 2주 전', '사용자 1,200명', '', ''],
    ['trial', '체험 사용자', '최근 발송 4일 전', '사용자 2,740명', '', ''],
])

<style>
    .radio-cards-custom-indicator { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    @media (max-width: 540px) { .radio-cards-custom-indicator { grid-template-columns: 1fr; } }
</style>

<x-jds::radio-button-group name="radio-cards-custom-indicator" default-value="newsletter" layout="grid" class="radio-cards-custom-indicator" variant="secondary" style="width: 100%; max-width: 672px;">
    <x-jds::label>대상 그룹</x-jds::label>
    @foreach($custom_indicator_options as [$option, $title, $description, $price, $icon, $badge])
        <x-jds::radio-button-group.item :value="$option" aria-labelledby="radio-cards-custom-indicator-{{ $option }}-title" aria-describedby="radio-cards-custom-indicator-{{ $option }}-description radio-cards-custom-indicator-{{ $option }}-price">
            <x-jds::radio-button-group.item-content>
                <span id="radio-cards-custom-indicator-{{ $option }}-title">{{ $title }}</span>
                <span id="radio-cards-custom-indicator-{{ $option }}-description" class="choice-demo-description" style="color: var(--jds-muted); font-size: .75rem; line-height: 1rem;">{{ $description }}</span>
                <span id="radio-cards-custom-indicator-{{ $option }}-price" style="margin-block-start: .75rem; font-size: .875rem; font-weight: 600; line-height: 1.25rem;">{{ $price }}</span>
            </x-jds::radio-button-group.item-content>
            <x-jds::radio-button-group.indicator><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m4 12 5 5L20 6" /></svg></x-jds::radio-button-group.indicator>
        </x-jds::radio-button-group.item>
    @endforeach
</x-jds::radio-button-group>
