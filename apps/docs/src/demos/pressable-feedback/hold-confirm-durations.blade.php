<div style="display:grid; gap:.75rem">
    <p style="font-size:.75rem; color:var(--jds-muted)">누르고 있는 시간이 얼마나 필요한지 비교합니다.</p>
    <div style="display:flex; flex-wrap:wrap; gap:.5rem; align-items:center">
        @foreach ([800 => '빠름 (0.8초)', 2000 => '기본 (2초)', 4000 => '느림 (4초)'] as $duration => $label)
            <x-jds::button variant="outline" style="position:relative; overflow:hidden">
                {{ $label }}
                <x-jds::pressable-feedback.hold-confirm :duration="$duration" style="background:var(--jds-danger); color:var(--jds-danger-foreground)">{{ $label }}</x-jds::pressable-feedback.hold-confirm>
            </x-jds::button>
        @endforeach
    </div>
</div>
