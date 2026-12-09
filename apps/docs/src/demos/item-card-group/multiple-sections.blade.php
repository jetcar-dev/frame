<div style="box-sizing: border-box; width: min(100%, 31.25rem); padding: 1.5rem; display: grid; gap: 1.5rem;">
<x-jds::item-card-group title="Account">
<x-jds::item-card title="Profile" description="Update your personal information" icon-name="person">
    <x-slot:action><x-jds::item-card.glyph name="chevron-right" /></x-slot:action>
</x-jds::item-card>
<x-jds::separator />
<x-jds::item-card title="Security" description="Manage passwords and 2FA" icon-name="key">
    <x-slot:action><x-jds::item-card.glyph name="chevron-right" /></x-slot:action>
</x-jds::item-card>
</x-jds::item-card-group>
<x-jds::item-card-group title="Preferences">
<x-jds::item-card title="Language" description="Choose your preferred language" icon-name="globe">
    <x-slot:action><x-jds::button size="sm" variant="outline">English</x-jds::button></x-slot:action>
</x-jds::item-card>
<x-jds::separator />
<x-jds::item-card title="Dark mode" description="Use dark theme across the app" icon-name="moon">
    <x-slot:action><x-jds::switch id="section-dark" name="section-dark" value="1" aria-label="Dark mode" /></x-slot:action>
</x-jds::item-card>
</x-jds::item-card-group>
</div>
