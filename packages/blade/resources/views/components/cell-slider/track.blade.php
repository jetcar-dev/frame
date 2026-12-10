@aware(['jdsCellSlider' => null])
@php($cell = $jdsCellSlider())
<div {{ $cell->slider->part($attributes->class(['jds-cell-slider__track', 'jds-cell-slider__track--'.$cell->variant]), 'track') }}>
    {{ $slot }}
</div>
