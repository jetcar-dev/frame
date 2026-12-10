@php($grid_layout_options = [
    ['standard', '일반', '영업일 기준 4~10일', 'US$5.00', '', ''],
    ['express', '빠른 배송', '영업일 기준 2~5일', 'US$16.00', '', ''],
    ['super-fast', '특급 배송', '영업일 기준 1일', 'US$25.00', '', ''],
])

<style>
    .radio-cards-grid-layout { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    @media (max-width: 540px) { .radio-cards-grid-layout { grid-template-columns: 1fr; } }
</style>

<x-jds::radio-button-group name="radio-cards-grid-layout" default-value="express" layout="grid" class="radio-cards-grid-layout" variant="secondary" style="width: 100%; max-width: 672px;">
    <x-jds::label>배송 방법</x-jds::label>
    @foreach($grid_layout_options as [$option, $title, $description, $price, $icon, $badge])
        <x-jds::radio-button-group.item :value="$option" aria-labelledby="radio-cards-grid-layout-{{ $option }}-title" aria-describedby="radio-cards-grid-layout-{{ $option }}-description radio-cards-grid-layout-{{ $option }}-price">
            <x-jds::radio-button-group.item-content>
                <strong id="radio-cards-grid-layout-{{ $option }}-title" style="font-weight: 600;">{{ $title }}</strong>
                <span id="radio-cards-grid-layout-{{ $option }}-description" class="choice-demo-description" style="color: var(--jds-muted); font-size: .75rem;">{{ $description }}</span>
                <span id="radio-cards-grid-layout-{{ $option }}-price" style="font-size: .75rem; font-weight: 600;">{{ $price }}</span>
            </x-jds::radio-button-group.item-content>
            <x-jds::radio-button-group.indicator />
        </x-jds::radio-button-group.item>
    @endforeach
</x-jds::radio-button-group>
