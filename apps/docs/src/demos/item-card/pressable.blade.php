<div style="display:grid;gap:1rem;width:min(100%,28.25rem)">
    <x-jds::item-card title="Account settings" description="Manage your account preferences" as="button" icon-name="person">
        <x-slot:action><x-jds::item-card.glyph name="chevron-right" /></x-slot:action>
    </x-jds::item-card>
    <x-jds::item-card title="Security" description="Passwords and two-factor authentication" as="button" feedback="ripple" icon-name="key">
        <x-slot:action><x-jds::item-card.glyph name="chevron-right" /></x-slot:action>
    </x-jds::item-card>
</div>
