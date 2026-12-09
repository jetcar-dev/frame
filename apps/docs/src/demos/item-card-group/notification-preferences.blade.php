<div style="box-sizing: border-box; width: min(100%, 34.375rem); padding: 1.5rem; ">
<x-jds::item-card-group title="Notification Preferences" description="Choose how you receive notifications for each event type">
<x-jds::item-card title="Event Invites" icon-name="envelope">
    <x-slot:action><x-jds::select id="notification-invites" name="notification-invites[]" aria-label="Event Invites" class="jds-item-card__inline-select" selection-mode="multiple" :default-value="['Email', 'Push Notification']">
    <x-jds::select.trigger><x-jds::select.value data-jds-select-list-format="true" /><x-jds::select.indicator><x-jds::item-card.glyph name="chevrons-expand-vertical" size="12" /></x-jds::select.indicator></x-jds::select.trigger>
    <x-jds::select.popover placement="bottom end" :offset="4">
        <x-jds::list-box aria-label="Event Invites">
            <x-jds::list-box.item value="Email">Email<x-jds::list-box.item-indicator /></x-jds::list-box.item>
            <x-jds::list-box.item value="WhatsApp">WhatsApp<x-jds::list-box.item-indicator /></x-jds::list-box.item>
            <x-jds::list-box.item value="Push Notification">Push Notification<x-jds::list-box.item-indicator /></x-jds::list-box.item>
        </x-jds::list-box>
    </x-jds::select.popover>
</x-jds::select></x-slot:action>
</x-jds::item-card>
<x-jds::separator />
<x-jds::item-card title="Event Reminders" icon-name="bell">
    <x-slot:action><x-jds::select id="notification-reminders" name="notification-reminders[]" aria-label="Event Reminders" class="jds-item-card__inline-select" selection-mode="multiple" :default-value="['Email']">
    <x-jds::select.trigger><x-jds::select.value data-jds-select-list-format="true" /><x-jds::select.indicator><x-jds::item-card.glyph name="chevrons-expand-vertical" size="12" /></x-jds::select.indicator></x-jds::select.trigger>
    <x-jds::select.popover placement="bottom end" :offset="4">
        <x-jds::list-box aria-label="Event Reminders">
            <x-jds::list-box.item value="Email">Email<x-jds::list-box.item-indicator /></x-jds::list-box.item>
            <x-jds::list-box.item value="Push Notification">Push Notification<x-jds::list-box.item-indicator /></x-jds::list-box.item>
        </x-jds::list-box>
    </x-jds::select.popover>
</x-jds::select></x-slot:action>
</x-jds::item-card>
<x-jds::separator />
<x-jds::item-card title="Event Blasts" icon-name="megaphone">
    <x-slot:action><x-jds::select id="notification-blasts" name="notification-blasts[]" aria-label="Event Blasts" class="jds-item-card__inline-select" selection-mode="multiple" :default-value="['Email', 'Push Notification']">
    <x-jds::select.trigger><x-jds::select.value data-jds-select-list-format="true" /><x-jds::select.indicator><x-jds::item-card.glyph name="chevrons-expand-vertical" size="12" /></x-jds::select.indicator></x-jds::select.trigger>
    <x-jds::select.popover placement="bottom end" :offset="4">
        <x-jds::list-box aria-label="Event Blasts">
            <x-jds::list-box.item value="Email">Email<x-jds::list-box.item-indicator /></x-jds::list-box.item>
            <x-jds::list-box.item value="Push Notification">Push Notification<x-jds::list-box.item-indicator /></x-jds::list-box.item>
        </x-jds::list-box>
    </x-jds::select.popover>
</x-jds::select></x-slot:action>
</x-jds::item-card>
</x-jds::item-card-group>
</div>
