<x-jds::drop-zone id="drop-usage" label="Drag files here or click to browse" description="Supports JPEG, PNG, PDF, and MP4 up to 50 MB." button-label="Select File" :max-size="52428800" style="width: min(100%, 26.25rem);" />
<script>
    // Preview only: simulate progress without sending files to a server.
    const dropZone = document.getElementById('drop-usage');
    dropZone.onchange = () => dropZone.items.filter(item => !item.status).forEach(item => {
        item.status = 'uploading';
        const timer = setInterval(() => {
            if (!item.isConnected || item.hasAttribute('data-exiting')) return clearInterval(timer);
            item.progress = Math.min(item.progress + Math.floor(Math.random() * 12) + 3, 100);
            if (item.progress === 100) { item.status = 'complete'; clearInterval(timer); }
        }, 350);
    });
</script>
