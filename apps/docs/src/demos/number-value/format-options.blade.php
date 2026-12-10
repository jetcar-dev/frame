<div style="display: grid; justify-content: start; gap: 12px; font-size: 1.5rem; font-weight: 600; line-height: 2rem;">
    <x-jds::number-value :value="1200000" format="currency" currency="USD"
        :format-options="['notation' => 'compact', 'maximumFractionDigits' => 1]" />
    <x-jds::number-value :value="-1234.56" format="currency" currency="USD"
        :format-options="['currencySign' => 'accounting']" />
</div>
