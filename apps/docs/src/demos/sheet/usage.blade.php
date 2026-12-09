<x-jds::sheet>
    <x-jds::sheet.trigger>
        <x-jds::button variant="secondary">Open Sheet</x-jds::button>
    </x-jds::sheet.trigger>
    <x-jds::sheet.backdrop>
        <x-jds::sheet.content style="margin-inline:auto; max-height:95vh; max-width:420px">
            <x-jds::sheet.dialog>
                <x-jds::sheet.handle />
                <x-jds::sheet.close-trigger />
                <x-jds::sheet.header>
                    <x-jds::sheet.heading>Sheet Title</x-jds::sheet.heading>
                </x-jds::sheet.header>
                <x-jds::sheet.body>
                    <p style="margin:0; font-size:14px; line-height:20px; color:var(--jds-muted)">
                        This is a bottom sheet built with smooth drag-to-dismiss animations. Try dragging
                        the handle down to close, or use the close button.
                    </p>
                </x-jds::sheet.body>
                <x-jds::sheet.footer>
                    <x-jds::sheet.close>
                        <x-jds::button variant="secondary">Cancel</x-jds::button>
                    </x-jds::sheet.close>
                    <x-jds::sheet.close>
                        <x-jds::button variant="secondary">Confirm</x-jds::button>
                    </x-jds::sheet.close>
                </x-jds::sheet.footer>
            </x-jds::sheet.dialog>
        </x-jds::sheet.content>
    </x-jds::sheet.backdrop>
</x-jds::sheet>
