@props(['density' => 'comfortable', 'value' => null])

@php($density = $density === 'compact' ? 'compact' : 'comfortable')

<div {{ $attributes->class(['jds-chat-list-view', 'jds-chat-list-view--'.$density])->merge([
    'data-slot' => 'chat-list-view',
    'data-value' => $value,
    'role' => 'grid',
    'tabindex' => '0',
]) }}>{{ $slot }}</div>
