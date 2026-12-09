@aware(['jdsStepper' => null])
@php($root = $jdsStepper?->__invoke())
<span {{ $attributes->class(['jds-stepper__description', 'jds-stepper__description--'.$root->size])->merge(['data-slot' => 'stepper-description']) }}>{{ $slot }}</span>
