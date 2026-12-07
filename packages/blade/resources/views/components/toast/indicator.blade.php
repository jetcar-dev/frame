@aware(['variant' => 'default'])
<div {{ $attributes->class('jds-toast__indicator')->merge(['data-slot' => 'toast-indicator', 'aria-hidden' => 'true']) }}>
    @if ($slot->isEmpty())
        @include('jds::components.alert.status-icon', ['status' => $variant, 'iconSlot' => 'toast-default-icon'])
    @else
        {{ $slot }}
    @endif
</div>
