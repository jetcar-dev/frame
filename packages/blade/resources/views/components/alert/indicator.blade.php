@aware(['status' => 'default'])

<div {{ $attributes->class('jds-alert__indicator')->merge(['data-slot' => 'alert-indicator']) }}>
    @if ($slot->isEmpty())
        @include('jds::components.alert.status-icon', ['iconSlot' => 'alert-default-icon'])
    @else
        {{ $slot }}
    @endif
</div>
