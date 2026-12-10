@php($controlled_options = [
    ['starter', 'Starter', '개인과 소규모 프로젝트', 'US$5/월'],
    ['pro', 'Pro', '성장하는 팀과 비즈니스', 'US$15/월'],
    ['enterprise', 'Enterprise', '대규모 조직', 'US$45/월'],
])

<div style="display: flex; flex-direction: column; gap: 1rem; width: min(100%, 22.5rem);">
    <x-jds::radio-button-group name="radio-cards-controlled" default-value="pro" variant="secondary" id="radio-cards-controlled">
        <x-jds::label>서비스 플랜</x-jds::label>
        <x-jds::description>필요에 맞는 플랜을 선택하세요.</x-jds::description>
        @foreach($controlled_options as [$option, $title, $description, $price])
            <x-jds::radio-button-group.item :value="$option" aria-labelledby="radio-cards-controlled-{{ $option }}-title" aria-describedby="radio-cards-controlled-{{ $option }}-description radio-cards-controlled-{{ $option }}-price">
                <x-jds::radio-button-group.item-content>
                    <span id="radio-cards-controlled-{{ $option }}-title">{{ $title }}</span>
                    <span id="radio-cards-controlled-{{ $option }}-description" class="choice-demo-description" style="color: var(--jds-muted); font-size: .75rem; line-height: 1rem;">{{ $description }}</span>
                    <span id="radio-cards-controlled-{{ $option }}-price" style="margin-block-start: .5rem; font-size: .875rem; font-weight: 600; line-height: 1.25rem;">{{ $price }}</span>
                </x-jds::radio-button-group.item-content>
                <x-jds::radio-button-group.indicator />
            </x-jds::radio-button-group.item>
        @endforeach
    </x-jds::radio-button-group>
    <p style="margin: 0; color: var(--jds-muted); font-size: .875rem; line-height: 1.25rem;">선택한 값: <output id="radio-cards-controlled-result" aria-live="polite">pro</output></p>
</div>

<script>
    document.getElementById('radio-cards-controlled').addEventListener('change', ({currentTarget}) => {
        const value = currentTarget.querySelector('input:checked')?.value;
        document.getElementById('radio-cards-controlled-result').value = value ?? '없음';
    });
</script>
