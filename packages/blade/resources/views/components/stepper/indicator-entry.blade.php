@php
    $custom = ! $slot->isEmpty();
    $stateContent = ${$status} ?? ($custom ? $slot : null);
@endphp
<span {{ $attributes->class(['jds-stepper__indicator', 'jds-stepper__indicator--'.$size])->merge(['data-slot' => 'stepper-indicator', 'data-status' => $status, 'data-default-indicator' => $custom ? null : 'true']) }}>
    @foreach (['complete', 'active', 'inactive'] as $state)
        @if (${$state} !== null)<template data-stepper-template="{{ $state }}">{{ ${$state} }}</template>@endif
    @endforeach
    @if ($custom)<template data-stepper-template="default">{{ $slot }}</template>@endif
    @if ($stateContent !== null)
        {{ $stateContent }}
    @elseif ($status === 'complete')
        <span class="jds-stepper__icon" data-slot="stepper-icon"><svg aria-hidden="true" data-slot="stepper-default-checkmark" fill="none" role="presentation" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" viewBox="0 0 17 18"><polyline points="1 9 7 14 15 4" /></svg></span>
    @else
        <span>{{ $index + 1 }}</span>
    @endif
</span>
