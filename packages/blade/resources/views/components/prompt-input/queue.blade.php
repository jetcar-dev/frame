@props(['actionsVisibility' => 'hover'])
<div {{ $attributes->class('jds-prompt-input__queue')->merge([
    'data-slot' => 'prompt-input-queue',
    'data-actions-visibility' => $actionsVisibility === 'always' ? 'always' : 'hover',
]) }}>{{ $slot }}</div>
