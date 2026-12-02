<x-jds::combo-box style="width: min(100%, 16rem);">
    <x-jds::label>User</x-jds::label>
    <x-jds::combo-box.input-group>
        <x-jds::input placeholder="Search users..." />
        <x-jds::combo-box.trigger />
    </x-jds::combo-box.input-group>
    <x-jds::combo-box.popover>
        <x-jds::list-box>
            @foreach ([
                ['1', 'Bob', 'bob@heroui.com', 'blue.jpg'],
                ['2', 'Fred', 'fred@heroui.com', 'green.jpg'],
                ['3', 'Martha', 'martha@heroui.com', 'purple.jpg'],
                ['4', 'John', 'john@heroui.com', 'red.jpg'],
                ['5', 'Jane', 'jane@heroui.com', 'orange.jpg'],
            ] as [$key, $name, $email, $image])
                <x-jds::list-box.item :value="$key" :text-value="$name">
                    <x-jds::avatar size="sm" aria-hidden="true">
                        <x-jds::avatar.image :src="'https://heroui-assets.nyc3.cdn.digitaloceanspaces.com/avatars/'.$image" alt="" />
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
