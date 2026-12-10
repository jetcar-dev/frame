<div {{ $attributes->class('jds-chat-loader__skeleton')->merge([
    'data-slot' => 'chat-loader-skeleton',
    'aria-busy' => 'true',
    'aria-label' => filled($label) ? $label : null,
    'role' => filled($label) || $attributes->has('aria-label') || $attributes->has('aria-labelledby') ? 'status' : null,
]) }}>
    @if ($slot->hasActualContent())
        {{ $slot }}
    @else
        <x-jds::chat-loader.skeleton-avatar />
        <x-jds::chat-loader.skeleton-block>
            <x-jds::chat-loader.skeleton-line />
            <x-jds::chat-loader.skeleton-line />
            <x-jds::chat-loader.skeleton-line />
        </x-jds::chat-loader.skeleton-block>
    @endif
</div>
