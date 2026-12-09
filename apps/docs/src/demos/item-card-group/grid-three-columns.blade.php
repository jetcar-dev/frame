<style>
    @media (max-width: 30rem) {
        .demo-responsive-grid { --item-card-group-columns: 1 !important; }
    }
</style>
<div style="box-sizing: border-box; width: min(100%, 45rem); padding: 1.5rem; ">
<x-jds::item-card-group class="demo-responsive-grid" layout="grid" columns="3" title="Devices" description="Manage your connected devices">
<x-jds::item-card title="MacBook Pro" description="Active now" icon-name="smartphone"></x-jds::item-card>
<x-jds::item-card title="iMac" description="3 days ago" icon-name="display"></x-jds::item-card>
<x-jds::item-card title="iPhone 15" description="1 hour ago" icon-name="shield-check"></x-jds::item-card>
</x-jds::item-card-group>
</div>
