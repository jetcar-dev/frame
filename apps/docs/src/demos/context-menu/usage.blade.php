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
            <x-jds::context-menu.separator style="margin-block: .25rem;" />
            <x-jds::context-menu.item id="view-source">
                <x-jds::label>View Page Source</x-jds::label>
            </x-jds::context-menu.item>
            <x-jds::context-menu.item id="inspect">
                <x-jds::label>Inspect</x-jds::label>
            </x-jds::context-menu.item>
        </x-jds::context-menu.menu>
    </x-jds::context-menu.popover>
</x-jds::context-menu>
