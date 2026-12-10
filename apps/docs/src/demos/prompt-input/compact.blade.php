<x-jds::prompt-input id="prompt-input-compact" layout="compact" variant="primary" style="max-width:640px">
    <x-jds::chat-attachment-input id="prompt-input-compact-files" name="attachments[]">
        <x-jds::prompt-input.shell data-chat-attachment-dropzone="true">
            <x-jds::prompt-input.content>
                <x-jds::prompt-input.attachments>
                    <x-jds::chat-attachment-input.list />
                </x-jds::prompt-input.attachments>
                <x-jds::prompt-input.textarea placeholder="Send follow-up" aria-label="Message" />
            </x-jds::prompt-input.content>
            <x-jds::prompt-input.toolbar>
                <x-jds::prompt-input.toolbar-start>
                    <x-jds::prompt-input.action variant="tertiary" aria-label="Attach file" tooltip="Attach file" data-chat-attachment-trigger="true">
                        <x-jds::chat-attachment.icon kind="paperclip" />
                    </x-jds::prompt-input.action>
                </x-jds::prompt-input.toolbar-start>
                <x-jds::prompt-input.toolbar-end>
                    <x-jds::prompt-input.send send-label="Send message" stop-label="Stop" />
                </x-jds::prompt-input.toolbar-end>
            </x-jds::prompt-input.toolbar>
        </x-jds::prompt-input.shell>
    </x-jds::chat-attachment-input>
    <x-jds::prompt-input.footer>AI can make mistakes. Check important info.</x-jds::prompt-input.footer>
</x-jds::prompt-input>

<script>
    const composer = document.getElementById('prompt-input-compact');
    const attachments = document.getElementById('prompt-input-compact-files');
    composer.onsubmit = event => {
        event.preventDefault();
        composer.value = '';
        attachments.clear();
    };
</script>
