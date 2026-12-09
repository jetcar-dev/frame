<x-jds::drop-zone id="drop-max-size-limit" :max-size="5242880" multiple style="width: min(100%, 26.25rem);">
    <x-jds::drop-zone.area>
        <x-jds::drop-zone.icon />
        <x-jds::drop-zone.label>Attach files (5 MB limit per file)</x-jds::drop-zone.label>
        <x-jds::drop-zone.description>Any file type accepted. Files over 5 MB will be rejected.</x-jds::drop-zone.description>
        <x-jds::drop-zone.trigger>Select Files</x-jds::drop-zone.trigger>
    </x-jds::drop-zone.area>
    <x-jds::drop-zone.file-list progress-label="none" :show-progress="false" new-files="last" hidden />
    <x-slot:file>
        <x-jds::drop-zone.file-item>
            <x-jds::drop-zone.file-format-icon />
            <x-jds::drop-zone.file-info><x-jds::drop-zone.file-name /><x-jds::drop-zone.file-meta /></x-jds::drop-zone.file-info>
            <x-jds::drop-zone.file-remove-trigger />
        </x-jds::drop-zone.file-item>
    </x-slot:file>
</x-jds::drop-zone>
<script>
    // This example only lists accepted files; it does not upload them.
    const dropZone = document.getElementById('drop-max-size-limit');
    dropZone.onchange = () => dropZone.items.forEach(item => { item.status = 'complete'; });
</script>
