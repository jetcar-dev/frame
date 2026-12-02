<x-jds::checkbox-group name="disabled-features[]" is-disabled>
    <x-jds::label>Features</x-jds::label>
    <x-jds::description>Feature selection is temporarily disabled</x-jds::description>

    <x-jds::checkbox value="feature1">
        Feature 1
        <x-slot:description>This feature is coming soon</x-slot:description>
    </x-jds::checkbox>
    <x-jds::checkbox value="feature2">
        Feature 2
        <x-slot:description>This feature is coming soon</x-slot:description>
    </x-jds::checkbox>
</x-jds::checkbox-group>
