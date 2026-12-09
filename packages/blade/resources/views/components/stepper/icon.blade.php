@aware(['jdsStepper' => null])
@php($root = $jdsStepper?->__invoke())
<span {{ $attributes->class(['jds-stepper__icon'])->merge(['data-slot' => 'stepper-icon']) }}>{{ $slot }}</span>
