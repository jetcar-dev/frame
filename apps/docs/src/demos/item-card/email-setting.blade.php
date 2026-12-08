<div style="display:grid;gap:.5rem;width:min(100%,34.5rem)">
    <x-jds::item-card>
        <x-jds::item-card.content>
            <div style="display:flex;align-items:center;gap:.5rem;min-height:1.3125rem;max-width:100%;min-width:0">
                <x-jds::item-card.title>junior@example.com</x-jds::item-card.title>
                <x-jds::chip size="sm" variant="soft" color="default">Primary</x-jds::chip>
            </div>
            <x-jds::item-card.description>Notifications and account updates will be sent to this address.</x-jds::item-card.description>
        </x-jds::item-card.content>
        <x-jds::item-card.action>
            <x-jds::dropdown>
                <x-jds::button size="sm" variant="outline" is-icon-only aria-label="Actions">
                    <x-jds::item-card.glyph name="ellipsis" />
                </x-jds::button>
                <x-jds::dropdown.popover placement="bottom end" style="min-width:11.25rem">
                    <x-jds::dropdown.menu aria-label="Email actions">
                        <x-jds::dropdown.item id="change"><x-jds::label>Change Email</x-jds::label></x-jds::dropdown.item>
                        <x-jds::dropdown.item id="primary"><x-jds::label>Set as Primary</x-jds::label></x-jds::dropdown.item>
                        <x-jds::dropdown.item id="remove" variant="danger"><x-jds::label>Remove Email</x-jds::label></x-jds::dropdown.item>
                    </x-jds::dropdown.menu>
                </x-jds::dropdown.popover>
            </x-jds::dropdown>
        </x-jds::item-card.action>
    </x-jds::item-card>
</div>
