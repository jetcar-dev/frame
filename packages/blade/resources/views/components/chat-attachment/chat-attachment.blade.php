@props(['name' => '', 'size' => null, 'mimeType' => null, 'mediaType' => null, 'src' => null, 'removable' => false, 'removeLabel' => 'Remove attachment'])
@php
    $kind = \Jetcar\Jds\Components\ChatAttachment\FileKind::infer($name, $mimeType, $mediaType);
    $variant = $src && in_array($kind, ['image', 'video'], true) ? 'media' : 'file';
    $sizeText = \Jetcar\Jds\Components\ChatAttachment\FileKind::size($size);
@endphp
<div {{ $attributes->class('jds-chat-attachment')->merge(['data-slot' => 'chat-attachment', 'data-variant' => $variant]) }}>
    @if ($slot->isNotEmpty())
        {{ $slot }}
    @else
        <div class="jds-chat-attachment__preview" data-slot="chat-attachment-preview">
            @isset($preview)
                {{ $preview }}
            @elseif ($variant === 'media' && $kind === 'image')
                <img class="jds-chat-attachment__preview-image" data-slot="chat-attachment-preview-image" src="{{ $src }}" alt="" decoding="async">
            @elseif ($variant === 'media')
                <video class="jds-chat-attachment__preview-video" data-slot="chat-attachment-preview-video" src="{{ $src }}" muted playsinline preload="metadata" aria-hidden="true"></video>
            @else
                <x-jds::chat-attachment.icon :kind="$kind" />
            @endisset
        </div>
        @isset($info)
            {{ $info }}
        @else
            <div class="jds-chat-attachment__info" data-slot="chat-attachment-info">
                <span class="jds-chat-attachment__name" data-slot="chat-attachment-name" title="{{ $name }}">{{ $name }}</span>
                <span class="jds-chat-attachment__size" data-slot="chat-attachment-size" @if($sizeText === null) hidden @endif>{{ $sizeText }}</span>
            </div>
        @endisset
        @if ($removable)
            <x-jds::close-button class="jds-chat-attachment__remove" data-slot="chat-attachment-remove"
                :aria-label="$name !== '' ? $removeLabel.': '.$name : $removeLabel" data-remove-label="{{ $removeLabel }}" />
        @endif
    @endif
</div>
