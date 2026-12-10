@php
    $text = is_string($data) ? $data : json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    if (! is_string($data) && $text !== false) {
        $text = preg_replace_callback('/^ +/m', fn ($indent) => str_repeat(' ', intdiv(strlen($indent[0]), 2)), $text);
    }
@endphp

<div {{ $attributes->class('jds-chat-tool__'.$part)->merge(['data-slot' => 'chat-tool-'.$part]) }}>
    @if (filled($label))
        <div class="jds-chat-tool__{{ $part }}-label">{{ $label }}</div>
    @endif
    @if ($slot->hasActualContent())
        {{ $slot }}
    @elseif ($text !== false)
        <x-jds::code-block>
            <x-jds::code-block.code :code="$text" language="json" :aria-label="$label ?: ($part === 'args' ? '도구 입력' : '도구 결과')" />
        </x-jds::code-block>
    @endif
</div>
