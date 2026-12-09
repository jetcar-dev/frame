<form id="animal-form-values" style="display: grid; gap: 1rem; width: min(100%, 16rem);">
    <x-jds::combo-box name="animal" is-required form-value="key" full-width>
        <x-jds::label>Animal</x-jds::label>
        <x-jds::combo-box.input-group>
            <x-jds::input placeholder="Select an animal..." />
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
        <x-jds::description>Submits the selected key</x-jds::description>
        <x-jds::field-error />
    </x-jds::combo-box>
    <x-jds::combo-box name="animal-text" is-required form-value="text" full-width>
        <x-jds::label>Animal (text)</x-jds::label>
        <x-jds::combo-box.input-group>
            <x-jds::input placeholder="Select an animal..." />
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
        <x-jds::description>Submits the selected text</x-jds::description>
        <x-jds::field-error />
    </x-jds::combo-box>
    <x-jds::button type="submit" style="justify-self: start;">Submit</x-jds::button>
    <output style="font-size: .875rem; color: var(--jds-muted);" hidden></output>
</form>

<script>
    document.getElementById('animal-form-values').addEventListener('submit', (event) => {
        event.preventDefault();
        const form = event.currentTarget;
        const data = new FormData(form);
        const result = form.querySelector('output');
        result.textContent = `Key: ${data.get('animal')}. Text: ${data.get('animal-text')}.`;
        result.hidden = false;
    });
</script>
