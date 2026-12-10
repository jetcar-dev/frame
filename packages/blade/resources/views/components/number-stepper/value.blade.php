@aware(['jdsNumberStepper' => null])
@props(['prefix' => null, 'suffix' => null])
@php($stepper = $jdsNumberStepper())
<output {{ $stepper->part($attributes, 'value')->merge(['for' => $stepper->inputId()]) }}>
    @if ($slot->isEmpty())
        {{ $prefix }}<span data-jds-number-stepper-value>{{ $stepper->format() }}</span>{{ $suffix }}
    @else
        {{ $slot }}
    @endif
</output>
