<div style="box-sizing: border-box; width: min(100%, 31.25rem); padding: 1.5rem; ">
<x-jds::item-card-group title="General" description="Manage your basic account settings">
<x-jds::item-card title="Language" description="Choose your preferred language" icon-name="globe">
    <x-slot:action><x-jds::button size="sm" variant="outline">English</x-jds::button></x-slot:action>
</x-jds::item-card>
<x-jds::item-card title="Theme" description="Choose light or dark mode" icon-name="palette">
    <x-slot:action><x-jds::button size="sm" variant="outline">System</x-jds::button></x-slot:action>
</x-jds::item-card>
<x-jds::item-card title="Dark mode" description="Override system theme" icon-name="moon">
    <x-slot:action><x-jds::switch id="header-dark-mode" name="header-dark-mode" value="1" aria-label="Dark mode" /></x-slot:action>
</x-jds::item-card>
</x-jds::item-card-group>
</div>
