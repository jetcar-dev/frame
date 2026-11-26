<div style="display: grid; gap: 1rem;">
    <x-jds::switch>Label after</x-jds::switch>
    <x-jds::switch>
        <x-slot:content>
            <x-jds::label element-type="span">Label before</x-jds::label>
            <x-jds::switch.control>
                <x-jds::switch.thumb />
            </x-jds::switch.control>
        </x-slot:content>
    </x-jds::switch>
</div>
