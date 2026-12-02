@aware(['jdsSlider' => null])
@php($slider = $jdsSlider())
@php($steps = $slider->steps())
@if ($steps !== [])
    <div {{ $slider->part($attributes, 'steps', ['data-orientation' => $slider->orientation, 'aria-hidden' => 'true']) }}>
        @foreach ($steps as $stepValue)
            <span class="jds-slider__step" data-slot="slider-step" data-value="{{ $stepValue }}"
                @if ($slider->isDisabled) data-disabled="true" @endif
                @if ($slider->isFilled($stepValue)) data-filled="true" @endif
                style="--jds-slider-position: {{ $slider->percent($stepValue) }}%"></span>
        @endforeach
    </div>
@endif
