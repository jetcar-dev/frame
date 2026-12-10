<x-jds::chat-message.assistant>
    <x-jds::chat-message.avatar alt="Assistant" fallback="AI" />
    <x-jds::chat-message.body>
        <x-jds::chat-tool
            id="email-tool"
            open
            state="requires-action"
            tool-name="sendEmail"
            trigger-prefix="Approval needed:"
            args-text='{"to":"team@acme.com","subject":"Launch update"}'
            approve-label="Approve"
            reject-label="Reject"
        />
    </x-jds::chat-message.body>
</x-jds::chat-message.assistant>
