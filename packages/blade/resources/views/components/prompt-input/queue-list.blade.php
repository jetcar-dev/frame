@props(['axis' => 'y', 'reorderable' => false])
<div {{ $attributes->class('jds-prompt-input__queue-list')->merge([
    'data-slot' => 'prompt-input-queue-list',
    'data-axis' => $axis === 'x' ? 'x' : 'y',
    'data-reorderable' => $reorderable ? 'true' : null,
]) }}>
    <ul class="jds-prompt-input__queue-list-items" aria-label="대기 중인 메시지">{{ $slot }}</ul>
    <span role="status" class="jds-prompt-input__queue-status"></span>
</div>
