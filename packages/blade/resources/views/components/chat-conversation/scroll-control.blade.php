<x-jds::button
    :attributes="$attributes->class('jds-chat-conversation__scroll-button')->merge([
        'data-slot' => 'chat-conversation-scroll-button',
        'aria-label' => $tooltip ?: '맨 아래로 이동',
        'data-conversation-disabled' => $disabled ? 'true' : null,
    ])"
    type="button"
    size="sm"
    variant="secondary"
    is-icon-only
    is-disabled
>
    @if ($slot->hasActualContent())
        {{ $slot }}
    @else
        <svg aria-hidden="true" viewBox="0 0 16 16" width="16" height="16" fill="currentColor">
            <path fill-rule="evenodd" d="M2.97 5.47a.75.75 0 0 1 1.06 0L8 9.44l3.97-3.97a.75.75 0 1 1 1.06 1.06l-4.5 4.5a.75.75 0 0 1-1.06 0l-4.5-4.5a.75.75 0 0 1 0-1.06" clip-rule="evenodd" />
        </svg>
    @endif
</x-jds::button>
