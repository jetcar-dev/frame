@props(['src' => null, 'alt' => '', 'fallback' => null, 'show' => true])

@php($show = $show === '' || filter_var($show, FILTER_VALIDATE_BOOLEAN))

@if ($show)
    <div {{ $attributes->class('jds-chat-message__avatar')->merge(['data-slot' => 'chat-message-avatar']) }}>
        <x-jds::avatar size="sm">
            @if (filled($fallback) || $slot->hasActualContent())
                <x-jds::avatar.fallback>{{ $slot->hasActualContent() ? $slot : $fallback }}</x-jds::avatar.fallback>
            @endif
            @if (filled($src))
                <x-jds::avatar.image :$src :$alt />
            @endif
        </x-jds::avatar>
    </div>
@else
    <div {{ $attributes->class('jds-chat-message__avatar-spacer')->merge([
        'data-slot' => 'chat-message-avatar-spacer', 'aria-hidden' => 'true',
    ]) }}></div>
@endif
