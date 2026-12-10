<div style="display: flex; width: 100%; max-width: 714px; margin-inline: auto; flex-direction: column; gap: 2rem">
    <x-jds::chat-message.user>
        <x-jds::chat-message.bubble>
            <x-jds::chat-message.content>Can you explain how compound components help AI chat UIs stay SDK-agnostic?</x-jds::chat-message.content>
        </x-jds::chat-message.bubble>
    </x-jds::chat-message.user>

    <x-jds::chat-message.assistant>
        <x-jds::chat-message.avatar alt="Assistant" fallback="AI" />
        <x-jds::chat-message.body>
            <x-jds::chat-message.content id="chat-message-demo-answer">
                Compound components let you compose message layout explicitly while keeping state in your app layer.
            </x-jds::chat-message.content>
            <x-jds::chat-message-actions>
                <x-jds::chat-message-actions.copy copy-target="chat-message-demo-answer" aria-label="Copy" tooltip="Copy" />
                <x-jds::chat-message-actions.thumbs-up aria-label="Good response" tooltip="Good response" />
                <x-jds::chat-message-actions.thumbs-down aria-label="Bad response" tooltip="Bad response" />
                <x-jds::chat-message-actions.regenerate aria-label="Regenerate" tooltip="Regenerate" />
            </x-jds::chat-message-actions>
        </x-jds::chat-message.body>
    </x-jds::chat-message.assistant>
</div>
