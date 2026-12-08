<div style="display:grid;gap:.5rem;width:min(100%,28.25rem)">
    <x-jds::item-card title="Language" description="Choose your preferred language" icon-name="globe">
        <x-slot:action>
            <x-jds::select class="jds-item-card__inline-select" aria-label="Language" name="language" default-value="English">
                <x-jds::select.trigger><x-jds::select.value /><x-jds::select.indicator><x-jds::item-card.glyph name="chevrons-expand-vertical" size="12" /></x-jds::select.indicator></x-jds::select.trigger>
                <x-jds::select.popover placement="bottom end" :offset="4">
                    <x-jds::list-box aria-label="Languages">
                        <x-jds::list-box.item value="English">English<x-jds::list-box.item-indicator /></x-jds::list-box.item>
                        <x-jds::list-box.item value="Spanish">Spanish<x-jds::list-box.item-indicator /></x-jds::list-box.item>
                        <x-jds::list-box.item value="French">French<x-jds::list-box.item-indicator /></x-jds::list-box.item>
                        <x-jds::list-box.item value="Japanese">Japanese<x-jds::list-box.item-indicator /></x-jds::list-box.item>
                    </x-jds::list-box>
                </x-jds::select.popover>
            </x-jds::select>
        </x-slot:action>
    </x-jds::item-card>
</div>
