<x-jds::close-button :attributes="$attributes->class('jds-modal__close-trigger')->merge([
    'data-slot' => 'modal-close-trigger', 'slot' => 'close', 'aria-label' => '닫기',
])">{{ $slot }}</x-jds::close-button>
