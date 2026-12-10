@php($with_ripple_options = [
    ['us-east', '미국 동부', '미국 사용자에게 가장 낮은 지연 시간', 'us-east-1', '', ''],
    ['eu-west', '유럽 서부', '서유럽과 영국 지원', 'eu-west-1', '', ''],
    ['ap-south', '아시아 태평양', '아시아 태평양 트래픽에 최적화', 'ap-south-1', '', ''],
])

<style>
    .radio-cards-with-ripple {
        --jds-choice-button-group-feedback-color: color-mix(in oklab, var(--jds-muted) 50%, transparent);
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
    @media (max-width: 540px) { .radio-cards-with-ripple { grid-template-columns: 1fr; } }
</style>

<x-jds::radio-button-group name="radio-cards-with-ripple" default-value="us-east" layout="grid" class="radio-cards-with-ripple" variant="secondary" style="width: 100%; max-width: 672px;">
    <x-jds::label>서버 리전</x-jds::label>
    @foreach($with_ripple_options as [$option, $title, $description, $price, $icon, $badge])
        <x-jds::radio-button-group.item :value="$option" aria-labelledby="radio-cards-with-ripple-{{ $option }}-title" aria-describedby="radio-cards-with-ripple-{{ $option }}-description radio-cards-with-ripple-{{ $option }}-price" feedback="ripple">
            <x-jds::radio-button-group.item-content>
                <span id="radio-cards-with-ripple-{{ $option }}-title">{{ $title }}</span>
                <span id="radio-cards-with-ripple-{{ $option }}-description" class="choice-demo-description" style="color: var(--jds-muted); font-size: .75rem; line-height: 1rem;">{{ $description }}</span>
                <span id="radio-cards-with-ripple-{{ $option }}-price" style="margin-block-start: .5rem; color: var(--jds-muted); font-family: var(--jds-font-mono, monospace); font-size: .75rem; line-height: 1rem;">{{ $price }}</span>
            </x-jds::radio-button-group.item-content>
            <x-jds::radio-button-group.indicator />
        </x-jds::radio-button-group.item>
    @endforeach
</x-jds::radio-button-group>
