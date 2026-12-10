@php($controlled_options = [
    ['backups', '백업', '매일 자동 백업', 'US$5.00/월'],
    ['monitoring', '모니터링', '24시간 모니터링과 알림', 'US$12.00/월'],
    ['support', '지원', '우선 이메일·채팅 지원', 'US$8.00/월'],
])

<div style="display: flex; flex-direction: column; gap: 1rem; width: min(100%, 22.5rem);">
    <x-jds::checkbox-button-group name="checkbox-cards-controlled[]" :default-value="['backups']" variant="secondary" id="checkbox-cards-controlled">
        <x-jds::label>관리할 서비스</x-jds::label>
        <x-jds::description>필요한 추가 서비스를 선택하세요.</x-jds::description>
        @foreach($controlled_options as [$option, $title, $description, $price])
            <x-jds::checkbox-button-group.item :value="$option" aria-labelledby="checkbox-cards-controlled-{{ $option }}-title" aria-describedby="checkbox-cards-controlled-{{ $option }}-description checkbox-cards-controlled-{{ $option }}-price">
                <x-jds::checkbox-button-group.item-content>
                    <span id="checkbox-cards-controlled-{{ $option }}-title">{{ $title }}</span>
                    <span id="checkbox-cards-controlled-{{ $option }}-description" class="choice-demo-description" style="color: var(--jds-muted); font-size: .75rem; line-height: 1rem;">{{ $description }}</span>
                    <span id="checkbox-cards-controlled-{{ $option }}-price" style="margin-block-start: .5rem; font-size: .875rem; font-weight: 600; line-height: 1.25rem;">{{ $price }}</span>
                </x-jds::checkbox-button-group.item-content>
                <x-jds::checkbox-button-group.indicator />
            </x-jds::checkbox-button-group.item>
        @endforeach
    </x-jds::checkbox-button-group>
    <p style="margin: 0; color: var(--jds-muted); font-size: .875rem; line-height: 1.25rem;">선택한 값: <output id="checkbox-cards-controlled-result" aria-live="polite">backups</output></p>
</div>

<script>
    document.getElementById('checkbox-cards-controlled').addEventListener('change', ({currentTarget}) => {
        const values = Array.from(currentTarget.querySelectorAll('input:checked'), input => input.value);
        document.getElementById('checkbox-cards-controlled-result').value = values.join(', ') || '없음';
    });
</script>
