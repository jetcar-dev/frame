<x-jds::sheet :snap-points="['148px', '355px']">
    <x-jds::sheet.trigger>
        <x-jds::button variant="secondary">Snap Points</x-jds::button>
    </x-jds::sheet.trigger>
    <x-jds::sheet.backdrop>
        <x-jds::sheet.content>
            <x-jds::sheet.dialog>
                <x-jds::sheet.handle />
                <x-jds::sheet.header>
                    <x-jds::sheet.heading>Snap Points</x-jds::sheet.heading>
                </x-jds::sheet.header>
                <x-jds::sheet.body>
                    <div style="display:flex; flex-direction:column; gap:16px">
                        <p style="margin:0; font-size:14px; line-height:20px; color:var(--jds-muted)">
                            This sheet opens at 148px and snaps again at 355px. Dragging past the last detent
                            reveals the full sheet, and the backdrop fades in after that point.
                        </p>
                        @for ($index = 1; $index <= 6; $index++)
                            <p style="margin:0; font-size:14px; line-height:20px; color:var(--jds-muted)">
                                {{ $index === 1 ? 'Swipe up to reveal more content and fade the backdrop in.' : 'More content at this level ('.$index.').' }}
                            </p>
                        @endfor
                    </div>
                </x-jds::sheet.body>
            </x-jds::sheet.dialog>
        </x-jds::sheet.content>
    </x-jds::sheet.backdrop>
</x-jds::sheet>
