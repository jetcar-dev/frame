@php
    $initial = [
        ['queue-1', 'Review the attached mockups before implementing the landing page updates.', ['hero.png', 'dashboard.jpg']],
        ['queue-2', 'Add dark mode support to the settings page.', ['hero.png', 'dashboard.jpg', 'brief.pdf']],
        ['queue-3', 'Refactor the queue item layout to match Codex.', []],
        ['queue-4', '', ['hero.png']],
        ['template-row', '', []],
    ];
@endphp
<x-jds::prompt-input id="prompt-input-queue-demo" style="max-width:640px">
    <x-jds::prompt-input.queue>
        <x-jds::prompt-input.queue.list id="prompt-input-queue-list" reorderable>
            @foreach ($initial as [$key, $text, $samples])
                @if ($loop->last)<template id="prompt-input-queue-template">@endif
                <x-jds::prompt-input.queue.item :value="$key" :data-demo-value="$text" :data-demo-samples="json_encode($samples)">
                    <x-jds::prompt-input.queue.item.handle aria-label="Reorder queued prompt" />
                    <x-jds::prompt-input.queue.item.body>
                        <x-jds::prompt-input.queue.item.icon />
                        <x-jds::prompt-input.queue.item.content>{{ $text !== '' ? $text : (count($samples) ? count($samples).' attachment' : '') }}</x-jds::prompt-input.queue.item.content>
                    </x-jds::prompt-input.queue.item.body>
                    <x-jds::prompt-input.queue.item.actions>
                        <x-jds::prompt-input.queue.item.remove aria-label="Remove queued prompt" />
                        <x-jds::dropdown>
                            <x-jds::prompt-input.queue.item.more aria-label="More queue actions" />
                            <x-jds::dropdown.popover placement="bottom end" :offset="6" style="width:11rem">
                                <x-jds::dropdown.menu aria-label="Queued prompt actions">
                                    <x-jds::dropdown.item data-demo-action="edit">
                                        <svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true" style="color:var(--jds-muted);flex-shrink:0"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M11.423 1A3.577 3.577 0 0 1 15 4.577c0 .27-.108.53-.3.722l-.528.529-1.971 1.971-5.059 5.059a3 3 0 0 1-1.533.82l-2.638.528a1 1 0 0 1-1.177-1.177l.528-2.638a3 3 0 0 1 .82-1.533l5.059-5.059 2.5-2.5c.191-.191.451-.299.722-.299m-2.31 4.009-4.91 4.91a1.5 1.5 0 0 0-.41.766l-.38 1.903 1.902-.38a1.5 1.5 0 0 0 .767-.41l4.91-4.91a2.08 2.08 0 0 0-1.88-1.88m3.098.658a3.6 3.6 0 0 0-1.878-1.879l1.28-1.28c.995.09 1.788.884 1.878 1.88z" /></svg>
                                        <x-jds::label>Edit prompt</x-jds::label>
                                    </x-jds::dropdown.item>
                                    <x-jds::dropdown.item data-demo-action="duplicate">
                                        <svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true" style="color:var(--jds-muted);flex-shrink:0"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M12 2.5H8A1.5 1.5 0 0 0 6.5 4v1H8a3 3 0 0 1 3 3v1.5h1A1.5 1.5 0 0 0 13.5 8V4A1.5 1.5 0 0 0 12 2.5M11 11h1a3 3 0 0 0 3-3V4a3 3 0 0 0-3-3H8a3 3 0 0 0-3 3v1H4a3 3 0 0 0-3 3v4a3 3 0 0 0 3 3h4a3 3 0 0 0 3-3zM4 6.5h4A1.5 1.5 0 0 1 9.5 8v4A1.5 1.5 0 0 1 8 13.5H4A1.5 1.5 0 0 1 2.5 12V8A1.5 1.5 0 0 1 4 6.5" /></svg>
                                        <x-jds::label>Duplicate</x-jds::label>
                                    </x-jds::dropdown.item>
                                    <x-jds::dropdown.item data-demo-action="remove" variant="danger">
                                        <svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true" style="color:var(--jds-danger);flex-shrink:0"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M9 2H7a.5.5 0 0 0-.5.5V3h3v-.5A.5.5 0 0 0 9 2m2 1v-.5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2V3H2.251a.75.75 0 0 0 0 1.5h.312l.317 7.625A3 3 0 0 0 5.878 15h4.245a3 3 0 0 0 2.997-2.875l.318-7.625h.312a.75.75 0 0 0 0-1.5zm.936 1.5H4.064l.315 7.562A1.5 1.5 0 0 0 5.878 13.5h4.245a1.5 1.5 0 0 0 1.498-1.438zm-6.186 2v5a.75.75 0 0 0 1.5 0v-5a.75.75 0 0 0-1.5 0m3.75-.75a.75.75 0 0 1 .75.75v5a.75.75 0 0 1-1.5 0v-5a.75.75 0 0 1 .75-.75" /></svg>
                                        <x-jds::label>Remove from queue</x-jds::label>
                                    </x-jds::dropdown.item>
                                </x-jds::dropdown.menu>
                            </x-jds::dropdown.popover>
                        </x-jds::dropdown>
                    </x-jds::prompt-input.queue.item.actions>
                </x-jds::prompt-input.queue.item>
                @if ($loop->last)</template>@endif
            @endforeach
        </x-jds::prompt-input.queue.list>
    </x-jds::prompt-input.queue>

    <x-jds::chat-attachment-input name="attachments[]">
        <x-jds::prompt-input.shell data-chat-attachment-dropzone="true">
            <x-jds::prompt-input.content>
                <x-jds::prompt-input.attachments id="prompt-input-queue-samples"></x-jds::prompt-input.attachments>
                <x-jds::prompt-input.attachments>
                    <x-jds::chat-attachment-input.list />
                </x-jds::prompt-input.attachments>
                <x-jds::prompt-input.textarea placeholder="Ask for follow-up changes" aria-label="Message" />
            </x-jds::prompt-input.content>
            <x-jds::prompt-input.toolbar>
                <x-jds::prompt-input.toolbar-start>
                    <x-jds::prompt-input.action aria-label="Add attachment" tooltip="Add attachment" data-chat-attachment-trigger="true">
                        <x-jds::chat-attachment.icon kind="paperclip" />
                    </x-jds::prompt-input.action>
                </x-jds::prompt-input.toolbar-start>
                <x-jds::prompt-input.toolbar-end>
                    <x-jds::prompt-input.send send-label="Send message" />
                </x-jds::prompt-input.toolbar-end>
            </x-jds::prompt-input.toolbar>
        </x-jds::prompt-input.shell>
    </x-jds::chat-attachment-input>

    <template id="prompt-input-queue-sample-template">
        <x-jds::chat-attachment name="brief.pdf" removable />
    </template>
