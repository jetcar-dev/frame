@php
    $examples = [
        ['accent', 'Sign Out', 'Sign out of your account?', 'You’ll need to sign in again to access your account. Any unsaved changes will be lost.', 'Stay Signed In', 'Sign Out'],
        ['success', 'Complete Task', 'Complete this task?', 'The task will move to your completed list and all team members will be notified.', 'Not Yet', 'Mark Complete'],
        ['warning', 'Discard Changes', 'Discard unsaved changes?', 'Your unsaved changes will be permanently lost. Are you sure you want to discard them?', 'Keep Editing', 'Discard'],
        ['danger', 'Delete Account', 'Delete your account?', 'This permanently deletes your account and removes all your data from our servers.', 'Cancel', 'Delete Account'],
    ];
@endphp

<div style="display:flex; flex-wrap:wrap; gap:16px">
    @foreach ($examples as [$status, $trigger, $heading, $description, $cancel, $confirm])
        <x-jds::alert-dialog>
            <x-jds::button class="demo-alert-status" style="--demo-alert-bg:var(--{{ $status }}-soft); --demo-alert-fg:var(--{{ $status }}-soft-foreground)">
                {{ $trigger }}
            </x-jds::button>
            <x-jds::alert-dialog.backdrop>
                <x-jds::alert-dialog.container>
                    <x-jds::alert-dialog.dialog class="demo-alert-width">
                        <x-jds::alert-dialog.close-trigger />
                        <x-jds::alert-dialog.header>
                            <x-jds::alert-dialog.icon :status="$status" />
                            <x-jds::alert-dialog.heading>{{ $heading }}</x-jds::alert-dialog.heading>
                        </x-jds::alert-dialog.header>
                        <x-jds::alert-dialog.body><p>{{ $description }}</p></x-jds::alert-dialog.body>
                        <x-jds::alert-dialog.footer>
                            <x-jds::button slot="close" variant="tertiary">{{ $cancel }}</x-jds::button>
                            <x-jds::button slot="close" :variant="$status === 'danger' ? 'danger' : 'primary'">{{ $confirm }}</x-jds::button>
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
    .demo-alert-status {
        --jds-button-bg: var(--demo-alert-bg);
        --jds-button-bg-hover: var(--demo-alert-bg);
        --jds-button-fg: var(--demo-alert-fg);
    }
</style>
