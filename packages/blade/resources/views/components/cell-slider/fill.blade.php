@aware(['jdsCellSlider' => null])
@php($slider = $jdsCellSlider()->slider)
<div {{ $slider->part($attributes->class('jds-cell-slider__fill'), 'fill')->merge([
    'aria-hidden' => 'true',
    'style' => '--jds-slider-start: 0%; --jds-slider-length: '.$slider->percent($slider->end()).'%',
]) }}></div>
