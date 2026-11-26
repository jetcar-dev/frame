<div style="display: flex; flex-direction: column; gap: 1rem;">
    <p id="horizontal-plan-label" class="jds-label" style="margin: 0;">Subscription plan</p>
    <x-jds::radio-group name="plan-orientation" default-value="pro" orientation="horizontal" aria-labelledby="horizontal-plan-label">
        <x-jds::radio value="starter">
            <x-jds::radio.content>
                <x-jds::radio.control>
                    <x-jds::radio.indicator />
                </x-jds::radio.control>
                Starter
            </x-jds::radio.content>
            <x-jds::description>For side projects</x-jds::description>
        </x-jds::radio>
        <x-jds::radio value="pro">
            <x-jds::radio.content>
                <x-jds::radio.control>
                    <x-jds::radio.indicator />
                </x-jds::radio.control>
                Pro
            </x-jds::radio.content>
            <x-jds::description>Advanced reporting</x-jds::description>
        </x-jds::radio>
        <x-jds::radio value="teams">
            <x-jds::radio.content>
                <x-jds::radio.control>
                    <x-jds::radio.indicator />
                </x-jds::radio.control>
                Teams
            </x-jds::radio.content>
            <x-jds::description>Up to 10 teammates</x-jds::description>
        </x-jds::radio>
    </x-jds::radio-group>
</div>
