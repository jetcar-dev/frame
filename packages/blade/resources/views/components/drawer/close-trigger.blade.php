<x-jds::close-button :attributes="$attributes->class('jds-drawer__close-trigger')->merge([
    'data-slot' => 'drawer-close-trigger', 'slot' => 'close', 'aria-label' => '닫기',
])">{{ $slot }}</x-jds::close-button>
