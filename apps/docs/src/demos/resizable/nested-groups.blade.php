<x-jds::resizable id="example-outer-resizable" style="height:500px; border:1px solid var(--jds-border); border-radius:12px; overflow:hidden; background:var(--jds-background);">
    <x-jds::resizable.panel default-size="25" min-size="15"><div style="display:grid; place-items:center; width:100%; height:100%; font-size:.875rem; line-height:1.25rem; font-weight:500; color:var(--jds-foreground);">Sidebar</div></x-jds::resizable.panel>
    <x-jds::resizable.handle />
    <x-jds::resizable.panel>
        <x-jds::resizable id="example-inner-resizable" orientation="vertical" style="height:100%;">
            <x-jds::resizable.panel default-size="65" min-size="20"><div style="display:grid; place-items:center; width:100%; height:100%; font-size:.875rem; line-height:1.25rem; font-weight:500; color:var(--jds-foreground);">Editor</div></x-jds::resizable.panel>
            <x-jds::resizable.handle />
            <x-jds::resizable.panel min-size="15"><div style="display:grid; place-items:center; width:100%; height:100%; font-size:.875rem; line-height:1.25rem; font-weight:500; color:var(--jds-foreground);">Terminal</div></x-jds::resizable.panel>
        </x-jds::resizable>
    </x-jds::resizable.panel>
</x-jds::resizable>
