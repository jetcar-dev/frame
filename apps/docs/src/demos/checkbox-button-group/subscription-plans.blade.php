@php($subscription_plans_options = [
    ['gold', 'Gold', '가족과 함께 쓰는 저축, 투자 및 학습 도구', 'US$0.40/일 (월 US$12 청구)', '', ''],
    ['silver', 'Silver', '저축과 투자에 필요한 추가 도구', 'US$0.20/일 (월 US$6 청구)', '', ''],
    ['bronze', 'Bronze', '금융 생활을 시작하는 데 필요한 투자 도구', 'US$0.10/일 (월 US$3 청구)', '', ''],
])

<style>
    .checkbox-cards-subscription-plans .jds-checkbox-button-group__item[data-selected="true"] {
        background: color-mix(in oklch, var(--jds-success) 10%, var(--jds-surface));
        box-shadow: inset 0 0 0 1px var(--jds-success);
    }
    .checkbox-cards-subscription-plans .jds-checkbox-button-group__indicator--custom { color: var(--jds-success); }
</style>

<x-jds::checkbox-button-group name="checkbox-cards-subscription-plans[]" :default-value="['silver']" class="checkbox-cards-subscription-plans">
    <x-jds::label>구독 플랜</x-jds::label>
    @foreach($subscription_plans_options as [$option, $title, $description, $price, $icon, $badge])
        <x-jds::checkbox-button-group.item :value="$option" aria-labelledby="checkbox-cards-subscription-plans-{{ $option }}-title" aria-describedby="checkbox-cards-subscription-plans-{{ $option }}-description checkbox-cards-subscription-plans-{{ $option }}-price">
            <x-jds::checkbox-button-group.item-content>
                <strong id="checkbox-cards-subscription-plans-{{ $option }}-title" style="font-weight: 600;">{{ $title }}</strong>
                <span id="checkbox-cards-subscription-plans-{{ $option }}-description" class="choice-demo-description" style="color: var(--jds-muted); font-size: .75rem;">{{ $description }}</span>
                <span id="checkbox-cards-subscription-plans-{{ $option }}-price" style="font-size: .75rem; font-weight: 600;">{{ $price }}</span>
            </x-jds::checkbox-button-group.item-content>
            <x-jds::checkbox-button-group.indicator><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m4 12 5 5L20 6" /></svg></x-jds::checkbox-button-group.indicator>
        </x-jds::checkbox-button-group.item>
    @endforeach
</x-jds::checkbox-button-group>
