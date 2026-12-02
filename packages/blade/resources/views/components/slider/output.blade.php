@aware(['jdsSlider' => null])
@php($slider = $jdsSlider())
<output {{ $slider->part($attributes, 'output', [
    'aria-live' => 'off',
    'data-jds-slider-output' => $slot->isEmpty() ? 'true' : null,
]) }}>{{ $slot->isEmpty() ? implode(' – ', array_map($slider->format(...), $slider->values)) : $slot }}</output>
