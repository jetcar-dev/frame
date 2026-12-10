<span {{ $attributes->class(['jds-number-value', 'jds-number-value--proportional' => ! $tabularNums])->merge([
    'data-slot' => 'number-value',
    'data-jds-number' => $rawValue(),
    'data-jds-number-locale' => $locale,
    'data-jds-number-options' => $encodedOptions(),
]) }}>
    @if (isset($prefix) && $prefix->hasActualContent())
        <x-jds::number-value.prefix :attributes="$prefix->attributes">{{ $prefix }}</x-jds::number-value.prefix>
    @endif
    <span class="jds-number-value__value" data-slot="number-value-value">{{ $formattedValue() }}</span>
    {{ $slot }}
    @if (isset($suffix) && $suffix->hasActualContent())
        <x-jds::number-value.suffix :attributes="$suffix->attributes">{{ $suffix }}</x-jds::number-value.suffix>
    @endif
</span>
