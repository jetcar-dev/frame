@props(['trend' => 'up', 'size' => 'sm', 'variant' => 'soft', 'radius' => null, 'tabularNums' => false])

<x-jds::trend-chip :trend="$trend" :size="$size" :variant="$variant" :radius="$radius" :tabular-nums="$tabularNums"
    :attributes="$attributes->class('jds-kpi__trend')->merge(['data-slot' => 'kpi-trend'])">
    @isset($indicator)
        @slot('indicator', null, $indicator->attributes->all())
            {{ $indicator }}
        @endslot
    @endisset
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
</x-jds::trend-chip>
