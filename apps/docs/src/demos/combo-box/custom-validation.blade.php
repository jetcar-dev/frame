<form id="validate-animal" novalidate style="display: grid; gap: 1rem; width: min(100%, 16rem);">
    <div style="display: grid; gap: .375rem;">
        <x-jds::combo-box id="validated-animal" name="animal" is-required full-width aria-describedby="animal-validation-error">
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
        </x-jds::combo-box>
        <x-jds::field-error id="animal-validation-error" aria-live="polite" hidden />
    </div>
    <x-jds::button type="submit" style="justify-self: start;">Submit</x-jds::button>
    <output style="font-size: .875rem; color: var(--jds-muted);" hidden></output>
</form>

<script>
    const form = document.getElementById('validate-animal');
    const animal = document.getElementById('validated-animal');
    const input = animal.querySelector('input:not([type="hidden"])');
    const error = document.getElementById('animal-validation-error');
    const result = form.querySelector('output');

    function validate() {
        let message = '';
        if (!animal.value) message = 'Please select an animal';
        else if (animal.value === 'snake') message = 'Snakes are not allowed';

        input.setCustomValidity(message);
        error.textContent = message;
        error.hidden = !message;
        if (message) input.setAttribute('aria-invalid', 'true');
        else input.removeAttribute('aria-invalid');
        return input.validity.valid;
    }

    animal.addEventListener('change', () => {
        if (!error.hidden) validate();
        result.hidden = true;
    });
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        if (!validate()) {
            input.focus();
            return;
        }
        result.textContent = 'Form submitted successfully!';
        result.hidden = false;
    });
</script>
