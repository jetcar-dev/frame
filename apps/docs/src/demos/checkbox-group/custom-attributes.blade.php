<x-jds::checkbox-group name="interests[]" id="my-interests" data-custom="foo">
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
