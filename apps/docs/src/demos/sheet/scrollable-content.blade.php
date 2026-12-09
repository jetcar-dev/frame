<x-jds::sheet>
    <x-jds::sheet.trigger>
        <x-jds::button variant="secondary">Terms &amp; Conditions</x-jds::button>
    </x-jds::sheet.trigger>
    <x-jds::sheet.backdrop>
        <x-jds::sheet.content style="margin-inline:auto; max-height:95dvh; max-width:420px">
            <x-jds::sheet.dialog>
                <x-jds::sheet.handle />
                <x-jds::sheet.close-trigger />
                <x-jds::sheet.header>
                    <x-jds::sheet.heading>Terms &amp; Conditions</x-jds::sheet.heading>
                </x-jds::sheet.header>
                <x-jds::sheet.body tabindex="0">
                    @for ($paragraph = 1; $paragraph <= 20; $paragraph++)
                        <p style="margin:0 0 12px; font-size:14px; line-height:20px; color:var(--jds-muted)">
                            Paragraph {{ $paragraph }}: Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam
                            pulvinar risus non risus hendrerit venenatis. Pellentesque sit amet hendrerit
                            risus, sed porttitor quam. Donec nec vestibulum libero.
                        </p>
                    @endfor
                </x-jds::sheet.body>
                <x-jds::sheet.footer>
                    <x-jds::sheet.close>
                        <x-jds::button variant="secondary">Decline</x-jds::button>
                    </x-jds::sheet.close>
                    <x-jds::sheet.close>
                        <x-jds::button variant="secondary">Accept</x-jds::button>
                    </x-jds::sheet.close>
                </x-jds::sheet.footer>
            </x-jds::sheet.dialog>
        </x-jds::sheet.content>
    </x-jds::sheet.backdrop>
</x-jds::sheet>
