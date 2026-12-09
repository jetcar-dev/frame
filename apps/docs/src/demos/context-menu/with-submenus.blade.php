{{-- Gravity UI Icons 2.23.1 (MIT). See NOTICE in this directory. --}}
<x-jds::context-menu style="width: min(100%, 20rem);">
    <x-jds::context-menu.trigger tabindex="0" style="display: grid; place-items: center; box-sizing: border-box; width: 100%; height: 12rem; padding: 1rem; border: 1px dashed var(--jds-border); border-radius: calc(var(--jds-radius) * 1.5); color: var(--jds-muted); font-size: .875rem; text-align: center; user-select: none;">
        Right-click here
    </x-jds::context-menu.trigger>
    <x-jds::context-menu.popover>
        <x-jds::context-menu.menu aria-label="메뉴 동작">
            <x-jds::context-menu.item id="back">
                <x-jds::label>Back</x-jds::label>
                <x-jds::kbd variant="light" style="margin-inline-start: auto;" aria-hidden="true">
                    <x-jds::kbd.abbr key-value="command" />
                    <x-jds::kbd.content>[</x-jds::kbd.content>
                </x-jds::kbd>
            </x-jds::context-menu.item>
            <x-jds::context-menu.item id="forward" is-disabled>
                <x-jds::label>Forward</x-jds::label>
                <x-jds::kbd variant="light" style="margin-inline-start: auto;" aria-hidden="true">
                    <x-jds::kbd.abbr key-value="command" />
                    <x-jds::kbd.content>]</x-jds::kbd.content>
                </x-jds::kbd>
            </x-jds::context-menu.item>
            <x-jds::context-menu.item id="reload">
                <x-jds::label>Reload</x-jds::label>
                <x-jds::kbd variant="light" style="margin-inline-start: auto;" aria-hidden="true">
                    <x-jds::kbd.abbr key-value="command" />
                    <x-jds::kbd.content>R</x-jds::kbd.content>
                </x-jds::kbd>
            </x-jds::context-menu.item>
            <x-jds::context-menu.submenu-trigger>
                <x-jds::context-menu.item id="more-tools">
                    <x-jds::label>More Tools</x-jds::label>
                    <x-jds::context-menu.submenu-indicator>
                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M5.47 13.03a.75.75 0 0 1 0-1.06L9.44 8 5.47 4.03a.75.75 0 0 1 1.06-1.06l4.5 4.5a.75.75 0 0 1 0 1.06l-4.5 4.5a.75.75 0 0 1-1.06 0" clip-rule="evenodd"/></svg>
                    </x-jds::context-menu.submenu-indicator>
                </x-jds::context-menu.item>
                <x-jds::context-menu.popover>
                    <x-jds::context-menu.menu>
                        <x-jds::context-menu.item id="save-page">
                            <x-jds::label>Save Page As…</x-jds::label>
                            <x-jds::kbd variant="light" style="margin-inline-start: auto;" aria-hidden="true">
                                <x-jds::kbd.abbr key-value="command" />
                                <x-jds::kbd.content>S</x-jds::kbd.content>
                            </x-jds::kbd>
                        </x-jds::context-menu.item>
                        <x-jds::context-menu.item id="shortcut">
                            <x-jds::label>Create Shortcut…</x-jds::label>
                        </x-jds::context-menu.item>
                        <x-jds::context-menu.item id="name-window">
                            <x-jds::label>Name Window…</x-jds::label>
                        </x-jds::context-menu.item>
                        <x-jds::context-menu.separator />
                        <x-jds::context-menu.item id="developer-tools">
                            <x-jds::label>Developer Tools</x-jds::label>
                        </x-jds::context-menu.item>
                    </x-jds::context-menu.menu>
                </x-jds::context-menu.popover>
            </x-jds::context-menu.submenu-trigger>
            <x-jds::context-menu.separator />
            <x-jds::context-menu.section aria-label="보기 설정" selection-mode="multiple" :default-selected-keys="['bookmarks']">
                <x-jds::context-menu.item id="bookmarks">
                    <x-jds::context-menu.item-indicator />
                    <x-jds::label>Show Bookmarks</x-jds::label>
                    <x-jds::kbd variant="light" style="margin-inline-start: auto;" aria-hidden="true">
                        <x-jds::kbd.abbr key-value="command" />
                        <x-jds::kbd.content>B</x-jds::kbd.content>
                    </x-jds::kbd>
                </x-jds::context-menu.item>
                <x-jds::context-menu.item id="full-urls">
                    <x-jds::context-menu.item-indicator />
                    <x-jds::label>Show Full URLs</x-jds::label>
                </x-jds::context-menu.item>
            </x-jds::context-menu.section>
            <x-jds::context-menu.separator />
            <x-jds::context-menu.section selection-mode="single" :default-selected-keys="['junior']" disallow-empty-selection>
                <x-jds::context-menu.section-header>People</x-jds::context-menu.section-header>
                <x-jds::context-menu.item id="junior">
                    <x-jds::context-menu.item-indicator type="dot">
                        <svg aria-hidden="true" data-slot="menu-item-indicator--dot" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14" clip-rule="evenodd"/></svg>
                    </x-jds::context-menu.item-indicator>
                    <x-jds::label>Junior</x-jds::label>
                </x-jds::context-menu.item>
                <x-jds::context-menu.item id="andres">
                    <x-jds::context-menu.item-indicator type="dot">
                        <svg aria-hidden="true" data-slot="menu-item-indicator--dot" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14" clip-rule="evenodd"/></svg>
                    </x-jds::context-menu.item-indicator>
                    <x-jds::label>Andres</x-jds::label>
                </x-jds::context-menu.item>
                <x-jds::context-menu.item id="volodymyr">
                    <x-jds::context-menu.item-indicator type="dot">
                        <svg aria-hidden="true" data-slot="menu-item-indicator--dot" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14" clip-rule="evenodd"/></svg>
                    </x-jds::context-menu.item-indicator>
                    <x-jds::label>Volodymyr</x-jds::label>
                </x-jds::context-menu.item>
                <x-jds::context-menu.item id="diego">
                    <x-jds::context-menu.item-indicator type="dot">
                        <svg aria-hidden="true" data-slot="menu-item-indicator--dot" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14" clip-rule="evenodd"/></svg>
                    </x-jds::context-menu.item-indicator>
                    <x-jds::label>Diego</x-jds::label>
                </x-jds::context-menu.item>
            </x-jds::context-menu.section>
        </x-jds::context-menu.menu>
    </x-jds::context-menu.popover>
</x-jds::context-menu>
