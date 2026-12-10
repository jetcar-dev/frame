@props([
    'value', 'format' => 'decimal', 'currency' => null, 'unit' => null, 'notation' => 'standard',
    'signDisplay' => 'auto', 'minimumFractionDigits' => null, 'maximumFractionDigits' => null,
    'locale' => null, 'formatOptions' => [], 'tabularNums' => true,
])

<div {{ $attributes->class('jds-kpi__value')->merge(['data-slot' => 'kpi-value', 'role' => 'definition']) }}>
    <x-jds::number-value :value="$value" :format="$format" :currency="$currency" :unit="$unit" :notation="$notation"
        :sign-display="$signDisplay" :minimum-fraction-digits="$minimumFractionDigits" :maximum-fraction-digits="$maximumFractionDigits"
        :locale="$locale" :format-options="$formatOptions" :tabular-nums="$tabularNums">
        @isset($prefix)
            @slot('prefix', null, $prefix->attributes->all())
                {{ $prefix }}
            @endslot
        @endisset
        @isset($suffix)
            @slot('suffix', null, $suffix->attributes->all())
                {{ $suffix }}
            @endslot
        @endisset
        {{ $slot }}
    </x-jds::number-value>
</div>
