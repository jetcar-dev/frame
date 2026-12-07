<form id="complete-code-form" style="display: flex; flex-direction: column; gap: .5rem; width: min(100%, 280px);">
    <x-jds::label for="complete-code">Verify account</x-jds::label>
    <x-jds::input-otp id="complete-code" max-length="6" name="code">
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
    <x-jds::button id="complete-code-submit" type="submit" is-disabled full-width
        loading-text="Verifying..." style="margin-top: .5rem;">Verify Code</x-jds::button>
</form>

<script>
    const form = document.getElementById('complete-code-form');
    const input = document.getElementById('complete-code');
    const submit = document.getElementById('complete-code-submit');

    input.addEventListener('input', () => {
        submit.disabled = input.value.length < input.maxLength;
    });
    input.addEventListener('jds:input-otp-complete', ({detail}) => {
        console.log('Code complete:', detail.value);
    });
    form.addEventListener('submit', event => {
        event.preventDefault();
        if (submit.disabled || submit.isPending) return;

        submit.isPending = true;
        setTimeout(() => {
            form.reset();
            submit.disabled = true;
            submit.isPending = false;
        }, 2000);
    });
</script>
