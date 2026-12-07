<x-jds::close-button {{ $attributes->class('jds-toast__close-button')->merge(['data-slot' => 'toast-close', 'aria-label' => '알림 닫기']) }}>{{ $slot }}</x-jds::close-button>
