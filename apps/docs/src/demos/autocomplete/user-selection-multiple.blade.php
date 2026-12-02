<x-jds::autocomplete style="width:min(100%, 256px)" selection-mode="multiple" placeholder="Select users" id="user-picker-multiple">
    <x-jds::label>Users</x-jds::label>
    <x-jds::autocomplete.trigger>
        <x-jds::autocomplete.value>
            <span style="display:inline-flex; align-items:center; gap:8px" data-user-preview>
                <img alt="" width="16" height="16" style="border-radius:50%" data-user-image hidden />
                <span data-select-text></span>
            </span>
        </x-jds::autocomplete.value>
        <x-slot:clear><x-jds::autocomplete.clear-button /></x-slot:clear>
        <x-jds::autocomplete.indicator />
    </x-jds::autocomplete.trigger>
    <x-jds::autocomplete.popover>
        <x-jds::autocomplete.filter>
            <x-jds::search-field variant="secondary">
                <x-jds::search-field.group>
                    <x-jds::search-field.search-icon />
                    <x-jds::search-field.input aria-label="Search users" placeholder="Search users..." />
                    <x-jds::search-field.clear-button />
                </x-jds::search-field.group>
            </x-jds::search-field>
            <x-jds::list-box>
                @foreach ([
                    ['1', 'Bob', 'blue'], ['2', 'Fred', 'green'], ['3', 'Martha', 'purple'],
                    ['4', 'John', 'red'], ['5', 'Jane', 'orange'],
                ] as [$value, $name, $color])
                    <x-jds::list-box.item :value="$value" :text-value="$name">
                        <x-jds::avatar size="sm">
                            <x-jds::avatar.image :src="'https://heroui-assets.nyc3.cdn.digitaloceanspaces.com/avatars/'.$color.'.jpg'" :alt="$name" />
                            <x-jds::avatar.fallback>{{ $name[0] }}</x-jds::avatar.fallback>
                        </x-jds::avatar>
                        <div style="display:flex; flex-direction:column">
                            <x-jds::label>{{ $name }}</x-jds::label>
                            <x-jds::description>{{ strtolower($name) }}@heroui.com</x-jds::description>
                        </div>
                        <x-jds::list-box.item-indicator />
                    </x-jds::list-box.item>
                @endforeach
            </x-jds::list-box>
            <x-jds::autocomplete.empty-state>No results found</x-jds::autocomplete.empty-state>
        </x-jds::autocomplete.filter>
    </x-jds::autocomplete.popover>
</x-jds::autocomplete>


<script>
    const picker = document.getElementById('user-picker-multiple');
    picker.addEventListener('change', () => {
        const selected = picker.querySelector('select').selectedOptions;
        const previews = picker.querySelectorAll('[data-jds-select-value-content] [data-user-preview]');
        previews.forEach((preview, index) => {
            const key = selected[index]?.value;
            const option = [...picker.querySelectorAll('[role="option"]')].find(item => item.dataset.key === key);
            const image = option?.querySelector('img');
            if (image) {
                const avatar = preview.querySelector('[data-user-image]');
                avatar.src = image.src;
                avatar.hidden = false;
            }
        });
    });
</script>
