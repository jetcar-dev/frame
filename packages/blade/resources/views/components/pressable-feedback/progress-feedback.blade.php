@props(['duration' => null, 'releaseDuration' => null, 'sweep' => 'right', 'autoReset' => true, 'resetDelay' => 1500, 'isDisabled' => false])
@php
    if (! in_array($sweep, ['right', 'left', 'down', 'up'], true)) {
        throw new InvalidArgumentException('Invalid Frame Progress Feedback sweep.');
    }
@endphp
<span {{ $attributes->class('jds-pressable-feedback__progress-feedback')->style(array_filter([
    $duration === null ? null : '--jds-pressable-feedback-progress-feedback-duration: '.max(0, (float) $duration).'ms',
    $releaseDuration === null ? null : '--jds-pressable-feedback-progress-feedback-release-duration: '.max(0, (float) $releaseDuration).'ms',
]))->merge([
    'data-slot' => 'pressable-feedback-progress-feedback',
    'aria-hidden' => 'true',
    'data-sweep' => $sweep,
    'data-auto-reset' => $autoReset ? 'true' : 'false',
    'data-reset-delay' => max(0, (float) $resetDelay),
    'data-disabled' => $isDisabled ? 'true' : null,
]) }}>{{ $slot }}</span>
