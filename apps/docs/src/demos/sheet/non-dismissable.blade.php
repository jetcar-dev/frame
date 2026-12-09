<x-jds::sheet :is-dismissable="false">
    <x-jds::sheet.trigger>
        <x-jds::button variant="secondary">Important Action</x-jds::button>
    </x-jds::sheet.trigger>
    <x-jds::sheet.backdrop>
        <x-jds::sheet.content style="margin-inline:auto; max-width:420px">
            <x-jds::sheet.dialog>
                <x-jds::sheet.header>
                    <x-jds::sheet.heading>Confirm Action</x-jds::sheet.heading>
                </x-jds::sheet.header>
                <x-jds::sheet.body>
                    <p style="margin:0; font-size:14px; line-height:20px; color:var(--jds-muted)">
                        This sheet cannot be dismissed by clicking outside or dragging. You must use one of
                        the buttons below.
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
