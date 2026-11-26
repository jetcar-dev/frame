<x-jds::text-field id="username" name="username" value="jr" is-invalid full-width style="max-width: 16rem;">
    <x-jds::label>Username</x-jds::label>
    <x-jds::input placeholder="Enter username" />
    <x-jds::description>Choose a username for your account.</x-jds::description>
    <x-jds::field-error>Username must be at least 3 characters</x-jds::field-error>
</x-jds::text-field>

<script>
    const username = document.getElementById('username');

    username.addEventListener('input', () => {
        const invalid = username.value.length > 0 && username.value.length < 3;

        username.setAttribute('aria-invalid', String(invalid));
    });
</script>
