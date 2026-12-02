<form id="custom-animal" style="display: grid; gap: .75rem; width: min(100%, 18rem);">
    <x-jds::combo-box name="animal" allows-custom-value>
        <x-jds::label>Favorite Animal</x-jds::label>
        <x-jds::combo-box.input-group>
            <x-jds::input placeholder="Search or type an animal..." />
            <x-jds::combo-box.trigger />
        </x-jds::combo-box.input-group>
        <x-jds::description>You can type any animal name, even if it's not in the list</x-jds::description>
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
    <output></output>
</form>

<script>
    document.getElementById('custom-animal').addEventListener('submit', event => {
        event.preventDefault();
        const form = event.currentTarget;
        const values = Array.from(new FormData(form).values());
        form.querySelector('output').textContent = values.join(' · ') || 'No value';
    });
</script>
