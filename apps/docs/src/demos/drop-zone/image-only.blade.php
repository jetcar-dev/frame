<x-jds::drop-zone id="drop-image-only" :show-files="false" accept="image/*" style="width: min(100%, 26.25rem);">
    <x-jds::drop-zone.area>
        <x-jds::drop-zone.icon><x-jds::drop-zone.glyph name="image" /></x-jds::drop-zone.icon>
        <x-jds::drop-zone.label>Drop your images here</x-jds::drop-zone.label>
        <x-jds::drop-zone.description>Accepts PNG, JPG, GIF, WebP, and SVG.</x-jds::drop-zone.description>
        <x-jds::drop-zone.trigger>Select Images</x-jds::drop-zone.trigger>
    </x-jds::drop-zone.area>
</x-jds::drop-zone>
