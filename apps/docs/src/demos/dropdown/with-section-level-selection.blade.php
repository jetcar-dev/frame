<x-jds::dropdown>
    <x-jds::button aria-label="Menu" variant="secondary">Styles</x-jds::button>
    <x-jds::dropdown.popover style="min-width: min(256px, calc(100svw - 32px));">
        <x-jds::dropdown.menu id="formatting-sections">
            <x-jds::dropdown.section>
                <x-jds::dropdown.section-header>Actions</x-jds::dropdown.section-header>
                <x-jds::dropdown.item id="cut">
                    <x-jds::label>Cut</x-jds::label>
                    <x-jds::kbd variant="light" style="margin-inline-start: auto;" aria-hidden="true">
                        <x-jds::kbd.abbr key-value="command" />
                        <x-jds::kbd.content>X</x-jds::kbd.content>
                    </x-jds::kbd>
                </x-jds::dropdown.item>
                <x-jds::dropdown.item id="copy">
                    <x-jds::label>Copy</x-jds::label>
                    <x-jds::kbd variant="light" style="margin-inline-start: auto;" aria-hidden="true">
                        <x-jds::kbd.abbr key-value="command" />
                        <x-jds::kbd.content>C</x-jds::kbd.content>
                    </x-jds::kbd>
                </x-jds::dropdown.item>
                <x-jds::dropdown.item id="paste">
                    <x-jds::label>Paste</x-jds::label>
                    <x-jds::kbd variant="light" style="margin-inline-start: auto;" aria-hidden="true">
                        <x-jds::kbd.abbr key-value="command" />
                        <x-jds::kbd.content>U</x-jds::kbd.content>
                    </x-jds::kbd>
                </x-jds::dropdown.item>
            </x-jds::dropdown.section>
            <x-jds::separator />
            <x-jds::dropdown.section selection-mode="multiple" :selected-keys="['bold', 'italic']">
                <x-jds::dropdown.section-header>Text Style</x-jds::dropdown.section-header>
                <x-jds::dropdown.item id="bold">
                    <x-jds::dropdown.item-indicator />
                    <x-jds::label>Bold</x-jds::label>
                    <x-jds::kbd variant="light" style="margin-inline-start: auto;" aria-hidden="true">
                        <x-jds::kbd.abbr key-value="command" />
                        <x-jds::kbd.content>B</x-jds::kbd.content>
                    </x-jds::kbd>
                </x-jds::dropdown.item>
                <x-jds::dropdown.item id="italic">
                    <x-jds::dropdown.item-indicator />
                    <x-jds::label>Italic</x-jds::label>
                    <x-jds::kbd variant="light" style="margin-inline-start: auto;" aria-hidden="true">
                        <x-jds::kbd.abbr key-value="command" />
                        <x-jds::kbd.content>I</x-jds::kbd.content>
                    </x-jds::kbd>
                </x-jds::dropdown.item>
                <x-jds::dropdown.item id="underline">
                    <x-jds::dropdown.item-indicator />
                    <x-jds::label>Underline</x-jds::label>
                    <x-jds::kbd variant="light" style="margin-inline-start: auto;" aria-hidden="true">
                        <x-jds::kbd.abbr key-value="command" />
                        <x-jds::kbd.content>U</x-jds::kbd.content>
                    </x-jds::kbd>
                </x-jds::dropdown.item>
            </x-jds::dropdown.section>
            <x-jds::separator />
            <x-jds::dropdown.section selection-mode="single" :selected-keys="['left']">
                <x-jds::dropdown.section-header>Text Alignment</x-jds::dropdown.section-header>
                <x-jds::dropdown.item id="left">
                    <x-jds::dropdown.item-indicator type="dot" />
                    <x-jds::label>Left</x-jds::label>
                    <x-jds::kbd variant="light" style="margin-inline-start: auto;" aria-hidden="true">
                        <x-jds::kbd.abbr key-value="alt" />
                        <x-jds::kbd.content>A</x-jds::kbd.content>
                    </x-jds::kbd>
                </x-jds::dropdown.item>
                <x-jds::dropdown.item id="center">
                    <x-jds::dropdown.item-indicator type="dot" />
                    <x-jds::label>Center</x-jds::label>
                    <x-jds::kbd variant="light" style="margin-inline-start: auto;" aria-hidden="true">
                        <x-jds::kbd.abbr key-value="alt" />
                        <x-jds::kbd.content>H</x-jds::kbd.content>
                    </x-jds::kbd>
                </x-jds::dropdown.item>
                <x-jds::dropdown.item id="right">
                    <x-jds::dropdown.item-indicator type="dot" />
                    <x-jds::label>Right</x-jds::label>
                    <x-jds::kbd variant="light" style="margin-inline-start: auto;" aria-hidden="true">
                        <x-jds::kbd.abbr key-value="alt" />
                        <x-jds::kbd.content>D</x-jds::kbd.content>
                    </x-jds::kbd>
                </x-jds::dropdown.item>
            </x-jds::dropdown.section>
        </x-jds::dropdown.menu>
    </x-jds::dropdown.popover>
</x-jds::dropdown>

<script>
    document.getElementById('formatting-sections').addEventListener('selectionchange', (event) => {
        event.target.selectedKeys = event.detail.selectedKeys;
    });
</script>
