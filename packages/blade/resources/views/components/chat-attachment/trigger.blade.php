@props(['label' => 'Attach file', 'variant' => 'tertiary', 'disabled' => false])
<x-jds::button :variant="$variant" is-icon-only :is-disabled="$disabled" :attributes="$attributes->merge(['data-chat-attachment-trigger' => 'true', 'aria-label' => $label])">
    @if ($slot->isEmpty())
        <x-jds::chat-attachment.icon kind="paperclip" />
    @else
        {{ $slot }}
    @endif
</x-jds::button>
