@aware(['jdsStepper' => null])
@php($root = $jdsStepper?->__invoke())
<span {{ $attributes->class(['jds-stepper__title', 'jds-stepper__title--'.$root->size])->merge(['data-slot' => 'stepper-title']) }}>{{ $slot }}</span>
