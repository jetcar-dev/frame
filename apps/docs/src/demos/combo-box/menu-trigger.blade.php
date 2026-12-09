<div style="display: grid; gap: 2rem; width: min(100%, 16rem);">
    @foreach ([
        'focus' => ['Focus (default)', 'Popover opens when the input is focused'],
        'input' => ['Input', 'Popover opens when the user edits the input text'],
        'manual' => ['Manual', 'Popover only opens when the trigger button is pressed or arrow keys are used'],
    ] as $mode => [$heading, $description])
        <div style="display: grid; gap: .5rem;">
            <p style="margin: 0; font-size: .875rem; font-weight: 500; color: var(--jds-muted);">{{ $heading }}</p>
            <x-jds::combo-box :menu-trigger="$mode" full-width>
                <x-jds::label>Favorite Animal</x-jds::label>
                <x-jds::combo-box.input-group>
                    <x-jds::input placeholder="Search animals..." />
                    <x-jds::combo-box.trigger />
                </x-jds::combo-box.input-group>
                <x-jds::combo-box.popover>
                    <x-jds::list-box>
                        @foreach (['aardvark' => 'Aardvark', 'cat' => 'Cat', 'dog' => 'Dog', 'kangaroo' => 'Kangaroo', 'panda' => 'Panda', 'snake' => 'Snake'] as $key => $name)
                            <x-jds::list-box.item :value="$key" :text-value="$name">
                                {{ $name }}
                                <x-jds::list-box.item-indicator />
                            </x-jds::list-box.item>
                        @endforeach
                    </x-jds::list-box>
                </x-jds::combo-box.popover>
                <x-jds::description>{{ $description }}</x-jds::description>
            </x-jds::combo-box>
        </div>
    @endforeach
</div>
