<span {{ $attributes->class('jds-chat-source')->merge([
    'data-slot' => 'chat-source',
    'data-source-type' => $sourceType,
]) }}>
    @if ($slot->hasActualContent())
        {{ $slot }}
    @else
        <x-jds::chat-source.trigger />
        <x-jds::chat-source.preview />
    @endif
</span>
