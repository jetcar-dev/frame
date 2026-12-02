<x-jds::dropdown>
    <x-jds::button aria-label="Menu" variant="secondary">Share</x-jds::button>
    <x-jds::dropdown.popover>
        <x-jds::dropdown.menu id="sharing-actions">
            <x-jds::dropdown.item id="copy-link">
                <x-jds::label>Copy Link</x-jds::label>
            </x-jds::dropdown.item>
            <x-jds::dropdown.item id="facebook">
                <x-jds::label>Facebook</x-jds::label>
            </x-jds::dropdown.item>
            <x-jds::dropdown.item id="twitter">
                <x-jds::label>X / Twitter</x-jds::label>
            </x-jds::dropdown.item>
            <x-jds::dropdown.submenu-trigger>
                <x-jds::dropdown.item id="share" text-value="Share">
                    <x-jds::label>Other</x-jds::label>
                    <x-jds::dropdown.submenu-indicator />
                </x-jds::dropdown.item>
                <x-jds::dropdown.popover>
                    <x-jds::dropdown.menu>
                        <x-jds::dropdown.item id="whatsapp">
                            <x-jds::label>WhatsApp</x-jds::label>
                        </x-jds::dropdown.item>
                        <x-jds::dropdown.item id="telegram">
                            <x-jds::label>Telegram</x-jds::label>
                        </x-jds::dropdown.item>
                        <x-jds::dropdown.item id="discord">
                            <x-jds::label>Discord</x-jds::label>
                        </x-jds::dropdown.item>
                        <x-jds::dropdown.submenu-trigger>
                            <x-jds::dropdown.item id="email">
                                <x-jds::label>Email</x-jds::label>
                                <x-jds::dropdown.submenu-indicator />
                            </x-jds::dropdown.item>
                            <x-jds::dropdown.popover>
                                <x-jds::dropdown.menu>
                                    <x-jds::dropdown.item id="work">
                                        <x-jds::label>Work email</x-jds::label>
                                    </x-jds::dropdown.item>
                                    <x-jds::dropdown.item id="personal">
                                        <x-jds::label>Personal email</x-jds::label>
                                    </x-jds::dropdown.item>
                                </x-jds::dropdown.menu>
                            </x-jds::dropdown.popover>
                        </x-jds::dropdown.submenu-trigger>
                    </x-jds::dropdown.menu>
                </x-jds::dropdown.popover>
            </x-jds::dropdown.submenu-trigger>
        </x-jds::dropdown.menu>
    </x-jds::dropdown.popover>
</x-jds::dropdown>

<script>
    document.getElementById('sharing-actions').addEventListener('action', (event) => {
        console.log(`Selected: ${event.detail.key}`);
    });
</script>
