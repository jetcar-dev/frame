{{-- Icons from Gravity UI Icons. Copyright (c) 2022 YANDEX LLC. MIT, see ../button-group/LICENSE. --}}
<x-jds::dropdown>
    <x-jds::button is-icon-only aria-label="Menu" variant="secondary">
        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M1.25 3.25A.75.75 0 0 1 2 2.5h12A.75.75 0 0 1 14 4H2a.75.75 0 0 1-.75-.75m0 4.75A.75.75 0 0 1 2 7.25h12a.75.75 0 0 1 0 1.5H2A.75.75 0 0 1 1.25 8M2 12a.75.75 0 0 0 0 1.5h12a.75.75 0 0 0 0-1.5z" clip-rule="evenodd" /></svg>
    </x-jds::button>
    <x-jds::dropdown.popover>
        <x-jds::dropdown.menu id="available-actions" :disabled-keys="['delete-file']">
            <x-jds::dropdown.section>
                <x-jds::dropdown.section-header>Actions</x-jds::dropdown.section-header>
                <x-jds::dropdown.item id="new-file">
                    <div style="display: flex; align-items: flex-start; justify-content: center; flex-shrink: 0; box-sizing: border-box; height: 2rem; padding-top: 1px;">
                        <svg aria-hidden="true" style="flex-shrink: 0; color: var(--jds-muted);" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M4.5 3h7A1.5 1.5 0 0 1 13 4.5v7a1.5 1.5 0 0 1-1.5 1.5h-7A1.5 1.5 0 0 1 3 11.5v-7A1.5 1.5 0 0 1 4.5 3m-3 1.5a3 3 0 0 1 3-3h7a3 3 0 0 1 3 3v7a3 3 0 0 1-3 3h-7a3 3 0 0 1-3-3zm7.25 1a.75.75 0 0 0-1.5 0v1.75H5.5a.75.75 0 1 0 0 1.5h1.75v1.75a.75.75 0 0 0 1.5 0V8.75h1.75a.75.75 0 0 0 0-1.5H8.75z" clip-rule="evenodd" /></svg>
                    </div>
                    <div style="display: flex; flex-direction: column;">
                        <x-jds::label>New file</x-jds::label>
                        <x-jds::description>Create a new file</x-jds::description>
                    </div>
                    <x-jds::kbd variant="light" style="margin-inline-start: auto;" aria-hidden="true">
                        <x-jds::kbd.abbr key-value="command" />
                        <x-jds::kbd.content>N</x-jds::kbd.content>
                    </x-jds::kbd>
                </x-jds::dropdown.item>
                <x-jds::dropdown.item id="edit-file">
                    <div style="display: flex; align-items: flex-start; justify-content: center; flex-shrink: 0; box-sizing: border-box; height: 2rem; padding-top: 1px;">
                        <svg aria-hidden="true" style="flex-shrink: 0; color: var(--jds-muted);" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M11.423 1A3.577 3.577 0 0 1 15 4.577c0 .27-.108.53-.3.722l-.528.529-1.971 1.971-5.059 5.059a3 3 0 0 1-1.533.82l-2.638.528a1 1 0 0 1-1.177-1.177l.528-2.638a3 3 0 0 1 .82-1.533l5.059-5.059 2.5-2.5c.191-.191.451-.299.722-.299m-2.31 4.009-4.91 4.91a1.5 1.5 0 0 0-.41.766l-.38 1.903 1.902-.38a1.5 1.5 0 0 0 .767-.41l4.91-4.91a2.08 2.08 0 0 0-1.88-1.88m3.098.658a3.6 3.6 0 0 0-1.878-1.879l1.28-1.28c.995.09 1.788.884 1.878 1.88z" clip-rule="evenodd" /></svg>
                    </div>
                    <div style="display: flex; flex-direction: column;">
                        <x-jds::label>Edit file</x-jds::label>
                        <x-jds::description>Make changes</x-jds::description>
                    </div>
                    <x-jds::kbd variant="light" style="margin-inline-start: auto;" aria-hidden="true">
                        <x-jds::kbd.abbr key-value="command" />
                        <x-jds::kbd.content>E</x-jds::kbd.content>
                    </x-jds::kbd>
                </x-jds::dropdown.item>
            </x-jds::dropdown.section>
            <x-jds::separator />
            <x-jds::dropdown.section>
                <x-jds::dropdown.section-header>Danger zone</x-jds::dropdown.section-header>
                <x-jds::dropdown.item id="delete-file" variant="danger">
                    <div style="display: flex; align-items: flex-start; justify-content: center; flex-shrink: 0; box-sizing: border-box; height: 2rem; padding-top: 1px;">
                        <svg aria-hidden="true" style="flex-shrink: 0; color: var(--jds-danger);" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M9 2H7a.5.5 0 0 0-.5.5V3h3v-.5A.5.5 0 0 0 9 2m2 1v-.5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2V3H2.251a.75.75 0 0 0 0 1.5h.312l.317 7.625A3 3 0 0 0 5.878 15h4.245a3 3 0 0 0 2.997-2.875l.318-7.625h.312a.75.75 0 0 0 0-1.5zm.936 1.5H4.064l.315 7.562A1.5 1.5 0 0 0 5.878 13.5h4.245a1.5 1.5 0 0 0 1.498-1.438zm-6.186 2v5a.75.75 0 0 0 1.5 0v-5a.75.75 0 0 0-1.5 0m3.75-.75a.75.75 0 0 1 .75.75v5a.75.75 0 0 1-1.5 0v-5a.75.75 0 0 1 .75-.75" clip-rule="evenodd" /></svg>
                    </div>
                    <div style="display: flex; flex-direction: column;">
                        <x-jds::label>Delete file</x-jds::label>
                        <x-jds::description>Move to trash</x-jds::description>
                    </div>
                    <x-jds::kbd variant="light" style="margin-inline-start: auto;" aria-hidden="true">
                        <x-jds::kbd.abbr key-value="command" />
                        <x-jds::kbd.abbr key-value="shift" />
                        <x-jds::kbd.content>D</x-jds::kbd.content>
                    </x-jds::kbd>
                </x-jds::dropdown.item>
            </x-jds::dropdown.section>
        </x-jds::dropdown.menu>
    </x-jds::dropdown.popover>
</x-jds::dropdown>

<script>
    document.getElementById('available-actions').addEventListener('action', (event) => {
        console.log(`Selected: ${event.detail.key}`);
    });
</script>
