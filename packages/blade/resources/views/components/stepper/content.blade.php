@aware(['jdsStepper' => null])
@php($root = $jdsStepper?->__invoke())
<span {{ $attributes->class(['jds-stepper__content', 'jds-stepper__content--'.$root->orientation])->merge(['data-slot' => 'stepper-content']) }}>{{ $slot }}</span>
