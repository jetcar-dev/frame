@props(['placeholder' => null])
<x-jds::select.value :placeholder="$placeholder" :attributes="$attributes->class('jds-inline-select__value')->merge(['data-jds-select-list-format' => 'true'])">{{ $slot }}</x-jds::select.value>
