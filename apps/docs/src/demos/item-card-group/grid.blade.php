<style>
    @media (max-width: 30rem) {
        .demo-responsive-grid { --item-card-group-columns: 1 !important; }
    }
</style>
<div style="box-sizing: border-box; width: min(100%, 37.5rem); padding: 1.5rem; ">
<x-jds::item-card-group class="demo-responsive-grid" layout="grid">
<x-jds::item-card title="Profile" description="Personal info" icon-name="person"></x-jds::item-card>
<x-jds::item-card title="Security" description="2FA &amp; passwords" icon-name="key"></x-jds::item-card>
<x-jds::item-card title="Language" description="English (US)" icon-name="globe"></x-jds::item-card>
<x-jds::item-card title="Appearance" description="Theme &amp; colors" icon-name="palette"></x-jds::item-card>
</x-jds::item-card-group>
</div>
