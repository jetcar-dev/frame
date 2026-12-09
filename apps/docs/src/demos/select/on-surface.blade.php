<x-jds::surface style="width: min(100%, 20rem); box-sizing: border-box; padding: 1.5rem; border-radius: calc(var(--jds-radius) * 3);">
    <form id="state-form" style="display: flex; flex-direction: column; gap: 1rem; width: 100%;">
        <x-jds::select name="state" is-required full-width variant="secondary" placeholder="Select one">
            <x-jds::label>State</x-jds::label>
            <x-jds::select.trigger>
                <x-jds::select.value />
                <x-jds::select.indicator />
            </x-jds::select.trigger>
            <x-jds::field-error />
            <x-jds::select.popover>
                <x-jds::list-box>
                    <x-jds::list-box.item value="florida" text-value="Florida">
                        Florida
                        <x-jds::list-box.item-indicator />
                    </x-jds::list-box.item>
                    <x-jds::list-box.item value="delaware" text-value="Delaware">
                        Delaware
                        <x-jds::list-box.item-indicator />
                    </x-jds::list-box.item>
                    <x-jds::list-box.item value="california" text-value="California">
                        California
                        <x-jds::list-box.item-indicator />
                    </x-jds::list-box.item>
                    <x-jds::list-box.item value="texas" text-value="Texas">
                        Texas
                        <x-jds::list-box.item-indicator />
                    </x-jds::list-box.item>
                    <x-jds::list-box.item value="new-york" text-value="New York">
                        New York
                        <x-jds::list-box.item-indicator />
                    </x-jds::list-box.item>
                    <x-jds::list-box.item value="washington" text-value="Washington">
                        Washington
                        <x-jds::list-box.item-indicator />
                    </x-jds::list-box.item>
                </x-jds::list-box>
            </x-jds::select.popover>
        </x-jds::select>
        <x-jds::select name="country" is-required full-width variant="secondary" placeholder="Select a country">
            <x-jds::label>Country</x-jds::label>
            <x-jds::select.trigger>
                <x-jds::select.value />
                <x-jds::select.indicator />
            </x-jds::select.trigger>
            <x-jds::field-error />
            <x-jds::select.popover>
                <x-jds::list-box>
                    <x-jds::list-box.item value="usa" text-value="United States">
                        United States
                        <x-jds::list-box.item-indicator />
                    </x-jds::list-box.item>
                    <x-jds::list-box.item value="canada" text-value="Canada">
                        Canada
                        <x-jds::list-box.item-indicator />
                    </x-jds::list-box.item>
                    <x-jds::list-box.item value="mexico" text-value="Mexico">
                        Mexico
                        <x-jds::list-box.item-indicator />
                    </x-jds::list-box.item>
                    <x-jds::list-box.item value="uk" text-value="United Kingdom">
                        United Kingdom
                        <x-jds::list-box.item-indicator />
                    </x-jds::list-box.item>
                    <x-jds::list-box.item value="france" text-value="France">
                        France
                        <x-jds::list-box.item-indicator />
                    </x-jds::list-box.item>
                    <x-jds::list-box.item value="germany" text-value="Germany">
                        Germany
                        <x-jds::list-box.item-indicator />
                    </x-jds::list-box.item>
                </x-jds::list-box>
            </x-jds::select.popover>
        </x-jds::select>
        <x-jds::button type="submit">Submit</x-jds::button>
        <output id="state-result" hidden></output>
    </form>
</x-jds::surface>

<script>
    const form = document.getElementById('state-form');
    const result = document.getElementById('state-result');

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        const data = new FormData(form);
        result.textContent = 'Selected: ' + data.get('state') + ', ' + data.get('country');
        result.hidden = false;
    });
</script>
