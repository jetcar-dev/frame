<x-jds::drop-zone id="compact-file-list" multiple :max-size="10485760" style="width: min(100%, 30rem);">

    <x-jds::drop-zone.file-list :show-progress="false">
        <x-jds::drop-zone.file-item id="compact-file-list-logo" status="complete">
            <x-jds::drop-zone.file-format-icon format="SVG" color="green" />
            <x-jds::drop-zone.file-info>
                <x-jds::drop-zone.file-name>Logo dark.svg</x-jds::drop-zone.file-name>
                <x-jds::drop-zone.file-meta>24 KB | <x-jds::drop-zone.glyph name="success" style="width: .75rem; height: .75rem; color: var(--jds-success);" />100%</x-jds::drop-zone.file-meta>


            </x-jds::drop-zone.file-info>
            <x-jds::drop-zone.file-remove-trigger aria-label="Remove Logo dark.svg"><x-jds::drop-zone.glyph name="trash" /></x-jds::drop-zone.file-remove-trigger>
        </x-jds::drop-zone.file-item>
        <x-jds::drop-zone.file-item id="compact-file-list-notes" status="uploading">
            <x-jds::drop-zone.file-format-icon format="DOCX" color="blue" />
            <x-jds::drop-zone.file-info>
                <x-jds::drop-zone.file-name>Meeting notes.docx</x-jds::drop-zone.file-name>
                <x-jds::drop-zone.file-meta>350 KB | <x-jds::drop-zone.glyph name="upload" style="width: .75rem; height: .75rem;" />68%</x-jds::drop-zone.file-meta>


            </x-jds::drop-zone.file-info>
            <x-jds::drop-zone.file-remove-trigger aria-label="Remove Meeting notes.docx"><x-jds::drop-zone.glyph name="trash" /></x-jds::drop-zone.file-remove-trigger>
        </x-jds::drop-zone.file-item>
        <x-jds::drop-zone.file-item id="compact-file-list-recording" status="failed">
            <x-jds::drop-zone.file-format-icon format="MP4" color="purple" />
            <x-jds::drop-zone.file-info>
                <x-jds::drop-zone.file-name>Demo recording.mp4</x-jds::drop-zone.file-name>
                <x-jds::drop-zone.file-meta>5.0 MB<span data-drop-zone-state="compact" hidden></span></x-jds::drop-zone.file-meta>

                <x-jds::drop-zone.file-meta data-demo-error>Something went wrong, please retry</x-jds::drop-zone.file-meta><x-jds::button size="sm" variant="danger-soft" data-drop-zone-retry style="margin-top: .5rem; margin-left: -.25rem;">Try again</x-jds::button>
            </x-jds::drop-zone.file-info>
            <x-jds::drop-zone.file-remove-trigger aria-label="Remove Demo recording.mp4"><x-jds::drop-zone.glyph name="trash" /></x-jds::drop-zone.file-remove-trigger>
        </x-jds::drop-zone.file-item>
    </x-jds::drop-zone.file-list>
</x-jds::drop-zone>
<script>
    // Demo upload simulation. Replace this with your application's upload request.
    const uploadDemo = document.getElementById('compact-file-list');
    function simulateUpload(item) {
        item.status = 'uploading';
        const timer = setInterval(() => {
            if (!item.isConnected || item.hasAttribute('data-exiting')) { clearInterval(timer); return; }
            item.progress = Math.min(item.progress + 8, 100);
            if (item.progress === 100) { item.status = 'complete'; clearInterval(timer); }
        }, 350);
    }
    uploadDemo.onchange = () => uploadDemo.items.filter(item => item.file && !item.status).forEach(simulateUpload);
    uploadDemo.onretry = event => { event.detail.item.progress = 0; simulateUpload(event.detail.item); };
</script>
