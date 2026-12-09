{{-- Icons from Gravity UI Icons. Copyright (c) 2022 YANDEX LLC. MIT, see ../button-group/LICENSE. --}}
<x-jds::dropdown>
    <x-jds::button aria-label="Menu" variant="secondary">Actions</x-jds::button>
    <x-jds::dropdown.popover>
        <x-jds::dropdown.menu id="described-actions">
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
            <x-jds::dropdown.item id="open-file">
                <div style="display: flex; align-items: flex-start; justify-content: center; flex-shrink: 0; box-sizing: border-box; height: 2rem; padding-top: 1px;">
                    <svg aria-hidden="true" style="flex-shrink: 0; color: var(--jds-muted);" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="m6.379 4.5-.44-.44-.621-.62A1.5 1.5 0 0 0 4.258 3H3a1.5 1.5 0 0 0-1.5 1.5v5.25l1.376-2.293A3 3 0 0 1 5.45 6h7.05A1.5 1.5 0 0 0 11 4.5zM14 6.026V6a3 3 0 0 0-3-3H7l-.621-.621A3 3 0 0 0 4.257 1.5H3a3 3 0 0 0-3 3V11a3 3 0 0 0 3 3h8.301a3 3 0 0 0 2.573-1.457l1.791-2.985A2.35 2.35 0 0 0 14 6.026M10 12.5h1.301a1.5 1.5 0 0 0 1.287-.728l1.791-2.986 1.286.772-1.286-.772a.85.85 0 0 0-.728-1.286H5.449a1.5 1.5 0 0 0-1.287.728l-1.791 2.986a.85.85 0 0 0 .728 1.286z" clip-rule="evenodd" /></svg>
                </div>
                <div style="display: flex; flex-direction: column;">
                    <x-jds::label>Open file</x-jds::label>
                    <x-jds::description>Open an existing file</x-jds::description>
                </div>
                <x-jds::kbd variant="light" style="margin-inline-start: auto;" aria-hidden="true">
                    <x-jds::kbd.abbr key-value="command" />
                    <x-jds::kbd.content>O</x-jds::kbd.content>
                </x-jds::kbd>
            </x-jds::dropdown.item>
            <x-jds::dropdown.item id="save-file">
                <div style="display: flex; align-items: flex-start; justify-content: center; flex-shrink: 0; box-sizing: border-box; height: 2rem; padding-top: 1px;">
                    <svg aria-hidden="true" style="flex-shrink: 0; color: var(--jds-muted);" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M3 11.5A1.5 1.5 0 0 0 4.5 13v-2.5a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2V13a1.5 1.5 0 0 0 1.5-1.5V6.036a1 1 0 0 0-.293-.708l-2.035-2.035A1 1 0 0 0 9.964 3H6v1a.5.5 0 0 0 .5.5h3a.75.75 0 0 1 0 1.5h-3a2 2 0 0 1-2-2V3A1.5 1.5 0 0 0 3 4.5zm-1.5 0a3 3 0 0 0 3 3h7a3 3 0 0 0 3-3V6.036a2.5 2.5 0 0 0-.732-1.768l-2.036-2.036A2.5 2.5 0 0 0 9.964 1.5H4.5a3 3 0 0 0-3 3zm8.5-1V13H6v-2.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 .5.5" clip-rule="evenodd" /></svg>
                </div>
                <div style="display: flex; flex-direction: column;">
                    <x-jds::label>Save file</x-jds::label>
                    <x-jds::description>Save the current file</x-jds::description>
                </div>
                <x-jds::kbd variant="light" style="margin-inline-start: auto;" aria-hidden="true">
                    <x-jds::kbd.abbr key-value="command" />
                    <x-jds::kbd.content>S</x-jds::kbd.content>
                </x-jds::kbd>
            </x-jds::dropdown.item>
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
        </x-jds::dropdown.menu>
    </x-jds::dropdown.popover>
</x-jds::dropdown>

<script>
    document.getElementById('described-actions').addEventListener('action', (event) => {
        console.log(`Selected: ${event.detail.key}`);
    });
</script>
