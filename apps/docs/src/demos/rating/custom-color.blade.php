<div style="display:grid; gap:.75rem">
    @foreach (['accent', 'danger', 'success'] as $color)
        <x-jds::rating :aria-label="'평점 '.$color" :style="'--jds-rating-active-color:var(--jds-'.$color.')'" :default-value="4">
            @for ($score = 1; $score <= 5; $score++)
                <x-jds::rating.item :value="$score" />
            @endfor
        </x-jds::rating>
    @endforeach
</div>
