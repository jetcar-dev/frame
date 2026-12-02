<x-jds::surface style="width: min(100%, 256px); border-radius: calc(var(--radius) * 3); box-shadow: var(--surface-shadow);">
    <x-jds::list-box aria-label="Users" selection-mode="multiple">
        @foreach ([['1', 'Bob', 'bob@heroui.com', 'blue.jpg'], ['2', 'Fred', 'fred@heroui.com', 'green.jpg'], ['3', 'Martha', 'martha@heroui.com', 'purple.jpg']] as [$key, $name, $email, $image])
            <x-jds::list-box.item :value="$key" :text-value="$name">
                <x-jds::avatar size="sm">
                    <x-jds::avatar.image :src="'https://heroui-assets.nyc3.cdn.digitaloceanspaces.com/avatars/'.$image" :alt="$name" />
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
</x-jds::surface>
