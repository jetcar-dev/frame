<x-jds::prompt-input id="attachment-demo-form" style="max-width: 576px">
    <x-jds::chat-attachment-input id="attachment-demo-input" name="attachments[]">
        <x-jds::prompt-input.shell data-chat-attachment-dropzone>
            <x-jds::prompt-input.content>
                <x-jds::prompt-input.attachments>
                    <x-jds::chat-attachment-input.list aria-label="Selected attachments" />
                </x-jds::prompt-input.attachments>
                <x-jds::prompt-input.textarea placeholder="Ask about your files..." aria-label="Message input" />
            </x-jds::prompt-input.content>
            <x-jds::prompt-input.toolbar>
                <x-jds::prompt-input.toolbar-start>
                    <x-jds::prompt-input.action aria-label="Attach file" tooltip="Attach file" data-chat-attachment-trigger>
                        <x-jds::chat-attachment.icon kind="paperclip" />
                    </x-jds::prompt-input.action>
                </x-jds::prompt-input.toolbar-start>
                <x-jds::prompt-input.toolbar-end>
                    <x-jds::prompt-input.send send-label="Send" />
                </x-jds::prompt-input.toolbar-end>
            </x-jds::prompt-input.toolbar>
        </x-jds::prompt-input.shell>
    </x-jds::chat-attachment-input>
    <p id="attachment-demo-result" role="status" hidden style="margin: 8px 0 0; color: var(--jds-muted); font-size: .875rem"></p>
</x-jds::prompt-input>

<script>
    const composer = document.getElementById('attachment-demo-form');
    const attachments = document.getElementById('attachment-demo-input');
    const message = document.getElementById('attachment-demo-result');

    composer.onsubmit = event => {
        event.preventDefault();
        message.textContent = `미리보기에서 첨부 파일 ${attachments.value.length}개를 확인했습니다.`;
        message.hidden = false;
        composer.reset();
    };
</script>
