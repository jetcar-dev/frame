@props(['duration' => null, 'hoverOpacity' => null, 'pressedOpacity' => null, 'minimumPressDuration' => null, 'isDisabled' => false])
<span {{ $attributes->class('jds-pressable-feedback__ripple')->style(array_filter([
    $duration === null ? null : '--jds-pressable-feedback-ripple-duration: '.max(0, (float) $duration).'ms',
    $hoverOpacity === null ? null : '--jds-pressable-feedback-ripple-hover-opacity: '.min(1, max(0, (float) $hoverOpacity)),
    $pressedOpacity === null ? null : '--jds-pressable-feedback-ripple-pressed-opacity: '.min(1, max(0, (float) $pressedOpacity)),
    $minimumPressDuration === null ? null : '--jds-pressable-feedback-ripple-minimum-press-duration: '.max(0, (float) $minimumPressDuration).'ms',
]))->merge([
    'data-slot' => 'pressable-feedback-ripple',
    'aria-hidden' => 'true',
    'data-disabled' => $isDisabled ? 'true' : null,
]) }}><span class="jds-pressable-feedback__ripple-surface" data-slot="pressable-feedback-ripple-surface"></span></span>
