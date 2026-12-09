<div style="display:flex;align-items:center;flex-wrap:wrap;gap:1.5rem">
    @foreach (['sm', 'md', 'lg'] as $size)
        <div style="display:grid;justify-items:center;gap:.5rem">
            <x-jds::loader :$size variant="grid" />
            <code style="color:var(--jds-muted);font:.75rem/1.25 monospace">{{ $size }}</code>
        </div>
    @endforeach
</div>
