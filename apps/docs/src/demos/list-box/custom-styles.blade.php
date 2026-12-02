<style>
    .assignee-list {
        width: min(100%, 14rem);
        border: var(--border-width) solid color-mix(in oklab, var(--border) 80%, transparent);
        border-radius: 12px;
        padding: 4px;
        background: var(--surface);
        box-shadow: 0 1px 2px rgb(0 0 0 / 5%);
    }
    .assignee-list .jds-list-box-item { border-radius: 8px; }
    .assignee-list [data-selected="true"] { background: color-mix(in oklab, var(--accent) 5%, transparent); }
    .assignee-list [data-focused="true"] { background: color-mix(in oklab, var(--accent) 10%, transparent); }
</style>

<x-jds::list-box aria-label="Assignee" class="assignee-list" selection-mode="single">
    @foreach ([['1', 'Bob', 'bob@heroui.com', 'blue.jpg'], ['2', 'Fred', 'fred@heroui.com', 'green.jpg']] as [$key, $name, $email, $image])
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
