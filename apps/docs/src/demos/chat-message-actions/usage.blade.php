<x-jds::chat-message.assistant>
    <x-jds::chat-message.avatar alt="Assistant" fallback="AI" />
    <x-jds::chat-message.body>
        <x-jds::chat-message.content id="chat-actions-usage-message">Assistant responses can expose quick actions beneath the message body.</x-jds::chat-message.content>
        <x-jds::chat-message-actions>
            <x-jds::chat-message-actions.copy copy-target="chat-actions-usage-message" aria-label="Copy" tooltip="Copy" />
            <x-jds::chat-message-actions.thumbs-up aria-label="Good response" tooltip="Good response" />
            <x-jds::chat-message-actions.thumbs-down aria-label="Bad response" tooltip="Bad response" />
            <x-jds::chat-message-actions.regenerate aria-label="Regenerate" tooltip="Regenerate" />
            <x-jds::chat-message-actions.menu aria-label="More actions" tooltip="More" />
        </x-jds::chat-message-actions>
    </x-jds::chat-message.body>
</x-jds::chat-message.assistant>
