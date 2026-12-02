<x-jds::list-box aria-label="Users" data-custom="true" selection-mode="single" style="width: min(100%, 220px);">
    @foreach ([['1', 'Bob', 'bob@heroui.com', 'blue.jpg'], ['2', 'Fred', 'fred@heroui.com', 'green.jpg'], ['3', 'Martha', 'martha@heroui.com', 'purple.jpg']] as [$key, $name, $email, $image])
        <x-jds::list-box.item :value="$key" :text-value="$name" :data-custom="['1' => 'foo', '2' => 'bar', '3' => 'baz'][$key]">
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
