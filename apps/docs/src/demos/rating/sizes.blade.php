<div style="display:flex; flex-wrap:wrap; justify-content:center; align-items:center; gap:1rem 2rem">
    @foreach (['sm', 'md', 'lg'] as $size)
        <div style="display:grid; justify-items:center; gap:.5rem">
            <span style="font-size:.75rem; line-height:1rem; color:var(--jds-muted)">{{ $size }}</span>
            <x-jds::rating :aria-label="'평점 '.$size" :size="$size" :default-value="3">
                @for ($score = 1; $score <= 5; $score++)
                    <x-jds::rating.item :value="$score" />
                @endfor
            </x-jds::rating>
        </div>
    @endforeach
</div>
