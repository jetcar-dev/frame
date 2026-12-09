@php($clickable = $interactive || $attributes->has('onchange') || $attributes->has('oninput'))
<ol {{ $attributes->class(['jds-stepper', 'jds-stepper--'.$orientation, 'jds-stepper--'.$size])->merge([
    'aria-label' => 'Progress', 'data-slot' => 'stepper',
    'data-current-step' => $currentStep ?? $defaultStep,
    'data-interactive' => $clickable ? 'true' : null,
]) }}>{{ $renderParts($slot, $clickable) }}</ol>
