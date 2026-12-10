<div {{ $attributes->class('jds-chat-attachment-group')->merge([
    'data-slot' => 'chat-attachment-group',
    'role' => $attributes->has('aria-label') || $attributes->has('aria-labelledby') ? 'group' : null,
]) }}>
    {{ $slot }}
</div>
