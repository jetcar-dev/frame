<x-jds::surface style="width: min(100%, 256px); border-radius: calc(var(--jds-radius) * 3); box-shadow: var(--jds-surface-shadow);">
    <x-jds::list-box id="disabled-file-actions" aria-label="File actions" style="padding: .5rem;" :disabled-keys="['delete-file']">
        <x-jds::list-box.section>
            <x-jds::list-box.section-header>Actions</x-jds::list-box.section-header>
            <x-jds::list-box.item value="new-file" text-value="New file">
                <div style="display: flex; align-items: start; flex: none; height: 2rem; padding-top: 1px;">
                    <svg aria-hidden="true" viewBox="0 0 16 16" width="16" height="16" fill="none"
                        stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"
                        style="color: var(--jds-muted);"><rect x="2.5" y="2.5" width="11" height="11" rx="2" /><path d="M8 5.5v5m-2.5-2.5h5" /></svg>
                </div>
                <div style="display: flex; flex-direction: column;">
                    <x-jds::label>New file</x-jds::label>
                    <x-jds::description>Create a new file</x-jds::description>
                </div>
                <x-jds::kbd variant="light" style="margin-inline-start: auto;">
                    <x-jds::kbd.abbr key-value="command" />
                    <x-jds::kbd.content>N</x-jds::kbd.content>
                </x-jds::kbd>
            </x-jds::list-box.item>
            <x-jds::list-box.item value="edit-file" text-value="Edit file">
                <div style="display: flex; align-items: start; flex: none; height: 2rem; padding-top: 1px;">
                    <svg aria-hidden="true" viewBox="0 0 16 16" width="16" height="16" fill="none"
                        stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"
                        style="color: var(--jds-muted);"><path d="M4.2 10.3 10.8 3.7a1.4 1.4 0 0 1 2 2l-6.6 6.6-3.2.8zM9.6 4.9l2 2" /></svg>
                </div>
                <div style="display: flex; flex-direction: column;">
                    <x-jds::label>Edit file</x-jds::label>
                    <x-jds::description>Make changes</x-jds::description>
                </div>
                <x-jds::kbd variant="light" style="margin-inline-start: auto;">
                    <x-jds::kbd.abbr key-value="command" />
                    <x-jds::kbd.content>E</x-jds::kbd.content>
                </x-jds::kbd>
            </x-jds::list-box.item>
        </x-jds::list-box.section>
        <x-jds::separator />
        <x-jds::list-box.section>
            <x-jds::list-box.section-header>Danger zone</x-jds::list-box.section-header>
            <x-jds::list-box.item value="delete-file" text-value="Delete file" variant="danger">
                <div style="display: flex; align-items: start; flex: none; height: 2rem; padding-top: 1px;">
                    <svg aria-hidden="true" viewBox="0 0 16 16" width="16" height="16" fill="none"
                        stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"
                        style="color: var(--jds-danger);"><path d="M3 4.5h10m-8.5 0v7A1.5 1.5 0 0 0 6 13h4a1.5 1.5 0 0 0 1.5-1.5v-7M6.5 4.5V3h3v1.5M7 7v3.5M9 7v3.5" /></svg>
                </div>
                <div style="display: flex; flex-direction: column;">
                    <x-jds::label>Delete file</x-jds::label>
                    <x-jds::description>Move to trash</x-jds::description>
                </div>
                <x-jds::kbd variant="light" style="margin-inline-start: auto;">
                    <x-jds::kbd.abbr key-value="command" />
                    <x-jds::kbd.abbr key-value="shift" />
                    <x-jds::kbd.content>D</x-jds::kbd.content>
                </x-jds::kbd>
            </x-jds::list-box.item>
        </x-jds::list-box.section>
    </x-jds::list-box>
</x-jds::surface>
