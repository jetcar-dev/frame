<div style="display:grid;gap:.75rem;width:min(100%,28.25rem)">
    <x-jds::item-card title="Default" description="Surface background with shadow" variant="default" icon-name="globe">
        <x-slot:action><x-jds::item-card.glyph name="chevron-right" /></x-slot:action>
    </x-jds::item-card>
    <x-jds::item-card title="Secondary" description="Secondary surface, no shadow" variant="secondary" icon-name="palette">
        <x-slot:action><x-jds::item-card.glyph name="chevron-right" /></x-slot:action>
    </x-jds::item-card>
    <x-jds::item-card title="Tertiary" description="Tertiary surface, no shadow" variant="tertiary" icon-name="moon">
        <x-slot:action><x-jds::item-card.glyph name="chevron-right" /></x-slot:action>
    </x-jds::item-card>
    <x-jds::item-card title="Outline" description="Transparent with border, no shadow" variant="outline" icon-name="key">
        <x-slot:action><x-jds::item-card.glyph name="chevron-right" /></x-slot:action>
    </x-jds::item-card>
    <x-jds::item-card title="Transparent" description="No background, no border, no shadow" variant="transparent" icon-name="bell">
        <x-slot:action><x-jds::item-card.glyph name="chevron-right" /></x-slot:action>
    </x-jds::item-card>
</div>
