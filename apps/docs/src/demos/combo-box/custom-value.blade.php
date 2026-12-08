<x-jds::combo-box style="width: min(100%, 16rem);">
    <x-jds::label>User</x-jds::label>
    <x-jds::combo-box.input-group>
        <x-jds::input placeholder="Search users..." />
        <x-jds::combo-box.trigger />
    </x-jds::combo-box.input-group>
    <x-jds::combo-box.popover>
        <x-jds::list-box>
            @foreach ([
                ['1', 'Bob', 'bob@example.com', 'portrait-1.webp'],
                ['2', 'Fred', 'fred@example.com', 'portrait-2.webp'],
                ['3', 'Martha', 'martha@example.com', 'portrait-3.webp'],
                ['4', 'John', 'john@example.com', 'portrait-5.webp'],
                ['5', 'Jane', 'jane@example.com', 'portrait-4.webp'],
            ] as [$key, $name, $email, $image])
                <x-jds::list-box.item :value="$key" :text-value="$name">
                    <x-jds::avatar size="sm" aria-hidden="true">
                        <x-jds::avatar.image :src="'/images/avatar/'.$image" alt="" />
                        <x-jds::avatar.fallback>{{ $name[0] }}</x-jds::avatar.fallback>
                    </x-jds::avatar>
                    <div style="display: flex; flex-direction: column;">
                        <x-jds::label>{{ $name }}</x-jds::label>
                        <x-jds::description>{{ $email }}</x-jds::description>
                    </div>
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
            @endforeach
        </x-jds::list-box>
    </x-jds::combo-box.popover>
</x-jds::combo-box>
