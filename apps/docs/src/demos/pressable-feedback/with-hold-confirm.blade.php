@php
    $items = [
        ['Hold to Delete', 'Hold to Delete', 'danger-soft', 'danger', 'M2 4h12M6 4V2h4v2M4 4l1 10h6l1-10M7 7v4m2-4v4'],
        ['Hold to Apply', 'Hold to Apply', 'secondary', 'accent-soft', 'M3 8l3 3 7-7'],
        ['Hold to Add', 'Added!', 'tertiary', 'accent', 'M8 3v10M3 8h10'],
    ];
@endphp
<div style="display:grid; gap:1.5rem; max-inline-size:100%">
    <p style="margin:0; font-size:.75rem; line-height:1rem; color:var(--jds-muted)">버튼을 누른 채로 유지하면 오버레이가 펼쳐집니다.</p>
    <div style="display:flex; flex-wrap:wrap; gap:.75rem">
        @foreach ($items as [$label, $feedback, $variant, $token, $path])
            <x-jds::button :variant="$variant" class="jds-pressable-feedback">
                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $path }}" /></svg>
                {{ $label }}
                <x-jds::pressable-feedback.hold-confirm :style="'background:var(--jds-'.$token.'); color:var(--jds-'.$token.'-foreground)'">
                    <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $label === $feedback ? $path : 'M3 8l3 3 7-7' }}" /></svg>
                    {{ $feedback }}
                </x-jds::pressable-feedback.hold-confirm>
            </x-jds::button>
        @endforeach
    </div>
    <div style="display:flex; gap:.75rem">
        @foreach ([['제거 확인', 'danger-soft', 'danger', 'up', 'M3 8h10'], ['추가 확인', 'secondary', 'accent', 'right', 'M8 3v10M3 8h10']] as [$label, $variant, $token, $sweep, $path])
            <x-jds::button :variant="$variant" :aria-label="$label" class="jds-pressable-feedback" is-icon-only>
                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $path }}" /></svg>
                <x-jds::pressable-feedback.hold-confirm :sweep="$sweep" :style="'background:var(--jds-'.$token.'); color:var(--jds-'.$token.'-foreground)'">
                    <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 8l3 3 7-7" /></svg>
                </x-jds::pressable-feedback.hold-confirm>
            </x-jds::button>
        @endforeach
    </div>
</div>
