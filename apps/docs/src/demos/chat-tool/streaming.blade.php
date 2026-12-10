<x-jds::chat-message.assistant>
    <x-jds::chat-message.avatar alt="Assistant" fallback="AI" />
    <x-jds::chat-message.body>
        <x-jds::chat-tool
            open
            state="input-streaming"
            tool-name="searchDocs"
            trigger-prefix="Running tool:"
            args-text='{"query":"Frame'
        />
    </x-jds::chat-message.body>
</x-jds::chat-message.assistant>
