<div style="display: grid; gap: .5rem; width: min(100%, 16rem);">
    <x-jds::combo-box id="animal-query">
        <x-jds::label>Search (controlled input)</x-jds::label>
        <x-jds::combo-box.input-group>
            <x-jds::input placeholder="Type to search..." />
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
    </x-jds::combo-box>
    <output id="animal-query-result" style="font-size: .875rem; color: var(--jds-muted);">Input value: (empty)</output>
</div>

<script>
    const combo = document.getElementById('animal-query');
    const result = document.getElementById('animal-query-result');

    const showInput = () => { result.textContent = 'Input value: ' + (combo.inputValue || '(empty)'); };
    combo.addEventListener('filterchange', showInput);
    combo.addEventListener('change', () => queueMicrotask(showInput));
</script>
