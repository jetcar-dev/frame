<div style="box-sizing: border-box; width: min(100%, 31.25rem); padding: 1.5rem; display: grid; gap: 1.5rem;">
<x-jds::item-card-group variant="default" title="Default" description="Surface background with shadow" style="overflow: hidden;">
<x-jds::item-card title="Profile" description="Update your personal information" icon-name="person">
    <x-slot:action><x-jds::item-card.glyph name="chevron-right" size="16" /></x-slot:action>
</x-jds::item-card>
<x-jds::separator />
<x-jds::item-card title="Security" description="Manage passwords and 2FA" icon-name="key">
    <x-slot:action><x-jds::item-card.glyph name="chevron-right" size="16" /></x-slot:action>
</x-jds::item-card>
</x-jds::item-card-group>
<x-jds::item-card-group variant="secondary" title="Secondary" description="Secondary surface, no shadow" style="overflow: hidden;">
<x-jds::item-card title="Language" description="Choose your preferred language" icon-name="globe">
    <x-slot:action><x-jds::item-card.glyph name="chevron-right" size="16" /></x-slot:action>
</x-jds::item-card>
<x-jds::separator />
<x-jds::item-card title="Appearance" description="Theme and colors" icon-name="palette">
    <x-slot:action><x-jds::item-card.glyph name="chevron-right" size="16" /></x-slot:action>
</x-jds::item-card>
</x-jds::item-card-group>
<x-jds::item-card-group variant="tertiary" title="Tertiary" description="Tertiary surface, no shadow" style="overflow: hidden;">
<x-jds::item-card title="Cloud sync" description="Sync data across your devices" icon-name="cloud">
    <x-slot:action><x-jds::item-card.glyph name="chevron-right" size="16" /></x-slot:action>
</x-jds::item-card>
<x-jds::separator />
<x-jds::item-card title="Dark mode" description="Use dark theme across the app" icon-name="moon">
    <x-slot:action><x-jds::item-card.glyph name="chevron-right" size="16" /></x-slot:action>
</x-jds::item-card>
</x-jds::item-card-group>
<x-jds::item-card-group variant="outline" title="Outline" description="Transparent with border, no shadow" style="overflow: hidden;">
<x-jds::item-card title="Devices" description="Manage connected devices" icon-name="smartphone">
    <x-slot:action><x-jds::item-card.glyph name="chevron-right" size="16" /></x-slot:action>
</x-jds::item-card>
<x-jds::separator />
<x-jds::item-card title="Privacy" description="Control your data and privacy" icon-name="shield-check">
    <x-slot:action><x-jds::item-card.glyph name="chevron-right" size="16" /></x-slot:action>
</x-jds::item-card>
</x-jds::item-card-group>
<x-jds::item-card-group variant="transparent" title="Transparent" description="No background, no border, no shadow" style="overflow: hidden;">
<x-jds::item-card title="Notifications" description="Manage alert preferences" icon-name="bell">
    <x-slot:action><x-jds::item-card.glyph name="chevron-right" size="16" /></x-slot:action>
</x-jds::item-card>
<x-jds::separator />
<x-jds::item-card title="Region" description="Set your locale and timezone" icon-name="globe">
    <x-slot:action><x-jds::item-card.glyph name="chevron-right" size="16" /></x-slot:action>
</x-jds::item-card>
</x-jds::item-card-group>
</div>
