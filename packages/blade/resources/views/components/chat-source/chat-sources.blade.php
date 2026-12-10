<div {{ $attributes->class(['jds-chat-sources', 'jds-disclosure'])->merge([
    'id' => $id ?? $key,
    'data-slot' => 'disclosure',
    'data-chat-sources' => '',
    'data-expanded' => $expanded() ? 'true' : null,
    'data-disabled' => $isDisabled ? 'true' : null,
    'data-controlled' => $isExpanded !== null ? 'true' : null,
]) }}>{{ $itemContent($slot) }}</div>
