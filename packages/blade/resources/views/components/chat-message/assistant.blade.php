@props(['variant' => 'default'])

@php
    $card = $variant === 'card';
    $message = $attributes->class(['jds-chat-message--assistant', 'jds-chat-message--card' => $card])->merge([
        'data-slot' => 'chat-message-assistant',
        'data-variant' => $card ? 'card' : 'default',
    ]);
@endphp

@if ($card)
    <x-jds::card :attributes="$message">{{ $slot }}</x-jds::card>
@else
    <div {{ $message }}>{{ $slot }}</div>
@endif
