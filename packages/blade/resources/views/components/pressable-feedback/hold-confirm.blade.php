@props(['duration' => null, 'releaseDuration' => null, 'sweep' => 'right', 'resetOnComplete' => true, 'isDisabled' => false])
@php
    if (! in_array($sweep, ['right', 'left', 'down', 'up'], true)) {
        throw new InvalidArgumentException('Invalid Frame Hold Confirm sweep.');
    }
@endphp
<span {{ $attributes->class('jds-pressable-feedback__hold-confirm')->style(array_filter([
    $duration === null ? null : '--jds-pressable-feedback-hold-confirm-duration: '.max(0, (float) $duration).'ms',
    $releaseDuration === null ? null : '--jds-pressable-feedback-hold-confirm-release-duration: '.max(0, (float) $releaseDuration).'ms',
]))->merge([
    'data-slot' => 'pressable-feedback-hold-confirm',
    'aria-hidden' => 'true',
    'data-sweep' => $sweep,
    'data-reset-on-complete' => $resetOnComplete ? 'true' : 'false',
    'data-disabled' => $isDisabled ? 'true' : null,
]) }}>{{ $slot }}</span>
