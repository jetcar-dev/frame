@php
    $examples = [
        ['auto', 'Auto', 'Auto Placement', 'Displays at the bottom on small screens and in the center on larger screens.'],
        ['top', 'Top', 'Top Position', 'Displays at the top of the viewport.'],
        ['center', 'Center', 'Center Position', 'Displays in the center of the viewport.'],
        ['bottom', 'Bottom', 'Bottom Position', 'Displays at the bottom of the viewport.'],
    ];
@endphp

<div style="display:flex; flex-wrap:wrap; gap:16px">
    @foreach ($examples as [$placement, $label, $heading, $description])
        <x-jds::alert-dialog>
            <x-jds::button variant="secondary">{{ $label }}</x-jds::button>
            <x-jds::alert-dialog.backdrop>
                <x-jds::alert-dialog.container :placement="$placement">
                    <x-jds::alert-dialog.dialog class="demo-alert-width">
                        <x-jds::alert-dialog.close-trigger />
                        <x-jds::alert-dialog.header>
                            <x-jds::alert-dialog.icon status="accent" />
                            <x-jds::alert-dialog.heading>{{ $heading }}</x-jds::alert-dialog.heading>
                        </x-jds::alert-dialog.header>
                        <x-jds::alert-dialog.body>
                            <p>{{ $description }}</p>
                        </x-jds::alert-dialog.body>
                        <x-jds::alert-dialog.footer>
                            <x-jds::button slot="close" variant="tertiary">Cancel</x-jds::button>
                            <x-jds::button slot="close">Confirm</x-jds::button>
                        </x-jds::alert-dialog.footer>
                    </x-jds::alert-dialog.dialog>
                </x-jds::alert-dialog.container>
            </x-jds::alert-dialog.backdrop>
        </x-jds::alert-dialog>
    @endforeach
</div>

<style>
    @media (min-width: 40rem) {
        .demo-alert-width { max-width: 400px; }
    }
</style>
