@props(['status' => 'danger'])
@php
    if (! in_array($status, ['default', 'accent', 'success', 'warning', 'danger'], true)) {
        throw new \InvalidArgumentException('Invalid Frame alert dialog icon status.');
    }
@endphp
<div {{ $attributes->class(['jds-alert-dialog__icon', "jds-alert-dialog__icon--{$status}"])->merge([
    'aria-hidden' => 'true', 'data-slot' => 'alert-dialog-icon', 'data-status' => $status,
]) }}>
    @if ($slot->isEmpty())
        @include('jds::components.alert.status-icon', ['iconSlot' => 'alert-dialog-default-icon'])
    @else
        {{ $slot }}
    @endif
</div>
