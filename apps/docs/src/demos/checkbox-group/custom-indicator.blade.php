<x-jds::checkbox-group name="features[]">
    <x-jds::label>Features</x-jds::label>
    <x-jds::description>Select the features you want</x-jds::description>

    @foreach ([
        ['notifications', 'Email notifications', 'Receive updates via email'],
        ['newsletter', 'Newsletter', 'Get weekly newsletters'],
    ] as [$value, $label, $description])
        <x-jds::checkbox :value="$value">
            <x-slot:content>
                <x-jds::checkbox.control>
                    <x-jds::checkbox.indicator>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </x-jds::checkbox.indicator>
                </x-jds::checkbox.control>
                {{ $label }}
            </x-slot:content>
            <x-slot:description>{{ $description }}</x-slot:description>
        </x-jds::checkbox>
    @endforeach
</x-jds::checkbox-group>
