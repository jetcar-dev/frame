@aware(['jdsCellSlider' => null])
@php($slider = $jdsCellSlider()->slider)
<output {{ $slider->part($attributes->class('jds-cell-slider__output'), 'output', [
    'aria-live' => 'off',
    'data-jds-slider-output' => $slot->isEmpty() ? 'true' : null,
]) }}>{{ $slot->isEmpty() ? $slider->format($slider->end()) : $slot }}</output>
