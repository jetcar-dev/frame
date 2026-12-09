<div style="display:flex; flex-wrap:wrap; gap:16px">
    @foreach (['bottom', 'top', 'left', 'right'] as $placement)
        @php($side = in_array($placement, ['left', 'right'], true))
        <x-jds::sheet :placement="$placement" is-detached>
            <x-jds::sheet.trigger>
                <x-jds::button variant="secondary">{{ ucfirst($placement) }}</x-jds::button>
            </x-jds::sheet.trigger>
            <x-jds::sheet.backdrop>
                <x-jds::sheet.content :style="$side ? 'width:min(310px, calc(100% - 1rem))' : 'margin-inline:auto; max-width:420px'">
                    <x-jds::sheet.dialog>
                        @if ($placement === 'bottom')
                            <x-jds::sheet.handle />
                        @endif
                        <x-jds::sheet.body style="display:flex; flex-direction:column; gap:16px; padding-block:20px">
                            <x-jds::sheet.heading>Detached {{ $placement }}</x-jds::sheet.heading>
                            <p style="margin:0; font-size:14px; line-height:20px; color:var(--jds-muted)">
                                The sheet floats away from the viewport edge with rounded corners on all sides.
                            </p>
                        </x-jds::sheet.body>
                        @if ($placement === 'top')
                            <x-jds::sheet.handle />
                        @endif
                    </x-jds::sheet.dialog>
                </x-jds::sheet.content>
            </x-jds::sheet.backdrop>
        </x-jds::sheet>
    @endforeach
</div>
