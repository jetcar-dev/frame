<div style="display:grid; gap:12px; width:100%;">
    <div>
        <x-jds::button size="sm" variant="secondary" style="--jds-button-height:36px; min-width:136px;" data-resizable-toggle="example-collapse-sidebar" data-collapse-label="Collapse sidebar" data-expand-label="Expand sidebar">
            <span data-resizable-label>Collapse sidebar</span>
        </x-jds::button>
    </div>
    <x-jds::resizable id="resizable-collapsible" style="height:400px; border:1px solid var(--jds-border); border-radius:12px; overflow:hidden; background:var(--jds-background);">
        <x-jds::resizable.panel id="example-collapse-sidebar" default-size="25" min-size="15" collapsible collapsed-size="0"><div style="display:grid; place-items:center; width:100%; height:100%; font-size:.875rem; line-height:1.25rem; font-weight:500; color:var(--jds-foreground);">Sidebar</div></x-jds::resizable.panel>
        <x-jds::resizable.handle aria-label="Resize sidebar" />
        <x-jds::resizable.panel><div style="display:grid; place-items:center; width:100%; height:100%; font-size:.875rem; line-height:1.25rem; font-weight:500; color:var(--jds-foreground);">Main content</div></x-jds::resizable.panel>
    </x-jds::resizable>
</div>
