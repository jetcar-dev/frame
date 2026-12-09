<form id="verification-form" style="display: flex; flex-direction: column; gap: 1rem; width: min(100%, 280px);">
    <div style="display: flex; flex-direction: column; gap: .5rem;">
        <x-jds::label for="verification-code">Two-factor authentication</x-jds::label>
        <x-jds::description id="verification-description">Enter the 6-digit code from your authenticator app</x-jds::description>
        <x-jds::input-otp id="verification-code" max-length="6" name="code" aria-describedby="verification-description">
            <x-jds::input-otp.group>
                <x-jds::input-otp.slot :index="0" />
                <x-jds::input-otp.slot :index="1" />
                <x-jds::input-otp.slot :index="2" />
            </x-jds::input-otp.group>
            <x-jds::input-otp.separator />
            <x-jds::input-otp.group>
                <x-jds::input-otp.slot :index="3" />
                <x-jds::input-otp.slot :index="4" />
                <x-jds::input-otp.slot :index="5" />
            </x-jds::input-otp.group>
        </x-jds::input-otp>
        <x-jds::field-error id="verification-error" role="alert" hidden></x-jds::field-error>
    </div>
    <x-jds::button id="verification-submit" type="submit" is-disabled full-width loading-text="Verifying...">Verify</x-jds::button>
    <div style="display: flex; justify-content: center; align-items: center; gap: .25rem; font-size: .875rem;">
        <span style="color: var(--jds-muted);">Having trouble?</span>
        <x-jds::link href="#" style="text-decoration: underline;">Use backup code</x-jds::link>
    </div>
</form>

<script>
    const form = document.getElementById('verification-form');
    const input = document.getElementById('verification-code');
    const error = document.getElementById('verification-error');
    const submit = document.getElementById('verification-submit');

    function showError(message) {
        error.hidden = !message;
        error.textContent = message;
        input.setAttribute('aria-invalid', String(Boolean(message)));
        input.setAttribute('aria-describedby', message
            ? 'verification-description verification-error'
            : 'verification-description');
    }

    input.addEventListener('input', () => {
        showError('');
        submit.disabled = input.value.length < input.maxLength;
    });
    form.addEventListener('submit', event => {
        event.preventDefault();
        if (submit.disabled || submit.isPending) return;

        const code = new FormData(form).get('code');
        showError('');
        submit.isPending = true;
        setTimeout(() => {
            if (code === '123456') {
                form.reset();
                submit.disabled = true;
            } else if (input.value === code) {
                showError('Invalid code. Please try again.');
            }
            submit.isPending = false;
        }, 1500);
    });
</script>
