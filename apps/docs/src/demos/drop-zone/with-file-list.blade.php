<x-jds::drop-zone id="with-file-list" multiple :max-size="10485760" style="width: min(100%, 30rem);">
    <x-jds::drop-zone.area><x-jds::drop-zone.icon /><x-jds::drop-zone.label>Upload project assets</x-jds::drop-zone.label><x-jds::drop-zone.description>Documents, images, or videos up to 10 MB each.</x-jds::drop-zone.description><x-jds::drop-zone.trigger>Add Files</x-jds::drop-zone.trigger></x-jds::drop-zone.area>
    <x-jds::drop-zone.file-list progress-label="status">
        <x-jds::drop-zone.file-item id="with-file-list-report" status="complete">
            <x-jds::drop-zone.file-format-icon format="PDF" color="red" />
            <x-jds::drop-zone.file-info>
                <x-jds::drop-zone.file-name>Annual report 2025.pdf</x-jds::drop-zone.file-name>
                <x-jds::drop-zone.file-meta>2.2 MB | <span data-drop-zone-state style="display: inline-flex; align-items: center; gap: .25rem;"><x-jds::drop-zone.glyph name="success" style="width: .75rem; height: .75rem; color: var(--jds-success);" />Complete</span></x-jds::drop-zone.file-meta>
                <x-jds::drop-zone.file-progress :value="100" />

            </x-jds::drop-zone.file-info>
            <x-jds::drop-zone.file-remove-trigger aria-label="Remove Annual report 2025.pdf"><x-jds::drop-zone.glyph name="trash" /></x-jds::drop-zone.file-remove-trigger>
        </x-jds::drop-zone.file-item>
        <x-jds::drop-zone.file-item id="with-file-list-banner" status="uploading">
            <x-jds::drop-zone.file-format-icon format="PNG" color="green" />
            <x-jds::drop-zone.file-info>
                <x-jds::drop-zone.file-name>Hero banner.png</x-jds::drop-zone.file-name>
                <x-jds::drop-zone.file-meta>480 KB | <span data-drop-zone-state style="display: inline-flex; align-items: center; gap: .25rem;">Uploading...</span></x-jds::drop-zone.file-meta>
                <x-jds::drop-zone.file-progress :value="42" />

            </x-jds::drop-zone.file-info>
            <x-jds::drop-zone.file-remove-trigger aria-label="Remove Hero banner.png"><x-jds::drop-zone.glyph name="trash" /></x-jds::drop-zone.file-remove-trigger>
        </x-jds::drop-zone.file-item>
        <x-jds::drop-zone.file-item id="with-file-list-video" status="failed">
            <x-jds::drop-zone.file-format-icon format="MP4" color="purple" />
            <x-jds::drop-zone.file-info>
                <x-jds::drop-zone.file-name>Onboarding flow.mp4</x-jds::drop-zone.file-name>
                <x-jds::drop-zone.file-meta>8.0 MB | <span data-drop-zone-state style="display: inline-flex; align-items: center; gap: .25rem;"><x-jds::drop-zone.glyph name="failed" style="width: .75rem; height: .75rem; color: var(--jds-danger);" /><span style="color: var(--jds-danger);">Failed</span></span></x-jds::drop-zone.file-meta>
                <x-jds::drop-zone.file-progress :value="18" hidden />
                <x-jds::button size="sm" variant="danger-soft" data-drop-zone-retry style="margin-top: .5rem; margin-left: -.25rem;">Try again</x-jds::button>
            </x-jds::drop-zone.file-info>
            <x-jds::drop-zone.file-remove-trigger aria-label="Remove Onboarding flow.mp4"><x-jds::drop-zone.glyph name="trash" /></x-jds::drop-zone.file-remove-trigger>
        </x-jds::drop-zone.file-item>
    </x-jds::drop-zone.file-list>
</x-jds::drop-zone>
<script>
    // Demo upload simulation. Replace this with your application's upload request.
    const uploadDemo = document.getElementById('with-file-list');
    function simulateUpload(item) {
        item.status = 'uploading';
        const timer = setInterval(() => {
            if (!item.isConnected || item.hasAttribute('data-exiting')) { clearInterval(timer); return; }
            item.progress = Math.min(item.progress + 8, 100);
            if (item.progress === 100) { item.status = 'complete'; clearInterval(timer); }
        }, 350);
    }
    document.addEventListener('DOMContentLoaded', () => uploadDemo.items.filter(item => item.status === 'uploading').forEach(simulateUpload));
    uploadDemo.onchange = () => uploadDemo.items.filter(item => item.file && !item.status).forEach(simulateUpload);
    uploadDemo.onretry = event => { event.detail.item.progress = 0; simulateUpload(event.detail.item); };
</script>
