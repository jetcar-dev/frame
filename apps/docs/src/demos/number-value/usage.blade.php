<div style="display: grid; grid-template-columns: auto auto; align-items: baseline; column-gap: 12px; row-gap: 12px;">
    @foreach (['USD', 'EUR', 'JPY', 'GBP'] as $currency)
        <span style="font-size: .875rem; color: var(--jds-muted);">{{ $currency }}</span>
        <x-jds::number-value :value="228441" format="currency" :currency="$currency" style="font-size: 1.5rem; font-weight: 600; line-height: 2rem;" />
    @endforeach
</div>
