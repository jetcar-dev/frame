@aware(['jdsSlider' => null])
@props(['value'])
@php($slider = $jdsSlider())
@if (is_numeric($value) && is_finite((float) $value) && $value >= $slider->minValue && $value <= $slider->maxValue)
    <div {{ $slider->part($attributes, 'mark', [
        'data-value' => $value,
        'data-filled' => $slider->isFilled((float) $value) ? 'true' : null,
        'data-jds-slider-format' => $slot->isEmpty() ? 'true' : null,
    ])->merge(['style' => "--jds-slider-position: {$slider->percent((float) $value)}%"]) }}>{{ $slot->isEmpty() ? $slider->format((float) $value) : $slot }}</div>
@endif
