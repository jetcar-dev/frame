<x-jds::sheet :snap-points="['150px', '300px', '450px']">
    <x-jds::sheet.trigger>
        <x-jds::button variant="secondary">Custom Fade Index</x-jds::button>
    </x-jds::sheet.trigger>
    <x-jds::sheet.backdrop>
        <x-jds::sheet.content>
            <x-jds::sheet.dialog>
                <x-jds::sheet.handle />
                <x-jds::sheet.header>
                    <x-jds::sheet.heading>Backdrop fade</x-jds::sheet.heading>
                </x-jds::sheet.header>
                <x-jds::sheet.body>
                    <p style="margin:0; font-size:14px; line-height:20px; color:var(--jds-muted)">
                        The backdrop stays clear through the snap points and fades in only after the last
                        detent, as the sheet opens to its full height.
                    </p>
                </x-jds::sheet.body>
            </x-jds::sheet.dialog>
        </x-jds::sheet.content>
    </x-jds::sheet.backdrop>
</x-jds::sheet>
