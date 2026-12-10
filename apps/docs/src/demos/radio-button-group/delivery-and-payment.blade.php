@php($delivery_and_payment_options = [
    ['standard', '일반', '영업일 기준 4~10일', 'US$5.00', '', ''],
    ['express', '빠른 배송', '영업일 기준 2~5일', 'US$16.00', '', ''],
    ['super-fast', '특급 배송', '영업일 기준 1일', 'US$25.00', '', ''],
])

<style>
    .radio-cards-delivery-and-payment { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    @media (max-width: 540px) { .radio-cards-delivery-and-payment { grid-template-columns: 1fr; } }
</style>

<x-jds::radio-button-group name="radio-cards-delivery-and-payment" default-value="express" layout="grid" class="radio-cards-delivery-and-payment" variant="secondary" style="width: 100%; max-width: 672px;">
    <x-jds::label>배송 방법</x-jds::label>
    @foreach($delivery_and_payment_options as [$option, $title, $description, $price, $icon, $badge])
        <x-jds::radio-button-group.item :value="$option" aria-labelledby="radio-cards-delivery-and-payment-{{ $option }}-title" aria-describedby="radio-cards-delivery-and-payment-{{ $option }}-description radio-cards-delivery-and-payment-{{ $option }}-price">
            <x-jds::radio-button-group.item-content>
                <strong id="radio-cards-delivery-and-payment-{{ $option }}-title" style="font-weight: 600;">{{ $title }}</strong>
                <span id="radio-cards-delivery-and-payment-{{ $option }}-description" class="choice-demo-description" style="color: var(--jds-muted); font-size: .75rem;">{{ $description }}</span>
                <span id="radio-cards-delivery-and-payment-{{ $option }}-price" style="font-size: .75rem; font-weight: 600;">{{ $price }}</span>
            </x-jds::radio-button-group.item-content>
            <x-jds::radio-button-group.indicator />
        </x-jds::radio-button-group.item>
    @endforeach
</x-jds::radio-button-group>

<div style="margin-block-start: 1.25rem;">
    @php($delivery_payment_method_options = [
        ['card-0123', '•••• 0123', '2026년 1월 만료', '', 'card', ''],
        ['card-8304', '•••• 8304', '2028년 6월 만료', '', 'card', ''],
        ['paypal', 'PayPal', 'PayPal로 결제', '', 'wallet', ''],
    ])
    @php($delivery_payment_method_icons = [
        'card' => 'M3 5h18v14H3zM3 10h18m-14 5h4',
        'wallet' => 'M3 6h16v13H3zM3 6l12-3 1 3m-3 5h8v5h-8z',
    ])
    
    <style>
        .radio-cards-delivery-payment-method { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        @media (max-width: 420px) { .radio-cards-delivery-payment-method { grid-template-columns: 1fr; } }
    </style>
    
    <x-jds::radio-button-group name="radio-cards-delivery-payment-method" default-value="card-0123" layout="grid" class="radio-cards-delivery-payment-method" variant="secondary" style="width: 100%; max-width: 672px;">
        <x-jds::label>결제 수단</x-jds::label>
        @foreach($delivery_payment_method_options as [$option, $title, $description, $price, $icon, $badge])
            <x-jds::radio-button-group.item :value="$option" aria-labelledby="radio-cards-delivery-payment-method-{{ $option }}-title" aria-describedby="radio-cards-delivery-payment-method-{{ $option }}-description">
                @if($icon !== '')
                    <x-jds::radio-button-group.item-icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $delivery_payment_method_icons[$icon] }}" /></svg></x-jds::radio-button-group.item-icon>
                @endif
                <x-jds::radio-button-group.item-content>
                    <strong id="radio-cards-delivery-payment-method-{{ $option }}-title" style="font-weight: 600;">{{ $title }}</strong>
                    <span id="radio-cards-delivery-payment-method-{{ $option }}-description" class="choice-demo-description" style="color: var(--jds-muted); font-size: .75rem;">{{ $description }}</span>
                </x-jds::radio-button-group.item-content>
            </x-jds::radio-button-group.item>
        @endforeach
    </x-jds::radio-button-group>
</div>
