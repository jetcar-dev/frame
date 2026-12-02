<x-jds::alert-dialog>
    <x-jds::button variant="danger">Delete Project</x-jds::button>
    <x-jds::alert-dialog.backdrop>
        <x-jds::alert-dialog.container>
            <x-jds::alert-dialog.dialog class="demo-alert-width">
                <x-jds::alert-dialog.close-trigger />
                <x-jds::alert-dialog.header>
                    <x-jds::alert-dialog.icon status="danger" />
                    <x-jds::alert-dialog.heading>Delete project permanently?</x-jds::alert-dialog.heading>
                </x-jds::alert-dialog.header>
                <x-jds::alert-dialog.body>
                    <p>This will permanently delete <strong>My Awesome Project</strong> and all of its data. This action cannot be undone.</p>
                </x-jds::alert-dialog.body>
                <x-jds::alert-dialog.footer>
                    <x-jds::button slot="close" variant="tertiary">Cancel</x-jds::button>
                    <x-jds::button slot="close" variant="danger">Delete Project</x-jds::button>
                </x-jds::alert-dialog.footer>
            </x-jds::alert-dialog.dialog>
        </x-jds::alert-dialog.container>
    </x-jds::alert-dialog.backdrop>
</x-jds::alert-dialog>

<style>
    @media (min-width: 40rem) {
        .demo-alert-width { max-width: 400px; }
    }
</style>
