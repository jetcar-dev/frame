<div style="display: grid; gap: 1rem; width: min(100%, 16rem);">
    <x-jds::text-field id="username" name="username" is-required>
        <x-jds::label>Username</x-jds::label>
        <x-jds::input placeholder="jane_doe" />
        <x-jds::description>Choose a unique username for your profile.</x-jds::description>
        <x-jds::field-error>Username must be at least 3 characters.</x-jds::field-error>
    </x-jds::text-field>

    <x-jds::text-field id="bio" name="bio" is-required>
        <x-jds::label>Bio</x-jds::label>
        <x-jds::textarea placeholder="Tell us about yourself..." />
        <x-jds::description>Minimum 20 characters (<span id="bio-count">0</span>/20).</x-jds::description>
        <x-jds::field-error>Bio must contain at least 20 characters.</x-jds::field-error>
    </x-jds::text-field>
</div>

<script>
    document.getElementById('username').addEventListener('input', (event) => {
        const input = event.currentTarget;
        input.setAttribute('aria-invalid', String(input.value.length > 0 && input.value.length < 3));
    });

    document.getElementById('bio').addEventListener('input', (event) => {
        const input = event.currentTarget;
        document.getElementById('bio-count').textContent = input.value.length;
        input.setAttribute('aria-invalid', String(input.value.length > 0 && input.value.length < 20));
    });
</script>
