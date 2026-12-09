<x-jds::surface style="box-sizing: border-box; width: 100%; padding: 1.5rem; border-radius: calc(var(--jds-radius) * 3);">
    <x-jds::checkbox-group name="interests[]" variant="secondary">
        <x-jds::label>Select your interests</x-jds::label>
        <x-jds::description>Choose all that apply</x-jds::description>

        <x-jds::checkbox value="coding">
            Coding
            <x-slot:description>Love building software</x-slot:description>
        </x-jds::checkbox>
        <x-jds::checkbox value="design">
            Design
            <x-slot:description>Enjoy creating beautiful interfaces</x-slot:description>
        </x-jds::checkbox>
        <x-jds::checkbox value="writing">
            Writing
            <x-slot:description>Passionate about content creation</x-slot:description>
        </x-jds::checkbox>
    </x-jds::checkbox-group>
</x-jds::surface>
