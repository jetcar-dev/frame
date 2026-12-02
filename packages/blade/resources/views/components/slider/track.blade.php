@aware(['jdsSlider' => null])
@php($slider = $jdsSlider())
<div {{ $slider->part($attributes, 'track', [
    'data-orientation' => $slider->orientation,
    'data-fill-start' => $slider->start() === $slider->minValue && (count($slider->values) > 1 || $slider->end() > $slider->minValue) ? 'true' : null,
    'data-fill-end' => $slider->end() === $slider->maxValue && (count($slider->values) > 1 || $slider->end() > $slider->minValue) ? 'true' : null,
]) }}>{{ $slot }}</div>
