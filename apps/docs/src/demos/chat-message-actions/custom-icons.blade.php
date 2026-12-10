<x-jds::chat-message.assistant>
    <x-jds::chat-message.avatar alt="Assistant" fallback="AI" />
    <x-jds::chat-message.body>
        <x-jds::chat-message.content id="chat-actions-custom-message">Swap preset icons via the Icon subcomponents.</x-jds::chat-message.content>
        <x-jds::chat-message-actions>
            <x-jds::chat-message-actions.copy copy-target="chat-actions-custom-message" aria-label="Copy" tooltip="Copy">
                <x-jds::chat-message-actions.copy-icon style="color:var(--jds-accent)" />
            </x-jds::chat-message-actions.copy>
            <x-jds::chat-message-actions.thumbs-up aria-label="Good response" tooltip="Good response">
                <x-jds::chat-message-actions.thumbs-up-icon style="color:var(--jds-success)" />
            </x-jds::chat-message-actions.thumbs-up>
        </x-jds::chat-message-actions>
    </x-jds::chat-message.body>
</x-jds::chat-message.assistant>
