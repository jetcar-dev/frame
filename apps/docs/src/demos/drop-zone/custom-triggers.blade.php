<div style="display: grid; gap: 2rem; width: min(100%, 30rem);">
    <x-jds::drop-zone accept=".pdf,.docx,.txt" :max-size="26214400">
        <x-jds::drop-zone.area>
            <x-jds::drop-zone.icon />
            <x-jds::drop-zone.label>Drag files here to get started</x-jds::drop-zone.label>
            <x-jds::drop-zone.description>PDF, DOCX, or TXT up to 25 MB.</x-jds::drop-zone.description>
            <x-jds::button data-drop-zone-browse style="margin-top: .5rem;"><x-jds::drop-zone.glyph name="arrow-up" />Upload Files</x-jds::button>
        </x-jds::drop-zone.area>
    </x-jds::drop-zone>
    <x-jds::drop-zone :max-size="10485760">
        <x-jds::drop-zone.area>
            <x-jds::drop-zone.icon><x-jds::drop-zone.glyph name="paperclip" /></x-jds::drop-zone.icon>
            <x-jds::drop-zone.label>Attach supporting documents</x-jds::drop-zone.label>
            <x-jds::drop-zone.description>Any format, 10 MB limit.</x-jds::drop-zone.description>
            <button type="button" data-drop-zone-browse style="margin-top: .25rem; padding: 0; border: 0; background: transparent; color: inherit; font: inherit; font-size: .875rem; line-height: 1.25rem; cursor: pointer;">Browse from your device</button>
        </x-jds::drop-zone.area>
    </x-jds::drop-zone>
    <x-jds::drop-zone accept=".csv,.xlsx">
        <x-jds::drop-zone.area>
            <x-jds::drop-zone.icon />
            <x-jds::drop-zone.label>Import spreadsheet data</x-jds::drop-zone.label>
            <x-jds::drop-zone.description>CSV or XLSX files only.</x-jds::drop-zone.description>
            <x-jds::button variant="secondary" size="sm" data-drop-zone-browse style="margin-top: .5rem;">Choose Spreadsheet</x-jds::button>
        </x-jds::drop-zone.area>
    </x-jds::drop-zone>
</div>
