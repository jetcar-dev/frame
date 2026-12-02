@aware(['jdsSlider' => null])
@props(['index' => 0, 'inputId' => null])
@php
    $slider = $jdsSlider();
    $current = $slider->values[$index] ?? null;
    $label = $attributes->only(['aria-label', 'aria-labelledby', 'aria-describedby', 'aria-details']);
@endphp
@if ($current !== null)
    <div {{ $slider->part($attributes->except(array_keys($label->all())), 'thumb', ['data-index' => $index])->merge([
        'style' => "--jds-slider-position: {$slider->percent($current)}%",
    ]) }}>
        <input {{ $label->merge([
            'id' => $inputId,
            'class' => 'jds-slider__input',
            'type' => 'range',
            'name' => $slider->name,
            'min' => $slider->values[$index - 1] ?? $slider->minValue,
            'max' => $slider->values[$index + 1] ?? $slider->maxValue,
            'step' => $slider->step,
            'value' => $current,
            'disabled' => $slider->isDisabled,
            'aria-orientation' => $slider->orientation,
            'aria-valuetext' => $slider->format($current),
            'aria-labelledby' => $label->has('aria-label') ? null : $slider->labelId(),
        ]) }}>
        {{ $slot }}
    </div>
@endif
