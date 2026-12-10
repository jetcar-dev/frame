<div style="display:grid; gap:24px; width:100%;">
    @foreach (['primary' => ['PRIMARY — BACKGROUND', 'background'], 'secondary' => ['SECONDARY — SURFACE', 'surface'], 'tertiary' => ['TERTIARY — SURFACE SECONDARY', 'surface-secondary']] as $key => [$caption, $background])
        <section style="display:grid; gap:8px;">
            <span style="color:var(--jds-muted);font-size:.75rem;font-weight:600;line-height:1rem;">{{ $caption }}</span>
            <x-jds::resizable style="height:180px; border:1px solid var(--jds-border); border-radius:12px; overflow:hidden; background:var(--jds-{{ $background }});">
                <x-jds::resizable.panel><div style="display:grid; place-items:center; width:100%; height:100%; font-size:.875rem; line-height:1.25rem; font-weight:500; color:var(--jds-foreground);">Left</div></x-jds::resizable.panel>
                <x-jds::resizable.handle :variant="$key" />
                <x-jds::resizable.panel><div style="display:grid; place-items:center; width:100%; height:100%; font-size:.875rem; line-height:1.25rem; font-weight:500; color:var(--jds-foreground);">Right</div></x-jds::resizable.panel>
            </x-jds::resizable>
        </section>
    @endforeach
</div>
