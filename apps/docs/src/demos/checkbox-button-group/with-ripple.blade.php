@php($with_ripple_options = [
    ['github', 'GitHub', 'GitHub 저장소를 연결합니다.', '', '', ''],
    ['slack', 'Slack', 'Slack 채널로 알림을 보냅니다.', '', '', ''],
    ['linear', 'Linear', 'Linear 프로젝트와 작업을 동기화합니다.', '', '', ''],
])

<style>
    .checkbox-cards-with-ripple { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    @media (max-width: 540px) { .checkbox-cards-with-ripple { grid-template-columns: 1fr; } }
</style>

<x-jds::checkbox-button-group name="checkbox-cards-with-ripple[]" :default-value="['github']" layout="grid" class="checkbox-cards-with-ripple" variant="secondary" style="width: 100%; max-width: 672px;">
    <x-jds::label>연동 서비스</x-jds::label>
    @foreach($with_ripple_options as [$option, $title, $description, $price, $icon, $badge])
        <x-jds::checkbox-button-group.item :value="$option" aria-labelledby="checkbox-cards-with-ripple-{{ $option }}-title" aria-describedby="checkbox-cards-with-ripple-{{ $option }}-description" feedback="ripple">
            <x-jds::checkbox-button-group.item-content>
                <span id="checkbox-cards-with-ripple-{{ $option }}-title">{{ $title }}</span>
                <span id="checkbox-cards-with-ripple-{{ $option }}-description" class="choice-demo-description" style="color: var(--jds-muted); font-size: .75rem; line-height: 1rem;">{{ $description }}</span>
            </x-jds::checkbox-button-group.item-content>
            <x-jds::checkbox-button-group.indicator />
        </x-jds::checkbox-button-group.item>
    @endforeach
</x-jds::checkbox-button-group>
