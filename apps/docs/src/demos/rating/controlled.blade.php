<div style="display:grid; gap:.5rem">
    <x-jds::rating id="controlled-rating" aria-label="평점" :value="3">
        @for ($score = 1; $score <= 5; $score++)
            <x-jds::rating.item :value="$score" />
        @endfor
    </x-jds::rating>
    <output id="controlled-rating-value" aria-live="polite">선택: 3점</output>
</div>

<script>
    const rating = document.getElementById('controlled-rating');
    rating.addEventListener('ratingchange', event => {
        rating.value = event.detail.value;
        document.getElementById('controlled-rating-value').textContent = `선택: ${rating.value}점`;
    });
</script>
