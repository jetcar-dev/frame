<div style="display: grid; gap: .5rem; width: min(100%, 15.75rem);">
    <h3 style="margin: 0 0 .5rem; font-size: .875rem;">Font Family</h3>
<x-jds::cell-select id="heading-font" name="heading-font" default-value="inter" variant="default" style="width: min(100%, 15.75rem);">
    <x-jds::cell-select.trigger>
        <x-jds::cell-select.label>Heading</x-jds::cell-select.label>
        <x-jds::cell-select.value></x-jds::cell-select.value>
        <x-jds::cell-select.indicator><span data-font-preview aria-hidden="true">Ag</span></x-jds::cell-select.indicator>
    </x-jds::cell-select.trigger>
    <x-jds::cell-select.popover>
        <x-jds::list-box>
            <x-jds::list-box.item value="inter" text-value="Inter">
                Inter
                <x-jds::list-box.item-indicator />
            </x-jds::list-box.item>
            <x-jds::list-box.item value="roboto" text-value="Roboto">
                Roboto
                <x-jds::list-box.item-indicator />
            </x-jds::list-box.item>
            <x-jds::list-box.item value="system" text-value="System">
                System
                <x-jds::list-box.item-indicator />
            </x-jds::list-box.item>
            <x-jds::list-box.item value="georgia" text-value="Georgia">
                Georgia
                <x-jds::list-box.item-indicator />
            </x-jds::list-box.item>
        </x-jds::list-box>
    </x-jds::cell-select.popover>
</x-jds::cell-select>
<x-jds::cell-select id="body-font" name="body-font" default-value="inter" variant="secondary" style="width: min(100%, 15.75rem);">
    <x-jds::cell-select.trigger>
        <x-jds::cell-select.label>Body</x-jds::cell-select.label>
        <x-jds::cell-select.value></x-jds::cell-select.value>
        <x-jds::cell-select.indicator><span data-font-preview aria-hidden="true">Ag</span></x-jds::cell-select.indicator>
    </x-jds::cell-select.trigger>
    <x-jds::cell-select.popover>
        <x-jds::list-box>
            <x-jds::list-box.item value="inter" text-value="Inter">
                Inter
                <x-jds::list-box.item-indicator />
            </x-jds::list-box.item>
            <x-jds::list-box.item value="roboto" text-value="Roboto">
                Roboto
                <x-jds::list-box.item-indicator />
            </x-jds::list-box.item>
            <x-jds::list-box.item value="system" text-value="System">
                System
                <x-jds::list-box.item-indicator />
            </x-jds::list-box.item>
            <x-jds::list-box.item value="georgia" text-value="Georgia">
                Georgia
                <x-jds::list-box.item-indicator />
            </x-jds::list-box.item>
        </x-jds::list-box>
    </x-jds::cell-select.popover>
</x-jds::cell-select>
</div>

<script>
    const fonts = {
        inter: 'Inter, sans-serif',
        roboto: 'Roboto, sans-serif',
        system: 'system-ui',
        georgia: 'Georgia, serif',
    };

    for (const id of ['heading-font', 'body-font']) {
        const select = document.getElementById(id);
        select.onchange = () => {
            select.querySelector('[data-font-preview]').style.fontFamily = fonts[select.value];
        };
        select.onchange();
    }
</script>
