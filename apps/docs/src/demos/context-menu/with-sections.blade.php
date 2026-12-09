{{-- Gravity UI Icons 2.23.1 (MIT). See NOTICE in this directory. --}}
<x-jds::context-menu style="width: min(100%, 20rem);">
    <x-jds::context-menu.trigger tabindex="0" style="display: grid; place-items: center; box-sizing: border-box; width: 100%; height: 12rem; padding: 1rem; border: 1px dashed var(--jds-border); border-radius: calc(var(--jds-radius) * 1.5); color: var(--jds-muted); font-size: .875rem; text-align: center; user-select: none;">
        Right-click here
    </x-jds::context-menu.trigger>
    <x-jds::context-menu.popover>
        <x-jds::context-menu.menu aria-label="메뉴 동작">
            <x-jds::context-menu.section>
                <x-jds::context-menu.section-header>Edit</x-jds::context-menu.section-header>
                <x-jds::context-menu.item id="cut">
                    <svg aria-hidden="true" style="color: var(--jds-muted);" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M4.5 6a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3m-3-1.5a3 3 0 0 0 4.524 2.585L6.939 8l-.915.915a3 3 0 1 0 1.06 1.06L8.122 8.94l5.501 3.209a.75.75 0 1 0 .756-1.296L9.488 8l4.89-2.852a.75.75 0 0 0-.756-1.296l-5.5 3.209-1.037-1.037A3 3 0 1 0 1.5 4.5m3 5.5a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3" clip-rule="evenodd"/></svg>
                    <x-jds::label>Cut</x-jds::label>
                    <x-jds::kbd variant="light" style="margin-inline-start: auto;" aria-hidden="true">
                        <x-jds::kbd.abbr key-value="command" />
                        <x-jds::kbd.content>X</x-jds::kbd.content>
                    </x-jds::kbd>
                </x-jds::context-menu.item>
                <x-jds::context-menu.item id="copy">
                    <svg aria-hidden="true" style="color: var(--jds-muted);" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M12 2.5H8A1.5 1.5 0 0 0 6.5 4v1H8a3 3 0 0 1 3 3v1.5h1A1.5 1.5 0 0 0 13.5 8V4A1.5 1.5 0 0 0 12 2.5M11 11h1a3 3 0 0 0 3-3V4a3 3 0 0 0-3-3H8a3 3 0 0 0-3 3v1H4a3 3 0 0 0-3 3v4a3 3 0 0 0 3 3h4a3 3 0 0 0 3-3zM4 6.5h4A1.5 1.5 0 0 1 9.5 8v4A1.5 1.5 0 0 1 8 13.5H4A1.5 1.5 0 0 1 2.5 12V8A1.5 1.5 0 0 1 4 6.5" clip-rule="evenodd"/></svg>
                    <x-jds::label>Copy</x-jds::label>
                    <x-jds::kbd variant="light" style="margin-inline-start: auto;" aria-hidden="true">
                        <x-jds::kbd.abbr key-value="command" />
                        <x-jds::kbd.content>C</x-jds::kbd.content>
                    </x-jds::kbd>
                </x-jds::context-menu.item>
                <x-jds::context-menu.item id="paste">
                    <svg aria-hidden="true" style="color: var(--jds-muted);" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M5 13.5h6a1.5 1.5 0 0 0 1.5-1.5V7.243a1.5 1.5 0 0 0-.44-1.061L8.819 2.939a1.5 1.5 0 0 0-1.06-.439H5A1.5 1.5 0 0 0 3.5 4v8A1.5 1.5 0 0 0 5 13.5m9-6.257a3 3 0 0 0-.879-2.122L9.88 1.88A3 3 0 0 0 7.757 1H5a3 3 0 0 0-3 3v8a3 3 0 0 0 3 3h6a3 3 0 0 0 3-3zM5 8.25a.75.75 0 0 1 .75-.75h4.5a.75.75 0 0 1 0 1.5h-4.5A.75.75 0 0 1 5 8.25m.75 2.25a.75.75 0 0 0 0 1.5h2.5a.75.75 0 0 0 0-1.5z" clip-rule="evenodd"/></svg>
                    <x-jds::label>Paste</x-jds::label>
                    <x-jds::kbd variant="light" style="margin-inline-start: auto;" aria-hidden="true">
                        <x-jds::kbd.abbr key-value="command" />
                        <x-jds::kbd.content>V</x-jds::kbd.content>
                    </x-jds::kbd>
                </x-jds::context-menu.item>
            </x-jds::context-menu.section>
            <x-jds::context-menu.separator />
            <x-jds::context-menu.section>
                <x-jds::context-menu.section-header>Manage</x-jds::context-menu.section-header>
                <x-jds::context-menu.item id="rename">
                    <svg aria-hidden="true" style="color: var(--jds-muted);" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M11.423 1A3.577 3.577 0 0 1 15 4.577c0 .27-.108.53-.3.722l-.528.529-1.971 1.971-5.059 5.059a3 3 0 0 1-1.533.82l-2.638.528a1 1 0 0 1-1.177-1.177l.528-2.638a3 3 0 0 1 .82-1.533l5.059-5.059 2.5-2.5c.191-.191.451-.299.722-.299m-2.31 4.009-4.91 4.91a1.5 1.5 0 0 0-.41.766l-.38 1.903 1.902-.38a1.5 1.5 0 0 0 .767-.41l4.91-4.91a2.08 2.08 0 0 0-1.88-1.88m3.098.658a3.6 3.6 0 0 0-1.878-1.879l1.28-1.28c.995.09 1.788.884 1.878 1.88z" clip-rule="evenodd"/></svg>
                    <x-jds::label>Rename</x-jds::label>
                </x-jds::context-menu.item>
                <x-jds::context-menu.item id="copy-link">
                    <svg aria-hidden="true" style="color: var(--jds-muted);" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M3.47 6.53a.75.75 0 0 1 1.06 1.061l-.727.727a2.743 2.743 0 0 0 3.879 3.879l.727-.727a.75.75 0 0 1 1.06 1.06l-.726.727a4.243 4.243 0 0 1-6-6zm8 1.879a.75.75 0 0 0 1.06 1.06l.727-.726a4.243 4.243 0 0 0-6-6l-.727.727a.75.75 0 0 0 1.061 1.06l.727-.727a2.743 2.743 0 0 1 3.879 3.879zm-.94-1.879a.75.75 0 1 0-1.06-1.06l-4 4a.75.75 0 1 0 1.06 1.06z" clip-rule="evenodd"/></svg>
                    <x-jds::label>Copy Link</x-jds::label>
                </x-jds::context-menu.item>
                <x-jds::context-menu.item id="delete" variant="danger">
                    <svg aria-hidden="true" style="color: var(--jds-danger);" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M9 2H7a.5.5 0 0 0-.5.5V3h3v-.5A.5.5 0 0 0 9 2m2 1v-.5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2V3H2.251a.75.75 0 0 0 0 1.5h.312l.317 7.625A3 3 0 0 0 5.878 15h4.245a3 3 0 0 0 2.997-2.875l.318-7.625h.312a.75.75 0 0 0 0-1.5zm.936 1.5H4.064l.315 7.562A1.5 1.5 0 0 0 5.878 13.5h4.245a1.5 1.5 0 0 0 1.498-1.438zm-6.186 2v5a.75.75 0 0 0 1.5 0v-5a.75.75 0 0 0-1.5 0m3.75-.75a.75.75 0 0 1 .75.75v5a.75.75 0 0 1-1.5 0v-5a.75.75 0 0 1 .75-.75" clip-rule="evenodd"/></svg>
                    <x-jds::label>Delete</x-jds::label>
                </x-jds::context-menu.item>
            </x-jds::context-menu.section>
        </x-jds::context-menu.menu>
    </x-jds::context-menu.popover>
</x-jds::context-menu>
