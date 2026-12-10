@aware(['jdsChatSource' => null])
@props(['faviconUrl' => null])
@php
    $source = $jdsChatSource?->__invoke();
    $faviconUrl ??= $source?->faviconUrl;
    $initial = mb_strtoupper(mb_substr(trim($source?->label() ?? ''), 0, 1)) ?: '?';
    $iconAttributes = $attributes->class('jds-chat-source__icon')->merge(['data-slot' => 'chat-source-icon']);
    $fallbackAttributes = $attributes->class('jds-chat-source__icon-fallback')->merge([
        'data-slot' => 'chat-source-icon-fallback', 'aria-hidden' => 'true',
    ]);
@endphp
@if ($slot->hasActualContent())
    <span {{ $iconAttributes->merge(['aria-hidden' => 'true']) }}>{{ $slot }}</span>
@elseif (filled($faviconUrl))
    <img {{ $iconAttributes->merge(['alt' => '', 'src' => $faviconUrl, 'height' => '16', 'width' => '16', 'data-chat-source-favicon' => '']) }} />
    <span {{ $fallbackAttributes->except('id') }} hidden>{{ $initial }}</span>
@else
    <span {{ $fallbackAttributes }}>{{ $initial }}</span>
@endif
