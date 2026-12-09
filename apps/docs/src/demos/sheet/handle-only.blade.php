<x-jds::sheet>
    <x-jds::sheet.trigger>
        <x-jds::button variant="secondary">Handle Only</x-jds::button>
    </x-jds::sheet.trigger>
    <x-jds::sheet.backdrop>
        <x-jds::sheet.content style="margin-inline:auto; max-width:420px">
            <x-jds::sheet.dialog>
                <x-jds::sheet.handle />
                <x-jds::sheet.close-trigger />
                <x-jds::sheet.header>
                    <x-jds::sheet.heading>Swipe the sheet</x-jds::sheet.heading>
                </x-jds::sheet.header>
                <x-jds::sheet.body>
                    <p style="margin:0; font-size:14px; line-height:20px; color:var(--jds-muted)">
                        The handle is a visual grip. Swipe anywhere on the sheet until it is fully expanded.
                        After that, the body scrolls instead of moving the sheet.
                    </p>
                </x-jds::sheet.body>
                <x-jds::sheet.footer>
                    <x-jds::sheet.close>
                        <x-jds::button variant="secondary">Done</x-jds::button>
                    </x-jds::sheet.close>
                </x-jds::sheet.footer>
            </x-jds::sheet.dialog>
        </x-jds::sheet.content>
    </x-jds::sheet.backdrop>
</x-jds::sheet>
