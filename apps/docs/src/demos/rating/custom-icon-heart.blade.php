<x-jds::rating aria-label="선호도" :default-value="3">
    <x-slot:icon><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 21C8 18 2 13.5 2 8.5A5.5 5.5 0 0 1 12 5a5.5 5.5 0 0 1 10 3.5C22 13.5 16 18 12 21Z"/></svg></x-slot:icon>
    @for ($score = 1; $score <= 5; $score++)
        <x-jds::rating.item :value="$score" />
    @endfor
</x-jds::rating>
