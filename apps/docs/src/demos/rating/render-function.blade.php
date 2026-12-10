<x-jds::rating aria-label="평점">
    @for ($score = 1; $score <= 5; $score++)
        <x-jds::rating.item :value="$score">
            <span style="display:grid; place-items:center; height:100%; background:var(--jds-surface-tertiary); color:var(--jds-muted); border-radius:.25rem; font-size:.75rem">{{ $score }}</span>
            <x-slot:active-icon>
                <span style="display:grid; place-items:center; height:100%; background:var(--jds-warning); color:var(--jds-warning-foreground); border-radius:.25rem; font-size:.75rem">{{ $score }}</span>
            </x-slot:active-icon>
        </x-jds::rating.item>
    @endfor
</x-jds::rating>
