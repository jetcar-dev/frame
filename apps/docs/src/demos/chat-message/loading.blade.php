<div style="display: flex; width: 100%; max-width: 714px; margin-inline: auto; flex-direction: column; gap: 2rem">
    <x-jds::chat-message.user>
        <x-jds::chat-message.bubble>
            <x-jds::chat-message.content>What is the weather in San Francisco?</x-jds::chat-message.content>
        </x-jds::chat-message.bubble>
    </x-jds::chat-message.user>

    <x-jds::chat-message.assistant>
        <x-jds::chat-message.avatar alt="Assistant" fallback="AI" />
        <x-jds::chat-message.body>
            <x-jds::text-shimmer>Checking the forecast</x-jds::text-shimmer>
            <x-jds::loader variant="dots" color="current" style="color: var(--jds-muted)" aria-hidden="true" />
        </x-jds::chat-message.body>
    </x-jds::chat-message.assistant>

    <x-jds::chat-loader.skeleton label="Loading response" />
</div>
