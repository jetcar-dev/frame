@props(['isDisabled' => false])
<x-jds::close-button :is-disabled="$isDisabled" :attributes="$attributes->class('jds-sheet__close-trigger')->merge([
    'data-slot' => 'sheet-close-trigger', 'slot' => 'close', 'aria-label' => '닫기',
])">{{ $slot }}</x-jds::close-button>
