<x-jds::drop-zone id="drop-multiple-files" label="Add multiple attachments" description="All formats welcome, 50 MB max per file." button-label="Choose Files" :max-size="52428800" multiple style="width: min(100%, 30rem);">
    <x-jds::drop-zone.area>
        <x-jds::drop-zone.icon />
        <x-jds::drop-zone.label>Add multiple attachments</x-jds::drop-zone.label>
        <x-jds::drop-zone.description>All formats welcome, 50 MB max per file.</x-jds::drop-zone.description>
        <x-jds::drop-zone.trigger>Choose Files</x-jds::drop-zone.trigger>
    </x-jds::drop-zone.area>
    <x-slot:file>
        <x-jds::drop-zone.file-item>
            <x-jds::drop-zone.file-format-icon />
            <x-jds::drop-zone.file-info><x-jds::drop-zone.file-name /><x-jds::drop-zone.file-meta /><x-jds::drop-zone.file-progress /></x-jds::drop-zone.file-info>
            <x-jds::drop-zone.file-remove-trigger />
        </x-jds::drop-zone.file-item>
    </x-slot:file>
</x-jds::drop-zone>
<script>
    // Preview only: simulate progress without sending files to a server.
    const dropZone = document.getElementById('drop-multiple-files');
    dropZone.onchange = () => dropZone.items.filter(item => !item.status).forEach(item => {
        item.status = 'uploading';
        const timer = setInterval(() => {
            if (!item.isConnected || item.hasAttribute('data-exiting')) return clearInterval(timer);
            item.progress = Math.min(item.progress + Math.floor(Math.random() * 12) + 3, 100);
            if (item.progress === 100) { item.status = 'complete'; clearInterval(timer); }
        }, 350);
    });
</script>
