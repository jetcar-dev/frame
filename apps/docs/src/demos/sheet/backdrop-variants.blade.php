<div style="display:flex; flex-wrap:wrap; gap:16px">
    @foreach (['opaque', 'blur', 'transparent'] as $variant)
        <x-jds::sheet>
            <x-jds::sheet.trigger>
                <x-jds::button variant="secondary">{{ ucfirst($variant) }}</x-jds::button>
            </x-jds::sheet.trigger>
            <x-jds::sheet.backdrop :variant="$variant">
                <x-jds::sheet.content style="margin-inline:auto; max-height:95vh; max-width:420px">
                    <x-jds::sheet.dialog>
                        <x-jds::sheet.handle />
                        <x-jds::sheet.close-trigger />
                        <x-jds::sheet.header>
                            <x-jds::sheet.heading>Backdrop: {{ ucfirst($variant) }}</x-jds::sheet.heading>
                        </x-jds::sheet.header>
                        <x-jds::sheet.body>
                            <p style="margin:0; font-size:14px; line-height:20px; color:var(--jds-muted)">
                                This sheet uses the <code style="color:var(--jds-foreground)">{{ $variant }}</code> backdrop variant.
                            </p>
                        </x-jds::sheet.body>
                        <x-jds::sheet.footer>
                            <x-jds::sheet.close><x-jds::button full-width>Close</x-jds::button></x-jds::sheet.close>
                        </x-jds::sheet.footer>
                    </x-jds::sheet.dialog>
                </x-jds::sheet.content>
            </x-jds::sheet.backdrop>
        </x-jds::sheet>
    @endforeach
</div>
