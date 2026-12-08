@props(['placement' => 'bottom end', 'offset' => 4])
<x-jds::select.popover :placement="$placement" :offset="$offset" :attributes="$attributes->class('jds-cell-select__popover')">{{ $slot }}</x-jds::select.popover>
