<form id="plan-validation" style="display: grid; gap: 1rem;">
    <x-jds::radio-group name="plan" is-required>
        <x-jds::label>Subscription plan</x-jds::label>
        <x-jds::radio value="starter">
            <x-jds::radio.content>
                <x-jds::radio.control>
                    <x-jds::radio.indicator />
                </x-jds::radio.control>
                Starter
            </x-jds::radio.content>
            <x-jds::description>For side projects and small teams</x-jds::description>
        </x-jds::radio>
        <x-jds::radio value="pro">
            <x-jds::radio.content>
                <x-jds::radio.control>
                    <x-jds::radio.indicator />
                </x-jds::radio.control>
                Pro
            </x-jds::radio.content>
            <x-jds::description>Advanced reporting and analytics</x-jds::description>
        </x-jds::radio>
        <x-jds::radio value="teams">
            <x-jds::radio.content>
                <x-jds::radio.control>
                    <x-jds::radio.indicator />
                </x-jds::radio.control>
                Teams
            </x-jds::radio.content>
            <x-jds::description>Share access with up to 10 teammates</x-jds::description>
        </x-jds::radio>
        <x-jds::field-error>Choose a subscription before continuing.</x-jds::field-error>
    </x-jds::radio-group>
    <x-jds::button type="submit" style="justify-self: start; margin-block-start: .5rem;">Submit</x-jds::button>
    <p id="plan-result" role="status" style="margin: 0; font-size: .875rem; line-height: 1.25rem; color: var(--jds-muted);" hidden></p>
</form>

<script>
    const form = document.getElementById('plan-validation');
    const result = document.getElementById('plan-result');

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        result.textContent = 'Your chosen plan is: ' + new FormData(form).get('plan');
        result.hidden = false;
    });
</script>
