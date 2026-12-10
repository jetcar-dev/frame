<x-jds::resizable style="height:400px; border:1px solid var(--jds-border); border-radius:12px; overflow:hidden; background:var(--jds-background);">
    <x-jds::resizable.panel default-size="180px" min-size="140px" max-size="260px" group-resize-behavior="preserve-pixel-size"><div style="display:grid; place-items:center; width:100%; height:100%; font-size:.875rem; line-height:1.25rem; font-weight:500; color:var(--jds-foreground);"><span>Sidebar</span></div></x-jds::resizable.panel>
    <x-jds::resizable.handle />
    <x-jds::resizable.panel><div style="display:grid; place-items:center; width:100%; height:100%; font-size:.875rem; line-height:1.25rem; font-weight:500; color:var(--jds-foreground);">Main content</div></x-jds::resizable.panel>
</x-jds::resizable>
