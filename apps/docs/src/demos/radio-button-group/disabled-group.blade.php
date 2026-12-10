@php($disabled_group_options = [
    ['starter', 'Starter', '개인과 소규모 프로젝트', 'US$5/월', '', ''],
    ['pro', 'Pro', '성장하는 팀과 비즈니스', 'US$15/월', '', ''],
    ['enterprise', 'Enterprise', '대규모 조직', 'US$45/월', '', ''],
])

<x-jds::radio-button-group name="radio-cards-disabled-group" default-value="pro" variant="secondary" is-disabled style="width: 100%; max-width: 360px;">
    <x-jds::label>사용할 수 없는 플랜 카드</x-jds::label>
    @foreach($disabled_group_options as [$option, $title, $description, $price, $icon, $badge])
        <x-jds::radio-button-group.item :value="$option" aria-labelledby="radio-cards-disabled-group-{{ $option }}-title" aria-describedby="radio-cards-disabled-group-{{ $option }}-description radio-cards-disabled-group-{{ $option }}-price">
            <x-jds::radio-button-group.item-content>
                <span id="radio-cards-disabled-group-{{ $option }}-title">{{ $title }}</span>
                <span id="radio-cards-disabled-group-{{ $option }}-description" class="choice-demo-description" style="color: var(--jds-muted); font-size: .75rem; line-height: 1rem;">{{ $description }}</span>
                <span id="radio-cards-disabled-group-{{ $option }}-price" style="margin-block-start: .5rem; font-size: .875rem; font-weight: 600; line-height: 1.25rem;">{{ $price }}</span>
            </x-jds::radio-button-group.item-content>
            <x-jds::radio-button-group.indicator />
        </x-jds::radio-button-group.item>
    @endforeach
</x-jds::radio-button-group>
