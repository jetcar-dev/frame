<div style="display:grid; gap:1rem">
    @foreach ([1.5, 2.3, 3.7, 4.2, 4.8] as $average)
        <div style="display:flex; align-items:center; gap:.75rem">
            <x-jds::rating :value="$average" is-read-only>
                @for ($score = 1; $score <= 5; $score++)
                    <x-jds::rating.item :value="$score" />
                @endfor
            </x-jds::rating>
            <span aria-hidden="true" style="min-inline-size:1.325rem; font-size:.875rem; line-height:1.25rem; color:var(--jds-muted); font-variant-numeric:tabular-nums">{{ $average }}</span>
        </div>
    @endforeach
</div>
