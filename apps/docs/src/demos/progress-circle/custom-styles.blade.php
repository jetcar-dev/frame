<x-jds::progress-circle class="sync-progress" value="68" aria-label="Sync progress">
    <x-jds::progress-circle.track>
        <x-jds::progress-circle.track-circle />
        <x-jds::progress-circle.fill-circle />
    </x-jds::progress-circle.track>
</x-jds::progress-circle>

<style>
    .sync-progress {
        width: 3.5rem;
        height: 3.5rem;
        --progress-circle-track-stroke: oklch(.922 0 0);
        --progress-circle-stroke: oklch(.371 0 0);
    }
    :is(.dark, [data-theme="dark"]) .sync-progress {
        --progress-circle-track-stroke: oklch(.269 0 0);
        --progress-circle-stroke: oklch(.87 0 0);
    }
</style>
