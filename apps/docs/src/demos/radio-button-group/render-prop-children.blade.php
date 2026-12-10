@php($render_prop_children_options = [
    ['starter', 'Starter', '개인과 소규모 프로젝트', 'US$5/월', '', ''],
    ['pro', 'Pro', '성장하는 팀과 비즈니스', 'US$15/월', '', ''],
    ['enterprise', 'Enterprise', '대규모 조직', 'US$45/월', '', ''],
])

<style>
    .radio-cards-render-prop-children .jds-radio-button-group__item:has(> input:checked) .choice-demo-selected { display: inline; }
    .radio-cards-render-prop-children .choice-demo-selected { display: none; color: var(--jds-accent); }
</style>

<x-jds::radio-button-group name="radio-cards-render-prop-children" default-value="pro" class="radio-cards-render-prop-children" variant="secondary" style="width: 100%; max-width: 360px;">
    <x-jds::label>선택 상태를 표시하는 서비스 플랜</x-jds::label>
    @foreach($render_prop_children_options as [$option, $title, $description, $price, $icon, $badge])
        <x-jds::radio-button-group.item :value="$option" aria-labelledby="radio-cards-render-prop-children-{{ $option }}-title" aria-describedby="radio-cards-render-prop-children-{{ $option }}-description radio-cards-render-prop-children-{{ $option }}-price">
            <x-jds::radio-button-group.item-content>
                <strong id="radio-cards-render-prop-children-{{ $option }}-title" style="font-weight: 600;">{{ $title }}</strong>
                <span id="radio-cards-render-prop-children-{{ $option }}-description" class="choice-demo-description" style="color: var(--jds-muted); font-size: .75rem;">{{ $description }}</span>
                <span id="radio-cards-render-prop-children-{{ $option }}-price" style="font-size: .75rem; font-weight: 600;">{{ $price }}</span>
                <span class="choice-demo-selected" aria-hidden="true">선택됨</span>
            </x-jds::radio-button-group.item-content>
            <x-jds::radio-button-group.indicator />
        </x-jds::radio-button-group.item>
    @endforeach
</x-jds::radio-button-group>
