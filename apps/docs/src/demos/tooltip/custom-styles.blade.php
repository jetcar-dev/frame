<x-jds::tooltip :delay="0">
    <x-jds::button variant="secondary">링크 공유</x-jds::button>
    <x-jds::tooltip.content class="share-tooltip">클립보드에 복사되었습니다</x-jds::tooltip.content>
</x-jds::tooltip>
<style>
    .jds-tooltip.share-tooltip {
        border-radius: var(--jds-radius);
        border: 1px solid color-mix(in oklab, var(--jds-border) 80%, transparent);
        background: var(--jds-surface);
        padding: .25rem .625rem;
        color: var(--jds-foreground);
        box-shadow: 0 1px 2px rgb(0 0 0 / 10%);
    }
</style>
