<x-jds::chat-message.assistant>
    <x-jds::chat-message.avatar alt="Assistant" fallback="AI" />
    <x-jds::chat-message.body>
        <x-jds::chat-message.content id="chat-actions-minimal-message">Minimal action set for compact layouts.</x-jds::chat-message.content>
        <x-jds::chat-message-actions>
            <x-jds::chat-message-actions.copy copy-target="chat-actions-minimal-message" aria-label="Copy" tooltip="Copy" />
            <x-jds::chat-message-actions.menu aria-label="More actions" tooltip="More" />
        </x-jds::chat-message-actions>
    </x-jds::chat-message.body>
</x-jds::chat-message.assistant>
