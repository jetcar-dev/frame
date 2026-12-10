<x-jds::resizable style="height:400px; border:1px solid var(--jds-border); border-radius:12px; overflow:hidden; background:var(--jds-background);">
    <x-jds::resizable.panel default-size="40" min-size="15"><div style="display:grid; place-items:center; width:100%; height:100%; font-size:.875rem; line-height:1.25rem; font-weight:500; color:var(--jds-foreground);">Left</div></x-jds::resizable.panel>
    <x-jds::resizable.handle with-indicator />
    <x-jds::resizable.panel><div style="display:grid; place-items:center; width:100%; height:100%; font-size:.875rem; line-height:1.25rem; font-weight:500; color:var(--jds-foreground);">Right</div></x-jds::resizable.panel>
</x-jds::resizable>
