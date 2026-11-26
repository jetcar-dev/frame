<x-jds::radio-group name="plan-disabled" default-value="pro" is-disabled>
    <x-jds::label>Subscription plan</x-jds::label>
    <x-jds::description>Plan changes are temporarily paused while we roll out updates.</x-jds::description>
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
