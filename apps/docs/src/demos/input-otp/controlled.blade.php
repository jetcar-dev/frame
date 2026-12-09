<form id="controlled-code-form" style="display: flex; flex-direction: column; gap: .5rem; width: min(100%, 280px);">
    <x-jds::label for="controlled-code">Verify account</x-jds::label>
    <x-jds::input-otp id="controlled-code" max-length="6" value="" aria-describedby="controlled-code-description">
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
    <x-jds::description id="controlled-code-description" aria-live="polite">
        <span id="controlled-code-value">Enter a 6-digit code</span>
        <button type="button" id="controlled-code-clear" hidden style="color: var(--jds-foreground); font: inherit; font-weight: 500; text-decoration: underline;">Clear</button>
    </x-jds::description>
</form>

<script>
    const form = document.getElementById('controlled-code-form');
    const input = document.getElementById('controlled-code');
    const output = document.getElementById('controlled-code-value');
    const clear = document.getElementById('controlled-code-clear');

    function showCode() {
        const code = input.value;
        output.textContent = code ? `Value: ${code} (${code.length}/${input.maxLength}) • ` : 'Enter a 6-digit code';
        clear.hidden = !code;
    }

    form.addEventListener('submit', event => event.preventDefault());
    input.addEventListener('input', showCode);
    clear.addEventListener('click', () => {
        form.reset();
        showCode();
        input.focus();
    });
</script>
