<div style="display:grid;gap:.5rem;width:min(100%,28.25rem)">
    <x-jds::item-card title="Event Invites" description="Choose how you receive invitations" icon-name="bell">
        <x-slot:action>
            <x-jds::select class="jds-item-card__inline-select" aria-label="Invitation channels" name="channels" selection-mode="multiple" :default-value="['Email', 'Push Notification']">
                <x-jds::select.trigger><x-jds::select.value data-jds-select-list-format="true" /><x-jds::select.indicator><x-jds::item-card.glyph name="chevrons-expand-vertical" size="12" /></x-jds::select.indicator></x-jds::select.trigger>
                <x-jds::select.popover placement="bottom end" :offset="4">
                    <x-jds::list-box aria-label="Invitation channels">
                        <x-jds::list-box.item value="Email">Email<x-jds::list-box.item-indicator /></x-jds::list-box.item>
                        <x-jds::list-box.item value="WhatsApp">WhatsApp<x-jds::list-box.item-indicator /></x-jds::list-box.item>
                        <x-jds::list-box.item value="Push Notification">Push Notification<x-jds::list-box.item-indicator /></x-jds::list-box.item>
                    </x-jds::list-box>
                </x-jds::select.popover>
            </x-jds::select>
        </x-slot:action>
    </x-jds::item-card>
</div>
