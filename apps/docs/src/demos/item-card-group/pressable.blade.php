<div style="box-sizing: border-box; width: min(100%, 31.25rem); padding: 1.5rem; ">
<x-jds::item-card-group title="Account" description="Manage your account settings and preferences" style="overflow: hidden;">
<x-jds::item-card title="Profile" description="Update your personal information" icon-name="person" as="button" feedback="ripple" id="account-0" data-value="profile" onclick="console.log(this.dataset.value)">
    <x-slot:action><x-jds::item-card.glyph name="chevron-right" size="16" /></x-slot:action>
</x-jds::item-card>
<x-jds::separator />
<x-jds::item-card title="Security" description="Manage passwords and 2FA" icon-name="key" as="button" feedback="ripple" id="account-1" data-value="security" onclick="console.log(this.dataset.value)">
    <x-slot:action><x-jds::item-card.glyph name="chevron-right" size="16" /></x-slot:action>
</x-jds::item-card>
<x-jds::separator />
<x-jds::item-card title="Cloud sync" description="Sync data across your devices" icon-name="cloud" as="button" feedback="ripple" id="account-2" data-value="sync" onclick="console.log(this.dataset.value)">
    <x-slot:action><x-jds::item-card.glyph name="chevron-right" size="16" /></x-slot:action>
</x-jds::item-card>
</x-jds::item-card-group>
</div>
