<div id="animal-validation" style="display: grid; gap: 2rem; width: min(100%, 16rem);">
    <form data-validation="native" style="display: grid; gap: 1rem; width: min(100%, 16rem);">
        <x-jds::combo-box name="animal" is-required validation-behavior="native" full-width>
            <x-jds::label>Animal (native)</x-jds::label>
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
            <x-jds::description>Blocks submission when the value is missing</x-jds::description>
            <x-jds::field-error />
        </x-jds::combo-box>
        <x-jds::button type="submit" style="justify-self: start;">Submit</x-jds::button>
        <output style="font-size: .875rem; color: var(--jds-muted);" hidden></output>
    </form>
    <form data-validation="aria" style="display: grid; gap: 1rem; width: min(100%, 16rem);">
        <x-jds::combo-box name="animal-aria" is-required validation-behavior="aria" full-width>
            <x-jds::label>Animal (ARIA)</x-jds::label>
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
            <x-jds::description>Shows errors in realtime and does not block submission</x-jds::description>
            <x-jds::field-error />
        </x-jds::combo-box>
        <x-jds::button type="submit" style="justify-self: start;">Submit</x-jds::button>
        <output style="font-size: .875rem; color: var(--jds-muted);" hidden></output>
    </form>
</div>

<script>
    document.getElementById('animal-validation').addEventListener('submit', (event) => {
        event.preventDefault();
        const form = event.target;
        const mode = form.dataset.validation === 'aria' ? 'ARIA' : 'native';
        const result = form.querySelector('output');
        result.textContent = `Submitted with ${mode} validation.`;
        result.hidden = false;
    });
</script>
