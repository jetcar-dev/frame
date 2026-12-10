@php($source = $source($slot))
<div {{ $attributes->class(['jds-markdown', 'jds-markdown--stream' => $streamLayout])->merge([
    'id' => $reference, 'data-slot' => 'markdown', 'data-markdown-source' => $source,
    'data-streaming' => $isStreaming ? 'true' : null, 'data-animated' => $animated ? 'true' : null,
    'data-caret' => in_array($caret, ['none', 'block', 'bar'], true) ? $caret : 'none',
    'data-repair-incomplete' => $repairIncomplete ? 'true' : null,
]) }}>{{ $html($source) }}<template data-markdown-copy-button><x-jds::code-block.copy-button /></template></div>
