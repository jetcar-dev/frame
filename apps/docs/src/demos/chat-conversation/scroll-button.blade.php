@php
    $messages = [
        ['user', 'How does auto-scroll work in chat UIs?'],
        ['assistant', "Stick-to-bottom keeps the view on the latest message while a reply streams in.\n\nOnce you scroll up, new content arrives without pulling the view away from what you are reading."],
        ['user', 'What brings me back to the latest message?'],
        ['assistant', 'Scroll back to the bottom and the view follows new content again. A jump button can do the same in one press.'],
        ['user', 'Does it work with markdown replies?'],
        ['assistant', "Yes. Any content can grow inside the conversation:\n\n- Markdown and code blocks\n- Reasoning traces and tool calls\n- Images and attachments"],
    ];
@endphp

<x-jds::chat-conversation id="conversation" aria-label="Conversation" initial-offset="160" style="height: 520px">
    <x-jds::chat-conversation.content style="max-width: 714px; gap: 2rem; padding: 2rem 1rem">
        @foreach ($messages as [$role, $text])
            @if ($role === 'user')
                <x-jds::chat-message.user>
                    <x-jds::chat-message.bubble>
                        <x-jds::chat-message.content>{{ $text }}</x-jds::chat-message.content>
                    </x-jds::chat-message.bubble>
                </x-jds::chat-message.user>
            @else
                <x-jds::chat-message.assistant>
                    <x-jds::chat-message.avatar alt="Assistant" fallback="AI" />
                    <x-jds::chat-message.body>
                        <x-jds::chat-message.content>
                            <x-jds::markdown :content="$text" />
                        </x-jds::chat-message.content>
                    </x-jds::chat-message.body>
                </x-jds::chat-message.assistant>
            @endif
        @endforeach
    </x-jds::chat-conversation.content>
    <x-jds::chat-conversation.scroll-button tooltip="Scroll to bottom" />
</x-jds::chat-conversation>
