<form id="validated-code-form" style="display: flex; flex-direction: column; gap: .5rem; width: min(100%, 280px);">
    <x-jds::label for="validated-code">Verify account</x-jds::label>
    <x-jds::description id="validated-hint">Hint: The code is 123456</x-jds::description>
    <x-jds::input-otp id="validated-code" max-length="6" name="code" aria-describedby="validated-hint">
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
    <x-jds::field-error id="validated-error" role="alert" hidden>Invalid code. Please try again.</x-jds::field-error>
    <x-jds::button id="validated-submit" type="submit" is-disabled>Submit</x-jds::button>
    <x-jds::description id="validated-status" role="status" hidden></x-jds::description>
</form>

<script>
    const form = document.getElementById('validated-code-form');
    const input = document.getElementById('validated-code');
    const submit = document.getElementById('validated-submit');
    const error = document.getElementById('validated-error');
    const status = document.getElementById('validated-status');

    function showError(invalid) {
        error.hidden = !invalid;
        input.setAttribute('aria-invalid', String(invalid));
        input.setAttribute('aria-describedby', invalid ? 'validated-hint validated-error' : 'validated-hint');
    }

    input.addEventListener('input', () => {
        showError(false);
        status.hidden = true;
        submit.disabled = input.value.length < input.maxLength;
    });
    form.addEventListener('submit', event => {
        event.preventDefault();
        const valid = new FormData(form).get('code') === '123456';
        showError(!valid);
        if (!valid) return;

        form.reset();
        submit.disabled = true;
        status.hidden = false;
        status.textContent = 'Code verified successfully!';
    });
</script>
