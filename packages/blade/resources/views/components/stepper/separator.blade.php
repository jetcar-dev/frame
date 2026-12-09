@props(['progress' => null, 'force' => false])
@aware(['jdsStepper' => null])
@php
    if ($progress !== null && (! is_numeric($progress) || ! is_finite((float) $progress))) throw new InvalidArgumentException('Frame Stepper separator progress must be finite.');
@endphp
{{ $jdsStepper?->__invoke()->part('separator', ['attributes' => $attributes, 'progress' => $progress === null ? null : (float) $progress, 'force' => $force]) }}
