{{-- Lock Open icon from Gravity UI Icons 2.23.1. See NOTICE. --}}
<x-jds::alert-dialog>
    <x-jds::button variant="secondary">Reset Password</x-jds::button>
    <x-jds::alert-dialog.backdrop>
        <x-jds::alert-dialog.container>
            <x-jds::alert-dialog.dialog class="demo-alert-width">
                <x-jds::alert-dialog.close-trigger />
                <x-jds::alert-dialog.header>
                    <x-jds::alert-dialog.icon status="warning">
                        <svg viewBox="0 0 16 16" width="20" height="20" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" d="M10.5 5a2.5 2.5 0 0 0-4.532-1.456c-.242.336-.66.559-1.052.428-.393-.131-.611-.56-.41-.922A4 4 0 0 1 12 5v1h.001a3 3 0 0 1 3 3v3a3 3 0 0 1-3 3H4a3 3 0 0 1-3-3V9a3 3 0 0 1 3-3h6.5zm.75 2.5H4A1.5 1.5 0 0 0 2.5 9v3A1.5 1.5 0 0 0 4 13.5h8a1.5 1.5 0 0 0 1.5-1.5V9A1.5 1.5 0 0 0 12 7.5zM8 8.75a.75.75 0 0 1 .75.75v2a.75.75 0 0 1-1.5 0v-2A.75.75 0 0 1 8 8.75" /></svg>
                    </x-jds::alert-dialog.icon>
                    <x-jds::alert-dialog.heading>Reset your password?</x-jds::alert-dialog.heading>
                </x-jds::alert-dialog.header>
                <x-jds::alert-dialog.body>
                    <p>We’ll email you a reset link. Follow it to create a new password and regain access to your account.</p>
                </x-jds::alert-dialog.body>
                <x-jds::alert-dialog.footer>
                    <x-jds::button slot="close" variant="tertiary">Cancel</x-jds::button>
                    <x-jds::button slot="close">Send Reset Link</x-jds::button>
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
