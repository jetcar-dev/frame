<x-jds::chat-message.assistant>
    <x-jds::chat-message.avatar alt="Assistant" fallback="AI" />
    <x-jds::chat-message.body>
        <x-jds::chat-tool
            open
            state="output-error"
            tool-name="fetchPage"
            trigger-prefix="Failed tool:"
            args-text='{"url":"https://example.com"}'
            error-text="Request timed out after 30s"
        />
    </x-jds::chat-message.body>
</x-jds::chat-message.assistant>
