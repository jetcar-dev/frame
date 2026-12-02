@aware(['jdsSlider' => null])
@php($slider = $jdsSlider())
<div {{ $slider->part($attributes, 'fill')->merge(['style' => "--jds-slider-start: {$slider->percent($slider->start())}%; --jds-slider-length: ".($slider->percent($slider->end()) - $slider->percent($slider->start())).'%']) }}></div>
