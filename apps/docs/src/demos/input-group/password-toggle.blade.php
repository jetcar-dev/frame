<x-jds::text-field name="password" style="width: min(100%, 17.5rem);">
    <x-jds::label>Password</x-jds::label>
    <x-jds::input-group>
        <x-jds::input-group.input id="password" type="password" placeholder="Enter password" />
        <x-jds::input-group.suffix style="padding-inline-end: 0;">
            <x-jds::button id="password-toggle" size="sm" is-icon-only aria-label="Show password" aria-controls="password" variant="ghost">
                <span id="show-password-icon" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="m2.5 2.5 11 11M5.2 4.4a7.3 7.3 0 0 1 2.8-.65c4 0 6.6 4.25 6.6 4.25a12 12 0 0 1-2.25 2.5M3.65 5.5A12 12 0 0 0 1.4 8S4 12.25 8 12.25a7.3 7.3 0 0 0 2.8-.65"/></svg>
                </span>
                <span id="hide-password-icon" aria-hidden="true" hidden>
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M1.4 8S4 3.75 8 3.75 14.6 8 14.6 8 12 12.25 8 12.25 1.4 8 1.4 8Z"/><circle cx="8" cy="8" r="1.75"/></svg>
                </span>
            </x-jds::button>
        </x-jds::input-group.suffix>
    </x-jds::input-group>
</x-jds::text-field>

<script>
    const password = document.getElementById('password');
    const toggle = document.getElementById('password-toggle');

    toggle.addEventListener('click', () => {
        const showPassword = password.type === 'password';

        password.type = showPassword ? 'text' : 'password';
        toggle.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');
        document.getElementById('show-password-icon').hidden = showPassword;
        document.getElementById('hide-password-icon').hidden = !showPassword;
    });
</script>