</x-jds::prompt-input>

<script>
    const composer = document.getElementById('prompt-input-queue-demo');
    const list = document.getElementById('prompt-input-queue-list');
    const items = list.querySelector('ul');
    const files = composer.querySelector('[data-slot="chat-attachment-input"]');
    const fileInput = files.querySelector('input[type="file"]');
    const samples = document.getElementById('prompt-input-queue-samples');
    const rowTemplate = document.getElementById('prompt-input-queue-template');
    const sampleTemplate = document.getElementById('prompt-input-queue-sample-template');
    const filesByRow = new WeakMap();
    let serial = 0;

    function updateQueueVisibility() {
        list.closest('[data-slot="prompt-input-queue"]').hidden = !items.querySelector('[data-slot="prompt-input-queue-item"]');
    }

    function addRow(text, selectedFiles, sampleNames, reference = null) {
        const row = rowTemplate.content.firstElementChild.cloneNode(true);
        const key = 'prompt-queue-new-' + ++serial;
        const count = selectedFiles.length + sampleNames.length;
        row.dataset.queueValue = key;
        row.dataset.demoValue = text;
        row.dataset.demoSamples = JSON.stringify(sampleNames);
        row.querySelector('[data-slot="prompt-input-queue-item-content"]').textContent =
            text || count + (count === 1 ? ' attachment' : ' attachments');
        const ids = new Map();
        row.querySelectorAll('[id]').forEach(element => {
            const previous = element.id;
            element.id = key + '-' + previous;
            ids.set(previous, element.id);
        });
        for (const attribute of ['aria-controls', 'aria-labelledby', 'aria-describedby']) {
            row.querySelectorAll('[' + attribute + ']').forEach(element => {
                element.setAttribute(attribute, element.getAttribute(attribute).split(' ').map(id => ids.get(id) ?? id).join(' '));
            });
        }
        filesByRow.set(row, [...selectedFiles]);
        items.insertBefore(row, reference);
        updateQueueVisibility();
        return row;
    }

    function showSamples(names) {
        samples.replaceChildren();
        for (const name of names) {
            const attachment = sampleTemplate.content.firstElementChild.cloneNode(true);
            attachment.dataset.demoAttachment = name;
            const label = attachment.querySelector('.jds-chat-attachment__name');
            if (label) label.textContent = name;
            const image = name === 'brief.pdf' ? '' : 'https://heroui-assets.nyc3.cdn.digitaloceanspaces.com/docs/demo/' + name;
            if (image) {
                const icon = document.createElement('img');
                icon.src = image;
                icon.alt = '';
                icon.style.cssText = 'width:28px;height:28px;object-fit:cover;border-radius:4px';
                const preview = attachment.querySelector('.jds-chat-attachment__preview');
                if (preview) preview.replaceChildren(icon);
            }
            samples.append(attachment);
        }
    }

    composer.addEventListener('submit', event => {
        event.preventDefault();
        const sampleNames = [...samples.querySelectorAll('[data-demo-attachment]')].map(item => item.dataset.demoAttachment);
        addRow(composer.value.trim(), files.files, sampleNames);
        composer.value = '';
        files.clear();
        samples.replaceChildren();
    });

    samples.addEventListener('click', event => {
        if (event.target.closest('[data-slot="chat-attachment-remove"]')) event.target.closest('[data-demo-attachment]').remove();
    });

    list.addEventListener('change', updateQueueVisibility);
    list.addEventListener('action', event => {
        const row = event.target.closest('[data-slot="prompt-input-queue-item"]');
        if (!row) return;
        const action = event.target.dataset.demoAction;
        const selectedFiles = filesByRow.get(row) ?? [];
        const sampleNames = JSON.parse(row.dataset.demoSamples);
        if (action === 'duplicate') {
            addRow(row.dataset.demoValue, selectedFiles, sampleNames, row.nextElementSibling);
        } else if (action === 'edit') {
            composer.value = row.dataset.demoValue;
            files.clear();
            const transfer = new DataTransfer();
            selectedFiles.forEach(file => transfer.items.add(file));
            fileInput.files = transfer.files;
            fileInput.dispatchEvent(new Event('change'));
            showSamples(sampleNames);
            row.remove();
            composer.querySelector('textarea').focus();
        } else if (action === 'remove') {
            row.querySelector('[data-slot="prompt-input-queue-item-remove"]').click();
        }
        updateQueueVisibility();
    });
</script>
