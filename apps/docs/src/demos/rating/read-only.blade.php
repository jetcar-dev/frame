<div style="display:grid; gap:.75rem">
    @foreach ([1.5, 2.3, 3.7, 4.2, 4.8] as $average)
        <div style="display:flex; align-items:center; gap:.5rem">
            <x-jds::rating :value="$average" is-read-only>
                @for ($score = 1; $score <= 5; $score++)
                    <x-jds::rating.item :value="$score" />
                @endfor
            </x-jds::rating>
            <span aria-hidden="true" style="font-size:.875rem">{{ $average }}</span>
        </div>
    @endforeach
</div>
