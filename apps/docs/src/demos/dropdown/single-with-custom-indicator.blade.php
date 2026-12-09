<x-jds::dropdown>
    <x-jds::button aria-label="Menu" variant="secondary">Fruits</x-jds::button>
    <x-jds::dropdown.popover style="min-width: min(256px, calc(100svw - 32px));">
        <x-jds::dropdown.menu selection-mode="single" :default-selected-keys="['apple']">
            <x-jds::dropdown.section>
                <x-jds::dropdown.section-header>Select a fruit</x-jds::dropdown.section-header>
                <x-jds::dropdown.item id="apple">
                    <x-jds::dropdown.item-indicator>
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" style="color: var(--jds-accent-soft-foreground);"><path fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14m3.1-8.55a.75.75 0 1 0-1.2-.9L7.419 8.858L6.03 7.47a.75.75 0 0 0-1.06 1.06l2 2a.75.75 0 0 0 1.13-.08z" /></svg>
                    </x-jds::dropdown.item-indicator>
                    <x-jds::label>Apple</x-jds::label>
                </x-jds::dropdown.item>
                <x-jds::dropdown.item id="banana">
                    <x-jds::dropdown.item-indicator>
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" style="color: var(--jds-accent-soft-foreground);"><path fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14m3.1-8.55a.75.75 0 1 0-1.2-.9L7.419 8.858L6.03 7.47a.75.75 0 0 0-1.06 1.06l2 2a.75.75 0 0 0 1.13-.08z" /></svg>
                    </x-jds::dropdown.item-indicator>
                    <x-jds::label>Banana</x-jds::label>
                </x-jds::dropdown.item>
                <x-jds::dropdown.item id="cherry">
                    <x-jds::dropdown.item-indicator>
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" style="color: var(--jds-accent-soft-foreground);"><path fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14m3.1-8.55a.75.75 0 1 0-1.2-.9L7.419 8.858L6.03 7.47a.75.75 0 0 0-1.06 1.06l2 2a.75.75 0 0 0 1.13-.08z" /></svg>
                    </x-jds::dropdown.item-indicator>
                    <x-jds::label>Cherry</x-jds::label>
                </x-jds::dropdown.item>
            </x-jds::dropdown.section>
            <x-jds::dropdown.item id="orange">
                <x-jds::dropdown.item-indicator>
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" style="color: var(--jds-accent-soft-foreground);"><path fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14m3.1-8.55a.75.75 0 1 0-1.2-.9L7.419 8.858L6.03 7.47a.75.75 0 0 0-1.06 1.06l2 2a.75.75 0 0 0 1.13-.08z" /></svg>
                </x-jds::dropdown.item-indicator>
                <x-jds::label>Orange</x-jds::label>
            </x-jds::dropdown.item>
            <x-jds::dropdown.item id="pear">
                <x-jds::dropdown.item-indicator>
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" style="color: var(--jds-accent-soft-foreground);"><path fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14m3.1-8.55a.75.75 0 1 0-1.2-.9L7.419 8.858L6.03 7.47a.75.75 0 0 0-1.06 1.06l2 2a.75.75 0 0 0 1.13-.08z" /></svg>
                </x-jds::dropdown.item-indicator>
                <x-jds::label>Pear</x-jds::label>
            </x-jds::dropdown.item>
        </x-jds::dropdown.menu>
    </x-jds::dropdown.popover>
</x-jds::dropdown>
