<x-jds::sheet :snap-points="['148px', '355px']">
    <x-jds::sheet.trigger>
        <x-jds::button variant="secondary">Sequential Snap Points</x-jds::button>
    </x-jds::sheet.trigger>
    <x-jds::sheet.backdrop>
        <x-jds::sheet.content>
            <x-jds::sheet.dialog>
                <x-jds::sheet.handle />
                <x-jds::sheet.header>
                    <x-jds::sheet.heading>Snap points</x-jds::sheet.heading>
                </x-jds::sheet.header>
                <x-jds::sheet.body>
                    <p style="margin:0; font-size:14px; line-height:20px; color:var(--jds-muted)">
                        A swipe can move across several detents. Full height is the end of the gesture, so
                        it is not listed as its own snap point.
                    </p>
                </x-jds::sheet.body>
            </x-jds::sheet.dialog>
        </x-jds::sheet.content>
    </x-jds::sheet.backdrop>
</x-jds::sheet>
