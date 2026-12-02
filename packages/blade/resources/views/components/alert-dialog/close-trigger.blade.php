<x-jds::close-button :attributes="$attributes->class('jds-alert-dialog__close-trigger')->merge([
    'data-slot' => 'alert-dialog-close-trigger', 'slot' => 'close', 'aria-label' => '닫기',
])">{{ $slot }}</x-jds::close-button>
