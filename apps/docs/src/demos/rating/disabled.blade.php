<x-jds::rating aria-label="평점" :default-value="3" is-disabled>
    @for ($score = 1; $score <= 5; $score++)
        <x-jds::rating.item :value="$score" />
    @endfor
</x-jds::rating>
