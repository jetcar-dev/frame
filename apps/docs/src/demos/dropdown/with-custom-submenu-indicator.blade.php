{{-- Icons from Gravity UI Icons. Copyright (c) 2022 YANDEX LLC. MIT, see ../button-group/LICENSE. --}}
<x-jds::dropdown>
    <x-jds::button aria-label="Menu" variant="secondary">Share</x-jds::button>
    <x-jds::dropdown.popover>
        <x-jds::dropdown.menu id="custom-sharing-actions">
            <x-jds::dropdown.item id="copy-link">
                <x-jds::label>Copy Link</x-jds::label>
            </x-jds::dropdown.item>
            <x-jds::dropdown.item id="facebook">
                <x-jds::label>Facebook</x-jds::label>
            </x-jds::dropdown.item>
            <x-jds::dropdown.submenu-trigger>
                <x-jds::dropdown.item id="share" text-value="Share">
                    <x-jds::label>More options</x-jds::label>
                    <x-jds::dropdown.submenu-indicator><svg aria-hidden="true" style="color: var(--jds-muted);" xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M1.25 8A.75.75 0 0 1 2 7.25h10.19L9.47 4.53a.75.75 0 0 1 1.06-1.06l4 4a.75.75 0 0 1 0 1.06l-4 4a.75.75 0 1 1-1.06-1.06l2.72-2.72H2A.75.75 0 0 1 1.25 8" clip-rule="evenodd" /></svg></x-jds::dropdown.submenu-indicator>
                </x-jds::dropdown.item>
                <x-jds::dropdown.popover>
                    <x-jds::dropdown.menu>
                        <x-jds::dropdown.item id="whatsapp">
                            <x-jds::label>WhatsApp</x-jds::label>
                        </x-jds::dropdown.item>
                        <x-jds::dropdown.item id="telegram">
                            <x-jds::label>Telegram</x-jds::label>
                        </x-jds::dropdown.item>
                        <x-jds::dropdown.submenu-trigger>
                            <x-jds::dropdown.item id="email">
                                <x-jds::label>Email</x-jds::label>
                                <x-jds::dropdown.submenu-indicator><svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--jds-muted);"><path d="M9 18l6-6-6-6" /></svg></x-jds::dropdown.submenu-indicator>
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
                        <x-jds::dropdown.item id="discord">
                            <x-jds::label>Discord</x-jds::label>
                        </x-jds::dropdown.item>
                    </x-jds::dropdown.menu>
                </x-jds::dropdown.popover>
            </x-jds::dropdown.submenu-trigger>
            <x-jds::dropdown.submenu-trigger>
                <x-jds::dropdown.item id="other" text-value="Other">
                    <x-jds::label>Other (default indicator)</x-jds::label>
                    <x-jds::dropdown.submenu-indicator />
                </x-jds::dropdown.item>
                <x-jds::dropdown.popover>
                    <x-jds::dropdown.menu>
                        <x-jds::dropdown.item id="sms">
                            <x-jds::label>SMS</x-jds::label>
                        </x-jds::dropdown.item>
                    </x-jds::dropdown.menu>
                </x-jds::dropdown.popover>
            </x-jds::dropdown.submenu-trigger>
        </x-jds::dropdown.menu>
    </x-jds::dropdown.popover>
</x-jds::dropdown>

<script>
    document.getElementById('custom-sharing-actions').addEventListener('action', (event) => {
        console.log(`Selected: ${event.detail.key}`);
    });
</script>
