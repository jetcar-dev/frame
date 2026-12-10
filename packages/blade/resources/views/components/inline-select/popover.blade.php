@props(['placement' => 'bottom end', 'offset' => 8])
<x-jds::select.popover :placement="$placement" :offset="$offset" :attributes="$attributes->class('jds-inline-select__popover')">{{ $slot }}</x-jds::select.popover>
