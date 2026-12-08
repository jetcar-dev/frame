<div style="display:grid;gap:.5rem;width:min(100%,28.25rem)">
    <x-jds::item-card title="MacBook Pro" description="Last active: 2 minutes ago" icon-name="smartphone">
        <x-slot:action><x-jds::chip size="sm" color="success" variant="soft">Active</x-jds::chip></x-slot:action>
    </x-jds::item-card>
    <x-jds::item-card title="iMac" description="Last active: 3 days ago" icon-name="display">
        <x-slot:action><x-jds::button size="sm" variant="outline" style="min-width:4.6875rem" aria-label="Revoke iMac session">Revoke</x-jds::button></x-slot:action>
    </x-jds::item-card>
    <x-jds::item-card title="iPhone 15 Pro" description="Last active: 1 hour ago" icon-name="shield-check">
        <x-slot:action><x-jds::button size="sm" variant="outline" style="min-width:4.6875rem" aria-label="Revoke iPhone 15 Pro session">Revoke</x-jds::button></x-slot:action>
    </x-jds::item-card>
</div>
