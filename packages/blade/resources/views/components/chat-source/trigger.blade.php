@aware(['jdsChatSource' => null])
@props(['label' => null])
@php
    $source = $jdsChatSource?->__invoke();
    $href = $source?->sourceType === 'url'
        ? \Jetcar\Jds\Components\ChatSource\ChatSource::webHref($attributes->get('href', $source->href))
        : null;
    $tag = $href !== null ? 'a' : 'span';
@endphp
<{{ $tag }} {{ $attributes->except('href')->class(['jds-chat-source__trigger', 'jds-chat-source__trigger-link'])->merge([
    'data-slot' => 'chat-source-trigger',
    'href' => $href,
    'target' => $href !== null ? '_blank' : null,
    'rel' => $href !== null ? 'noopener noreferrer' : null,
]) }}>
    @if ($slot->hasActualContent())
        {{ $slot }}
    @elseif ($label !== null)
        {{ $label }}
    @else
        @if ($href !== null)
            <x-jds::chat-source.icon />
        @else
            <x-jds::chat-source.document-icon />
        @endif
        <x-jds::chat-source.title />
    @endif
</{{ $tag }}>
