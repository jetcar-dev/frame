<div style="display: grid; justify-content: start; gap: 12px; font-size: 1.5rem; font-weight: 600; line-height: 2rem;">
    @foreach ([1234, 46000, 1200000, 9900000000] as $value)
        <x-jds::number-value :value="$value" notation="compact" />
    @endforeach
</div>
