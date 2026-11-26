<x-jds::surface style="width: 100%; padding: 1.5rem; border-radius: 1.5rem;">
    <x-jds::radio-group name="plan-on-surface" default-value="premium" variant="secondary">
        <x-jds::label>Plan selection</x-jds::label>
        <x-jds::description>Choose the plan that suits you best</x-jds::description>
        <x-jds::radio value="basic">
            <x-jds::radio.content>
                <x-jds::radio.control>
                    <x-jds::radio.indicator />
                </x-jds::radio.control>
                Basic Plan
            </x-jds::radio.content>
            <x-jds::description>Includes 100 messages per month</x-jds::description>
        </x-jds::radio>
        <x-jds::radio value="premium">
            <x-jds::radio.content>
                <x-jds::radio.control>
                    <x-jds::radio.indicator />
                </x-jds::radio.control>
                Premium Plan
            </x-jds::radio.content>
            <x-jds::description>Includes 200 messages per month</x-jds::description>
        </x-jds::radio>
        <x-jds::radio value="business">
            <x-jds::radio.content>
                <x-jds::radio.control>
                    <x-jds::radio.indicator />
                </x-jds::radio.control>
                Business Plan
            </x-jds::radio.content>
            <x-jds::description>Unlimited messages</x-jds::description>
        </x-jds::radio>
    </x-jds::radio-group>
</x-jds::surface>
