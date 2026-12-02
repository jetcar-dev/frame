<x-jds::dropdown>
    <x-jds::button aria-label="Menu" variant="secondary">Preferred Fruits</x-jds::button>
    <x-jds::dropdown.popover style="min-width: min(256px, calc(100svw - 32px));">
        <x-jds::dropdown.menu selection-mode="multiple" :default-selected-keys="['apple']">
            <x-jds::dropdown.section>
                <x-jds::dropdown.section-header>Select a fruit</x-jds::dropdown.section-header>
                <x-jds::dropdown.item id="apple">
                    <x-jds::dropdown.item-indicator />
                    <x-jds::label>Apple</x-jds::label>
                </x-jds::dropdown.item>
                <x-jds::dropdown.item id="banana">
                    <x-jds::dropdown.item-indicator />
                    <x-jds::label>Banana</x-jds::label>
                </x-jds::dropdown.item>
                <x-jds::dropdown.item id="cherry">
                    <x-jds::dropdown.item-indicator />
                    <x-jds::label>Cherry</x-jds::label>
                </x-jds::dropdown.item>
            </x-jds::dropdown.section>
            <x-jds::dropdown.item id="orange">
                <x-jds::dropdown.item-indicator />
                <x-jds::label>Orange</x-jds::label>
            </x-jds::dropdown.item>
            <x-jds::dropdown.item id="pear">
                <x-jds::dropdown.item-indicator />
                <x-jds::label>Pear</x-jds::label>
            </x-jds::dropdown.item>
        </x-jds::dropdown.menu>
    </x-jds::dropdown.popover>
</x-jds::dropdown>
