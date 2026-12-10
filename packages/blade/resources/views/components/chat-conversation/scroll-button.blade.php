@props(['tooltip' => null, 'disabled' => false])

@php($disabled = $disabled === '' || filter_var($disabled, FILTER_VALIDATE_BOOLEAN))

<div class="jds-chat-conversation__scroll-button-container" data-slot="chat-conversation-scroll-button-container" data-state="hidden" aria-hidden="true">
    @if (filled($tooltip))
        <x-jds::tooltip delay="0">
            @include('jds::components.chat-conversation.scroll-control')
            <x-jds::tooltip.content placement="top">{{ $tooltip }}</x-jds::tooltip.content>
        </x-jds::tooltip>
    @else
        @include('jds::components.chat-conversation.scroll-control')
    @endif
</div>
