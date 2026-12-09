<x-jds::meter
    value="68"
    color="warning"
    aria-label="Storage used"
    style="max-width: 16rem; --meter-radius: 9999px;"
>
    <x-jds::label>Storage used</x-jds::label>
    <x-jds::meter.output style="color: var(--jds-muted);" />
    <x-jds::meter.track>
        <x-jds::meter.fill />
    </x-jds::meter.track>
</x-jds::meter>
