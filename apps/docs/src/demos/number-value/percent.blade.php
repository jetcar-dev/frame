<div style="display: grid; justify-content: start; gap: 12px; font-size: 1.5rem; font-weight: 600; line-height: 2rem;">
    @foreach ([0.033, 0.985, -0.02] as $value)
        <x-jds::number-value :value="$value" format="percent" :maximum-fraction-digits="1" />
    @endforeach
</div>
