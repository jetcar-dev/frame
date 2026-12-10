<div style="display:grid; gap:.75rem">
    <p style="font-size:.75rem; color:var(--jds-muted)">한 번 눌러 오버레이가 채워지는 방향을 비교합니다.</p>
    <div style="display:flex; flex-wrap:wrap; gap:.5rem; align-items:center">
        @foreach (['right' => '오른쪽', 'left' => '왼쪽', 'down' => '아래', 'up' => '위'] as $direction => $label)
            <x-jds::button variant="outline" style="position:relative; overflow:hidden">
                {{ $label }}
                <x-jds::pressable-feedback.progress-feedback :sweep="$direction" style="background:var(--jds-accent); color:var(--jds-accent-foreground)">{{ $label }}</x-jds::pressable-feedback.progress-feedback>
            </x-jds::button>
        @endforeach
    </div>
    <div style="display:flex; flex-wrap:wrap; gap:.5rem; align-items:center">
        @foreach (['up' => '↑', 'down' => '↓', 'left' => '←'] as $direction => $label)
            <x-jds::button variant="secondary" :aria-label="['up' => '위', 'down' => '아래', 'left' => '왼쪽'][$direction]" style="position:relative; overflow:hidden">
                {{ $label }}
                <x-jds::pressable-feedback.progress-feedback :sweep="$direction" style="background:var(--jds-accent); color:var(--jds-accent-foreground)">{{ $label }}</x-jds::pressable-feedback.progress-feedback>
            </x-jds::button>
        @endforeach
    </div>
</div>
