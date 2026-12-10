<div style="display:grid; gap:.75rem">
    <p style="font-size:.75rem; color:var(--jds-muted)">한 번 눌러 진행에 걸리는 시간을 비교합니다.</p>
    <div style="display:flex; flex-wrap:wrap; gap:.5rem; align-items:center">
        @foreach ([800 => '빠름 (0.8초)', 2000 => '기본 (2초)', 4000 => '느림 (4초)'] as $duration => $label)
            <x-jds::button variant="secondary" style="position:relative; overflow:hidden">
                {{ $label }}
                <x-jds::pressable-feedback.progress-feedback :duration="$duration" style="background:var(--jds-accent); color:var(--jds-accent-foreground)">{{ $label }}</x-jds::pressable-feedback.progress-feedback>
            </x-jds::button>
        @endforeach
    </div>
</div>
