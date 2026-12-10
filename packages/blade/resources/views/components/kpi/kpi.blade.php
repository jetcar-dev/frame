@props(['variant' => 'default', 'elementType' => 'div', 'size' => 'md', 'radius' => null])

<x-jds::card :variant="$variant" :element-type="$elementType" :size="$size" :radius="$radius"
    :attributes="$attributes->class('jds-kpi')->merge(['data-slot' => 'kpi'])">
    {{ $slot }}
</x-jds::card>
