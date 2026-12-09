<div style="display:grid;gap:.5rem;width:min(100%,28.25rem)">
    <x-jds::item-card title="SLMobbin's" description="0x9DC5...621a">
        <x-slot:icon aria-hidden="true" style="font-size:1.125rem">🏖️</x-slot:icon>
        <x-slot:action>
            <span style="display:flex;align-items:center;gap:.5rem">
                <span style="display:grid;text-align:end;font-variant-numeric:tabular-nums">
                    <strong style="font-size:.875rem;font-weight:500;line-height:1.25rem">$34.99</strong>
                    <span style="font-size:.75rem;line-height:1rem;color:var(--jds-muted)">0.021 ETH</span>
                </span>
                <x-jds::dropdown>
                    <x-jds::button size="sm" variant="ghost" is-icon-only aria-label="Wallet actions">
                        <x-jds::item-card.glyph name="ellipsis" />
                    </x-jds::button>
                    <x-jds::dropdown.popover placement="bottom end" style="min-width:12.5rem">
                        <x-jds::dropdown.menu aria-label="Wallet actions">
                            <x-jds::dropdown.section>
                                <x-jds::dropdown.item id="edit"><x-jds::label>Edit Wallet</x-jds::label></x-jds::dropdown.item>
                                <x-jds::dropdown.item id="send"><x-jds::label>Send</x-jds::label></x-jds::dropdown.item>
                                <x-jds::dropdown.item id="activity"><x-jds::label>View Activity</x-jds::label></x-jds::dropdown.item>
                                <x-jds::dropdown.item id="default"><x-jds::label>Set as Default</x-jds::label></x-jds::dropdown.item>
                                <x-jds::dropdown.item id="copy"><x-jds::label>Copy Address</x-jds::label></x-jds::dropdown.item>
                                <x-jds::dropdown.item id="qr"><x-jds::label>Address QR Code</x-jds::label></x-jds::dropdown.item>
                            </x-jds::dropdown.section>
                            <x-jds::separator />
                            <x-jds::dropdown.section>
                                <x-jds::dropdown.item id="remove" variant="danger"><x-jds::label>Remove Wallet</x-jds::label></x-jds::dropdown.item>
                                <x-jds::dropdown.item id="export"><x-jds::label>Export Wallet</x-jds::label></x-jds::dropdown.item>
                            </x-jds::dropdown.section>
                        </x-jds::dropdown.menu>
                    </x-jds::dropdown.popover>
                </x-jds::dropdown>
            </span>
        </x-slot:action>
    </x-jds::item-card>
</div>
