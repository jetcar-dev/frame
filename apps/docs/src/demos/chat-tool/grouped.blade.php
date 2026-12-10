<x-jds::chat-message.assistant>
    <x-jds::chat-message.avatar alt="Assistant" fallback="AI" />
    <x-jds::chat-message.body>
        <x-jds::chat-tool-group label="2 tool calls">
            <x-jds::chat-tool tool-name="searchDocs" trigger-prefix="Used tool:" />
            <x-jds::chat-tool tool-name="fetchPage" trigger-prefix="Used tool:" />
        </x-jds::chat-tool-group>
    </x-jds::chat-message.body>
</x-jds::chat-message.assistant>
