<x-jds::dropdown>
    <x-jds::button variant="secondary">Actions</x-jds::button>
    <x-jds::dropdown.popover class="file-actions-popover">
        <x-jds::dropdown.menu>
            <x-jds::dropdown.item id="rename">
                <x-jds::label>Rename</x-jds::label>
            </x-jds::dropdown.item>
            <x-jds::dropdown.item id="duplicate">
                <x-jds::label>Duplicate</x-jds::label>
            </x-jds::dropdown.item>
            <x-jds::dropdown.item id="delete" variant="danger">
                <x-jds::label>Delete</x-jds::label>
            </x-jds::dropdown.item>
        </x-jds::dropdown.menu>
    </x-jds::dropdown.popover>
</x-jds::dropdown>

<style>
    .file-actions-popover {
        padding: .25rem;
        border: 1px solid color-mix(in oklab, var(--jds-border) 80%, transparent);
        border-radius: calc(var(--jds-radius) * 1.5);
        background: var(--jds-surface);
        box-shadow: 0 1px 3px 0 rgb(0 0 0 / 10%), 0 1px 2px -1px rgb(0 0 0 / 10%);
    }
    .file-actions-popover .jds-menu-item {
        border-radius: var(--jds-radius);
    }
    .file-actions-popover .jds-menu-item[data-focused="true"] {
        background-color: var(--jds-default);
    }
    .file-actions-popover .jds-menu-item--danger[data-focused="true"] {
        background-color: var(--jds-danger-soft);
    }
</style>
