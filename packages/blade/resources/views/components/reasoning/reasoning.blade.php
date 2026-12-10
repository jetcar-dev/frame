<div {{ $attributes->class('jds-reasoning')->merge([
    'id' => $id, 'data-slot' => 'reasoning', 'data-status' => $status,
    'data-streaming' => $status === 'streaming' ? 'true' : null,
    'data-expanded' => $expanded() ? 'true' : null,
    'data-disabled' => $isDisabled ? 'true' : null,
    'data-auto-expand' => $autoExpand ? 'true' : 'false', 'data-collapse-delay' => $collapseDelay,
    'data-duration' => $duration,
]) }}>{{ $itemContent($slot) }}</div>
