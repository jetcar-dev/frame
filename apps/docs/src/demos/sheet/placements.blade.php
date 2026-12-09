<div style="display:flex; flex-wrap:wrap; gap:16px">
    @foreach (['bottom', 'top', 'left', 'right'] as $placement)
        <x-jds::sheet :placement="$placement">
            <x-jds::sheet.trigger>
                <x-jds::button variant="secondary">{{ ucfirst($placement) }}</x-jds::button>
            </x-jds::sheet.trigger>
            <x-jds::sheet.backdrop variant="blur">
                <x-jds::sheet.content :style="in_array($placement, ['left', 'right'], true) ? 'width:min(400px, 96vw)' : ''">
                    <x-jds::sheet.dialog>
                        <x-jds::sheet.close-trigger />
                        @if ($placement === 'bottom')
                            <x-jds::sheet.handle />
                        @endif
                        <x-jds::sheet.header>
                            <x-jds::sheet.heading>{{ ucfirst($placement) }} Sheet</x-jds::sheet.heading>
                        </x-jds::sheet.header>
                        <x-jds::sheet.body>
                            <p style="margin:0; font-size:14px; line-height:20px; color:var(--jds-muted)">
                                This sheet slides in from the <strong>{{ $placement }}</strong> edge of the screen with a smooth spring-like animation.
                            </p>
                        </x-jds::sheet.body>
                        <x-jds::sheet.footer>
                            <x-jds::sheet.close><x-jds::button variant="secondary">Cancel</x-jds::button></x-jds::sheet.close>
                            <x-jds::sheet.close><x-jds::button variant="secondary">Done</x-jds::button></x-jds::sheet.close>
                        </x-jds::sheet.footer>
                        @if ($placement === 'top')
                            <x-jds::sheet.handle />
                        @endif
                    </x-jds::sheet.dialog>
                </x-jds::sheet.content>
            </x-jds::sheet.backdrop>
        </x-jds::sheet>
    @endforeach
</div>
