@php($subscription_plans_options = [
    ['annual', '연간', '연 US$99.99 청구 (월 US$8.33)', '', '', ''],
    ['annual-toolkit', '연간 + 도구 모음', '연 US$149.99 청구 (월 US$12.50)', '', '', '최대 50% 절약'],
])

<style>
    .radio-cards-subscription-plans .jds-radio-button-group__item[data-selected="true"] {
        background: var(--jds-foreground);
        color: var(--jds-background);
        box-shadow: none;
    }
    .radio-cards-subscription-plans .jds-radio-button-group__item[data-selected="true"] :is(.jds-radio-button-group__indicator, .choice-demo-description) { color: inherit !important; }
</style>

<x-jds::radio-button-group name="radio-cards-subscription-plans" default-value="annual" class="radio-cards-subscription-plans" style="width: 100%; max-width: 400px;">
    <x-jds::label>연간 구독</x-jds::label>
    @foreach($subscription_plans_options as [$option, $title, $description, $price, $icon, $badge])
        <x-jds::radio-button-group.item :value="$option" aria-labelledby="radio-cards-subscription-plans-{{ $option }}-title" aria-describedby="radio-cards-subscription-plans-{{ $option }}-description">
            <x-jds::radio-button-group.item-content>
                <strong id="radio-cards-subscription-plans-{{ $option }}-title" style="font-weight: 600;">{{ $title }}</strong>
                @if ($badge !== '')
                    <span aria-hidden="true" style="font-size: .75rem;">{{ $badge }}</span>
                @endif
                <span id="radio-cards-subscription-plans-{{ $option }}-description" class="choice-demo-description" style="color: var(--jds-muted); font-size: .75rem;">{{ $description }}</span>
            </x-jds::radio-button-group.item-content>
            <x-jds::radio-button-group.indicator><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m4 12 5 5L20 6" /></svg></x-jds::radio-button-group.indicator>
        </x-jds::radio-button-group.item>
    @endforeach
</x-jds::radio-button-group>
