<div style="display: flex; flex-direction: column; gap: 2rem;">
    <section style="display: flex; flex-direction: column; gap: .5rem;">
        <p id="primary-plan-label" style="margin: 0; color: var(--jds-muted); font-size: .875rem; font-weight: 500; line-height: 1.25rem;">Primary variant</p>
        <x-jds::radio-group name="primary-plan" default-value="option1" variant="primary" aria-labelledby="primary-plan-label">
            <x-jds::radio value="option1">
                <x-jds::radio.content>
                    <x-jds::radio.control>
                        <x-jds::radio.indicator />
                    </x-jds::radio.control>
                    Option 1
                </x-jds::radio.content>
                <x-jds::description>Standard styling with default background</x-jds::description>
            </x-jds::radio>
            <x-jds::radio value="option2">
                <x-jds::radio.content>
                    <x-jds::radio.control>
                        <x-jds::radio.indicator />
                    </x-jds::radio.control>
                    Option 2
                </x-jds::radio.content>
                <x-jds::description>Another option with primary styling</x-jds::description>
            </x-jds::radio>
        </x-jds::radio-group>
    </section>
    <section style="display: flex; flex-direction: column; gap: .5rem;">
        <p id="secondary-plan-label" style="margin: 0; color: var(--jds-muted); font-size: .875rem; font-weight: 500; line-height: 1.25rem;">Secondary variant</p>
        <x-jds::radio-group name="secondary-plan" default-value="option1" variant="secondary" aria-labelledby="secondary-plan-label">
            <x-jds::radio value="option1">
                <x-jds::radio.content>
                    <x-jds::radio.control>
                        <x-jds::radio.indicator />
                    </x-jds::radio.control>
                    Option 1
                </x-jds::radio.content>
                <x-jds::description>Lower emphasis variant for use in surfaces</x-jds::description>
            </x-jds::radio>
            <x-jds::radio value="option2">
                <x-jds::radio.content>
                    <x-jds::radio.control>
                        <x-jds::radio.indicator />
                    </x-jds::radio.control>
                    Option 2
                </x-jds::radio.content>
                <x-jds::description>Another option with secondary styling</x-jds::description>
            </x-jds::radio>
        </x-jds::radio-group>
    </section>
</div>
