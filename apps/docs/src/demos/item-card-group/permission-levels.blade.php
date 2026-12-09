<div style="box-sizing: border-box; width: min(100%, 31.25rem); padding: 1.5rem; ">
<x-jds::item-card-group variant="transparent" title="Permissions" description="Control access levels for your team">
<x-jds::item-card title="Documents" description="Access to shared files" icon-name="folder-open">
    <x-slot:action><x-jds::select id="permission-documents" name="permission-documents" aria-label="Documents" class="jds-item-card__inline-select" default-value="Edit">
    <x-jds::select.trigger><x-jds::select.value /><x-jds::select.indicator><x-jds::item-card.glyph name="chevrons-expand-vertical" size="12" /></x-jds::select.indicator></x-jds::select.trigger>
    <x-jds::select.popover placement="bottom end" :offset="4">
        <x-jds::list-box aria-label="Documents">
            <x-jds::list-box.item value="View">View<x-jds::list-box.item-indicator /></x-jds::list-box.item>
            <x-jds::list-box.item value="Edit">Edit<x-jds::list-box.item-indicator /></x-jds::list-box.item>
            <x-jds::list-box.item value="Manage">Manage<x-jds::list-box.item-indicator /></x-jds::list-box.item>
        </x-jds::list-box>
    </x-jds::select.popover>
</x-jds::select></x-slot:action>
</x-jds::item-card>
<x-jds::item-card title="Billing" description="Payment and invoices" icon-name="receipt">
    <x-slot:action><x-jds::select id="permission-billing" name="permission-billing" aria-label="Billing" class="jds-item-card__inline-select" default-value="View">
    <x-jds::select.trigger><x-jds::select.value /><x-jds::select.indicator><x-jds::item-card.glyph name="chevrons-expand-vertical" size="12" /></x-jds::select.indicator></x-jds::select.trigger>
    <x-jds::select.popover placement="bottom end" :offset="4">
        <x-jds::list-box aria-label="Billing">
            <x-jds::list-box.item value="None">None<x-jds::list-box.item-indicator /></x-jds::list-box.item>
            <x-jds::list-box.item value="View">View<x-jds::list-box.item-indicator /></x-jds::list-box.item>
            <x-jds::list-box.item value="Manage">Manage<x-jds::list-box.item-indicator /></x-jds::list-box.item>
        </x-jds::list-box>
    </x-jds::select.popover>
</x-jds::select></x-slot:action>
</x-jds::item-card>
<x-jds::item-card title="Members" description="Team member management" icon-name="person">
    <x-slot:action><x-jds::select id="permission-members" name="permission-members" aria-label="Members" class="jds-item-card__inline-select" default-value="Manage">
    <x-jds::select.trigger><x-jds::select.value /><x-jds::select.indicator><x-jds::item-card.glyph name="chevrons-expand-vertical" size="12" /></x-jds::select.indicator></x-jds::select.trigger>
    <x-jds::select.popover placement="bottom end" :offset="4">
        <x-jds::list-box aria-label="Members">
            <x-jds::list-box.item value="View">View<x-jds::list-box.item-indicator /></x-jds::list-box.item>
            <x-jds::list-box.item value="Invite">Invite<x-jds::list-box.item-indicator /></x-jds::list-box.item>
            <x-jds::list-box.item value="Manage">Manage<x-jds::list-box.item-indicator /></x-jds::list-box.item>
        </x-jds::list-box>
    </x-jds::select.popover>
</x-jds::select></x-slot:action>
</x-jds::item-card>
</x-jds::item-card-group>
</div>
