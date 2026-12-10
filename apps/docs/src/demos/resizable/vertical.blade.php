<x-jds::resizable orientation="vertical" style="height:400px; border:1px solid var(--jds-border); border-radius:12px; overflow:hidden; background:var(--jds-background);">
    <x-jds::resizable.panel default-size="60" min-size="20"><div style="display:grid; place-items:center; width:100%; height:100%; font-size:.875rem; line-height:1.25rem; font-weight:500; color:var(--jds-foreground);">Top</div></x-jds::resizable.panel>
    <x-jds::resizable.handle />
    <x-jds::resizable.panel min-size="20"><div style="display:grid; place-items:center; width:100%; height:100%; font-size:.875rem; line-height:1.25rem; font-weight:500; color:var(--jds-foreground);">Bottom</div></x-jds::resizable.panel>
</x-jds::resizable>
