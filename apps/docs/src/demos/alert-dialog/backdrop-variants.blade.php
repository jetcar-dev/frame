@php
    $examples = [
        ['opaque', 'Opaque', 'The dark backdrop dims the page and draws attention to the confirmation.'],
        ['blur', 'Blur', 'The blurred backdrop softens the page while keeping its layout visible.'],
        ['transparent', 'Transparent', 'The page stays fully visible behind the dialog.'],
    ];
@endphp

<div style="display:flex; flex-wrap:wrap; gap:16px">
    @foreach ($examples as [$variant, $label, $description])
        <x-jds::alert-dialog>
            <x-jds::button variant="secondary">{{ $label }}</x-jds::button>
            <x-jds::alert-dialog.backdrop :variant="$variant">
                <x-jds::alert-dialog.container>
                    <x-jds::alert-dialog.dialog class="demo-alert-width">
                        <x-jds::alert-dialog.close-trigger />
                        <x-jds::alert-dialog.header>
                            <x-jds::alert-dialog.icon status="accent" />
                            <x-jds::alert-dialog.heading>Backdrop: {{ $label }}</x-jds::alert-dialog.heading>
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
