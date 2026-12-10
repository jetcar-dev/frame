@php($with_icons_options = [
    ['card-0123', '•••• 0123', '만료 01/2026', '', 'card', ''],
    ['card-8304', '•••• 8304', '만료 06/2028', '', 'card', ''],
    ['paypal', 'PayPal', 'PayPal로 결제', '', 'wallet', ''],
])
@php($with_icons_icons = [
    'card' => 'M3 5h18v14H3zM3 10h18m-14 5h4',
    'wallet' => 'M3 6h16v13H3zM3 6l12-3 1 3m-3 5h8v5h-8z',
])

<style>
    .radio-cards-with-icons { width: 100%; max-width: 22rem; grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .radio-cards-with-icons .radio-cards-with-icons-content { flex-direction: row; align-items: center; gap: 1rem; }
    .radio-cards-with-icons-content .jds-radio-button-group__item-icon { display: flex; }
    .radio-cards-with-icons-text { display: flex; flex-direction: column; gap: .125rem; min-width: 0; }
    @media (max-width: 420px) { .radio-cards-with-icons { max-width: 10.625rem; grid-template-columns: 1fr; } }
</style>

<x-jds::radio-button-group name="radio-cards-with-icons" default-value="card-0123" layout="grid" class="radio-cards-with-icons" variant="secondary">
    <x-jds::label>결제 수단</x-jds::label>
    @foreach($with_icons_options as [$option, $title, $description, $price, $icon, $badge])
        <x-jds::radio-button-group.item :value="$option" aria-labelledby="radio-cards-with-icons-{{ $option }}-title" aria-describedby="radio-cards-with-icons-{{ $option }}-description">
            <x-jds::radio-button-group.item-content class="radio-cards-with-icons-content">
                @if($icon !== '')
                    <x-jds::radio-button-group.item-icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $with_icons_icons[$icon] }}" /></svg></x-jds::radio-button-group.item-icon>
                @endif
                <span class="radio-cards-with-icons-text">
                    <span id="radio-cards-with-icons-{{ $option }}-title">{{ $title }}</span>
                    <span id="radio-cards-with-icons-{{ $option }}-description" class="choice-demo-description" style="color: var(--jds-muted); font-size: .75rem; line-height: 1rem;">{{ $description }}</span>
                </span>
            </x-jds::radio-button-group.item-content>
        </x-jds::radio-button-group.item>
    @endforeach
</x-jds::radio-button-group>
