<form id="notification-form" style="display: flex; flex-direction: column; gap: 1rem; padding-inline: 1rem;">
    <x-jds::checkbox-group name="preferences[]" is-required>
        <x-jds::label>Preferences</x-jds::label>
        <x-jds::checkbox value="email">Email notifications</x-jds::checkbox>
        <x-jds::checkbox value="sms">SMS notifications</x-jds::checkbox>
        <x-jds::checkbox value="push">Push notifications</x-jds::checkbox>
        <x-jds::field-error>Please select at least one notification method.</x-jds::field-error>
    </x-jds::checkbox-group>

    <x-jds::button type="submit">Submit</x-jds::button>
    <output id="notification-result" hidden></output>
</form>

<style>
    #notification-form :is([data-slot="field-error"], output) {
        contain: inline-size;
        overflow-wrap: anywhere;
    }
</style>

<script>
    const form = document.getElementById('notification-form');
    const result = document.getElementById('notification-result');

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        result.textContent = 'Selected preferences: ' + new FormData(form).getAll('preferences[]').join(', ');
        result.hidden = false;
    });
</script>
