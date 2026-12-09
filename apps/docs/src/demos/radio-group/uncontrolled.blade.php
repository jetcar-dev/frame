<div style="display: flex; flex-direction: column; gap: 1rem;">
    <x-jds::radio-group name="plan-uncontrolled" default-value="pro" id="plan-uncontrolled">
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
    </x-jds::radio-group>
    <p style="margin: 0; font-size: .875rem; line-height: 1.25rem; color: var(--jds-muted);">
        Last chosen plan: <span id="plan-uncontrolled-selection" style="font-weight: 500;">pro</span>
    </p>
</div>

<script>
    const group = document.getElementById('plan-uncontrolled');
    const selection = document.getElementById('plan-uncontrolled-selection');

    group.addEventListener('change', (event) => {
        selection.textContent = event.target.value;
    });
</script>
