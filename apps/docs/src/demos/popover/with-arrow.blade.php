<div style="display:flex; align-items:center; gap:16px">
    <x-jds::popover>
        <x-jds::button variant="secondary">With Arrow</x-jds::button>
        <x-jds::popover.content style="width:256px">
            <x-jds::popover.arrow />
            <x-jds::popover.dialog>
                <x-jds::popover.heading>Popover with Arrow</x-jds::popover.heading>
                <p style="margin:8px 0 0; color:var(--jds-muted)">The arrow shows which element triggered the popover.</p>
            </x-jds::popover.dialog>
        </x-jds::popover.content>
    </x-jds::popover>

    <x-jds::popover>
        <x-jds::button variant="tertiary" is-icon-only aria-label="More options"><svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="currentColor"><circle cx="3" cy="8" r="1"/><circle cx="8" cy="8" r="1"/><circle cx="13" cy="8" r="1"/></svg></x-jds::button>
        <x-jds::popover.content offset="10" style="width:256px">
            <x-jds::popover.arrow />
            <x-jds::popover.dialog>
                <x-jds::popover.heading>Popover with Arrow</x-jds::popover.heading>
                <p style="margin:8px 0 0; color:var(--jds-muted)">The arrow shows which element triggered the popover.</p>
            </x-jds::popover.dialog>
        </x-jds::popover.content>
    </x-jds::popover>
</div>
