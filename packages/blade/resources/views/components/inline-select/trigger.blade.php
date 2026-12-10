@props(['fullWidth' => false])
<x-jds::select.trigger :full-width="$fullWidth" :attributes="$attributes->class('jds-inline-select__trigger')">{{ $slot }}</x-jds::select.trigger>
