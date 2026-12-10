<div style="display:grid; gap:.5rem">
    <x-jds::label id="rating-product-label">제품 평점</x-jds::label>
    <x-jds::rating aria-labelledby="rating-product-label">
        @for ($score = 1; $score <= 5; $score++)
            <x-jds::rating.item :value="$score" />
        @endfor
    </x-jds::rating>
</div>
