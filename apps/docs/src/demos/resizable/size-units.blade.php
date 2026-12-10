<x-jds::resizable  style="height:398px; border:1px solid var(--jds-border); border-radius:12px; overflow:hidden; background:var(--jds-background);">
    <x-jds::resizable.panel default-size="240px" min-size="120px" group-resize-behavior="preserve-pixel-size"><div style="display:grid; place-items:center; width:100%; height:100%; font-size:.875rem; line-height:1.25rem; font-weight:500; color:var(--jds-foreground);">240px</div></x-jds::resizable.panel>
    <x-jds::resizable.handle />
    <x-jds::resizable.panel min-size="25%"><div style="display:grid; place-items:center; width:100%; height:100%; font-size:.875rem; line-height:1.25rem; font-weight:500; color:var(--jds-foreground);">Remaining space</div></x-jds::resizable.panel>
</x-jds::resizable>
