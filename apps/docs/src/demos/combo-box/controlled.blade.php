<div style="display: grid; gap: .5rem; width: min(100%, 16rem);">
    <x-jds::combo-box id="favorite-animal" default-value="cat">
        <x-jds::label>Animal (controlled)</x-jds::label>
        <x-jds::combo-box.input-group>
            <x-jds::input placeholder="Search animals..." />
            <x-jds::combo-box.trigger />
        </x-jds::combo-box.input-group>
        <x-jds::combo-box.popover>
            <x-jds::list-box>
                @foreach (['cat' => 'Cat', 'dog' => 'Dog', 'bird' => 'Bird', 'fish' => 'Fish', 'hamster' => 'Hamster'] as $key => $name)
                    <x-jds::list-box.item :value="$key" :text-value="$name">
                        {{ $name }}
                        <x-jds::list-box.item-indicator />
                    </x-jds::list-box.item>
                @endforeach
            </x-jds::list-box>
        </x-jds::combo-box.popover>
    </x-jds::combo-box>
    <output id="animal-result" style="font-size: .875rem; color: var(--jds-muted);">Selected: Cat</output>
</div>

<script>
    const combo = document.getElementById('favorite-animal');
    const result = document.getElementById('animal-result');

    combo.onchange = () => {
        result.textContent = 'Selected: ' + (combo.selectedOptions[0]?.text || 'None');
    };
</script>
