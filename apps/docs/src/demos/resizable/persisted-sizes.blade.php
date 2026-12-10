<x-jds::resizable auto-save-id="frame-docs-resizable" style="height:398px; border:1px solid var(--jds-border); border-radius:12px; overflow:hidden; background:var(--jds-background);">
    <x-jds::resizable.panel id="example-persisted-sidebar" default-size="30" min-size="10"><div style="display:grid; place-items:center; width:100%; height:100%; font-size:.875rem; line-height:1.25rem; font-weight:500; color:var(--jds-foreground);">Sidebar</div></x-jds::resizable.panel>
    <x-jds::resizable.handle />
    <x-jds::resizable.panel id="example-persisted-content" min-size="10"><div style="display:grid; place-items:center; width:100%; height:100%; font-size:.875rem; line-height:1.25rem; font-weight:500; color:var(--jds-foreground);">Content</div></x-jds::resizable.panel>
</x-jds::resizable>
