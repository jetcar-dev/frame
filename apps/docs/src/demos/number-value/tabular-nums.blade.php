<div style="display: grid; justify-content: start; gap: 4px; font-size: 1.5rem; font-weight: 600; line-height: 2rem;">
    @foreach ([228441, 71887, 156540, 1234, 98234] as $value)
        <x-jds::number-value :value="$value" format="currency" currency="USD" style="justify-self: end;" />
    @endforeach
</div>
