<x-jds::combo-box style="width: min(100%, 16rem);">
    <x-jds::label>Country</x-jds::label>
    <x-jds::combo-box.input-group>
        <x-jds::input placeholder="Search countries..." />
        <x-jds::combo-box.trigger />
    </x-jds::combo-box.input-group>
    <x-jds::combo-box.popover>
        <x-jds::list-box>
            <x-jds::list-box.section>
                <x-jds::list-box.section-header>North America</x-jds::list-box.section-header>
                <x-jds::list-box.item value="usa" text-value="United States">
                    United States
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
                <x-jds::list-box.item value="canada" text-value="Canada">
                    Canada
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
                <x-jds::list-box.item value="mexico" text-value="Mexico">
                    Mexico
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
            </x-jds::list-box.section>
            <x-jds::separator />
            <x-jds::list-box.section>
                <x-jds::list-box.section-header>Europe</x-jds::list-box.section-header>
                <x-jds::list-box.item value="uk" text-value="United Kingdom">
                    United Kingdom
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
                <x-jds::list-box.item value="france" text-value="France">
                    France
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
                <x-jds::list-box.item value="germany" text-value="Germany">
                    Germany
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
                <x-jds::list-box.item value="spain" text-value="Spain">
                    Spain
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
                <x-jds::list-box.item value="italy" text-value="Italy">
                    Italy
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
            </x-jds::list-box.section>
            <x-jds::separator />
            <x-jds::list-box.section>
                <x-jds::list-box.section-header>Asia</x-jds::list-box.section-header>
                <x-jds::list-box.item value="japan" text-value="Japan">
                    Japan
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
                <x-jds::list-box.item value="china" text-value="China">
                    China
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
                <x-jds::list-box.item value="india" text-value="India">
                    India
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
                <x-jds::list-box.item value="south-korea" text-value="South Korea">
                    South Korea
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
            </x-jds::list-box.section>
        </x-jds::list-box>
    </x-jds::combo-box.popover>
</x-jds::combo-box>
