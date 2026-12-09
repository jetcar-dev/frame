<x-jds::surface style="width: min(100%, 256px); border-radius: calc(var(--jds-radius) * 3); box-shadow: var(--jds-surface-shadow);">
    <x-jds::list-box aria-label="Users" selection-mode="multiple">
        @foreach ([['1', 'Bob', 'bob@example.com', 'portrait-1.webp'], ['2', 'Fred', 'fred@example.com', 'portrait-2.webp'], ['3', 'Martha', 'martha@example.com', 'portrait-3.webp']] as [$key, $name, $email, $image])
            <x-jds::list-box.item :value="$key" :text-value="$name">
                <x-jds::avatar size="sm">
                    <x-jds::avatar.image :src="'/images/avatar/'.$image" :alt="$name" />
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
