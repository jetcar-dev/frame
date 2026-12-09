<form id="required-animal" style="display: grid; gap: 1rem; width: min(100%, 16rem);">
    <x-jds::combo-box name="animal" is-required full-width>
        <x-jds::label>Favorite Animal</x-jds::label>
        <x-jds::combo-box.input-group>
            <x-jds::input placeholder="Search animals..." />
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
        <x-jds::field-error />
    </x-jds::combo-box>
    <x-jds::button type="submit">Submit</x-jds::button>
    <output style="font-size: .875rem; color: var(--jds-muted);" hidden></output>
</form>

<script>
    document.getElementById('required-animal').addEventListener('submit', event => {
        event.preventDefault();
        const result = event.currentTarget.querySelector('output');
        result.textContent = 'Form submitted successfully!';
        result.hidden = false;
    });
</script>
