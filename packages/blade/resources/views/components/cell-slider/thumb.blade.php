@aware(['jdsCellSlider' => null])
@php
    $cell = $jdsCellSlider();
    $input = $attributes->filter(fn ($value, $name) => str_starts_with($name, 'aria-'));
@endphp
<div {{ $cell->slider->part($attributes->except(array_keys($input->all()))->class('jds-cell-slider__thumb'), 'thumb', [
    'data-index' => 0,
    'style' => '--jds-slider-position: '.$cell->slider->percent($cell->slider->end()).'%',
]) }}>
    <input {{ $cell->inputAttributes($input) }}>
</div>
