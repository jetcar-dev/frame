<x-jds::surface style="width: min(100%, 20rem); padding: 1.5rem; border-radius: calc(var(--jds-radius) * 3);">
    <form id="surface-animal" style="display: grid; gap: 1rem;">
        <x-jds::combo-box variant="secondary" full-width name="animal" is-required>
            <x-jds::label>Favorite Animal</x-jds::label>
            <x-jds::combo-box.input-group>
                <x-jds::input placeholder="Search animals..." />
                <x-jds::combo-box.trigger />
            </x-jds::combo-box.input-group>
            <x-jds::field-error />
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
        <x-jds::button type="submit">Submit</x-jds::button>
        <output style="font-size: .875rem; color: var(--jds-muted);" hidden></output>
    </form>
</x-jds::surface>

<script>
    document.getElementById('surface-animal').addEventListener('submit', (event) => {
        event.preventDefault();
        const result = event.currentTarget.querySelector('output');
        result.textContent = 'Form submitted successfully!';
        result.hidden = false;
    });
</script>
