@php
    $items = [
        ['Buy Now', 'Buying!', 'secondary', 'M1 2h2l1.5 7h7.5l2-5H4m1 8h1m5 0h1'],
        ['Apply Settings', 'Applied!', 'secondary', 'M2 4h12M2 8h12M2 12h12M6 2v4m4 0v4m-4 0v4'],
        ['Add Item', 'Added!', 'tertiary', 'M8 3v10M3 8h10'],
    ];
@endphp
<div style="display:grid; gap:1.5rem; max-inline-size:100%">
    <p style="margin:0; font-size:.75rem; line-height:1rem; color:var(--jds-muted)">한 번 클릭하면 오버레이가 자동으로 펼쳐집니다.</p>
    <div style="display:flex; flex-wrap:wrap; gap:.75rem">
        @foreach ($items as [$label, $feedback, $variant, $path])
            <x-jds::button :variant="$variant" class="jds-pressable-feedback">
                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $path }}" /></svg>
                {{ $label }}
                <x-jds::pressable-feedback.progress-feedback style="background:var(--jds-accent); color:var(--jds-accent-foreground)">
                    <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 8l3 3 7-7" /></svg>
                    {{ $feedback }}
                </x-jds::pressable-feedback.progress-feedback>
            </x-jds::button>
        @endforeach
    </div>
    <div style="display:flex; gap:.75rem">
        @foreach ([['제거', 'danger-soft', 'danger', 'up', 'M3 8h10'], ['추가', 'secondary', 'accent', 'right', 'M8 3v10M3 8h10']] as [$label, $variant, $token, $sweep, $path])
            <x-jds::button :variant="$variant" :aria-label="$label" class="jds-pressable-feedback" is-icon-only>
                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $path }}" /></svg>
                <x-jds::pressable-feedback.progress-feedback :sweep="$sweep" :style="'background:var(--jds-'.$token.'); color:var(--jds-'.$token.'-foreground)'">
                    <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 8l3 3 7-7" /></svg>
                </x-jds::pressable-feedback.progress-feedback>
            </x-jds::button>
        @endforeach
    </div>
</div>
