<div style="display:grid; gap:1rem; inline-size:min(100%,18.75rem)">
    @foreach (['품질' => 4.5, '가격 대비 만족도' => 3.7, '디자인' => 5, '내구성' => 2.3] as $category => $average)
        <div style="display:flex; gap:.5rem; align-items:center; justify-content:space-between; font-size:.875rem; line-height:1.25rem">
            <span>{{ $category }}</span>
            <div style="display:flex; gap:.5rem; align-items:center">
                <x-jds::rating :aria-label="$category.' '.$average.'점'" size="sm" :value="$average" is-read-only>
                    @for ($score = 1; $score <= 5; $score++)
                        <x-jds::rating.item :value="$score" />
                    @endfor
                </x-jds::rating>
                <span aria-hidden="true" style="inline-size:1.75rem; text-align:end; font-size:.75rem; line-height:1rem; color:var(--jds-muted); font-variant-numeric:tabular-nums">{{ $average }}</span>
            </div>
        </div>
    @endforeach
</div>
