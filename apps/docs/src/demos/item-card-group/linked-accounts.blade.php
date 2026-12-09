<style>
    @media (max-width: 30rem) {
        .demo-responsive-grid { --item-card-group-columns: 1 !important; }
    }
</style>
<div style="box-sizing: border-box; width: min(100%, 44rem); padding: 0rem; ">
<x-jds::item-card-group class="demo-responsive-grid" layout="grid" columns="3">
<x-jds::item-card title="Google" description="junior@heroui.com" icon-name="google">
    <x-slot:action><span style="display: flex; color: var(--jds-success);"><x-jds::item-card.glyph name="check" size="20" /></span></x-slot:action>
</x-jds::item-card>
<x-jds::item-card title="Apple" description="Not Linked" icon-name="apple">
    <x-slot:action><x-jds::button size="sm" variant="secondary" is-icon-only aria-label="Link Apple" style="color: var(--jds-accent);" onclick="console.log('Apple')"><x-jds::item-card.glyph name="plus" size="16" /></x-jds::button></x-slot:action>
</x-jds::item-card>
<x-jds::item-card title="Github" description="Not Linked" icon-name="github">
    <x-slot:action><x-jds::button size="sm" variant="secondary" is-icon-only aria-label="Link Github" style="color: var(--jds-accent);" onclick="console.log('Github')"><x-jds::item-card.glyph name="plus" size="16" /></x-jds::button></x-slot:action>
</x-jds::item-card>
<x-jds::item-card title="LinkedIn" description="Account Linked" icon-name="linkedin">
    <x-slot:action><span style="display: flex; color: var(--jds-success);"><x-jds::item-card.glyph name="check" size="20" /></span></x-slot:action>
</x-jds::item-card>
<x-jds::item-card title="Notion" description="Not Linked" icon-name="notion">
    <x-slot:action><x-jds::button size="sm" variant="secondary" is-icon-only aria-label="Link Notion" style="color: var(--jds-accent);" onclick="console.log('Notion')"><x-jds::item-card.glyph name="plus" size="16" /></x-jds::button></x-slot:action>
</x-jds::item-card>
</x-jds::item-card-group>
</div>
