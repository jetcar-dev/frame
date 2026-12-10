<div style="display:flex;align-items:flex-end;gap:2rem">
    @foreach (['sm', 'md', 'lg'] as $size)
        <div style="display:grid;justify-items:center;gap:.5rem">
            <x-jds::loader :$size variant="grid" />
            <code style="color:var(--jds-muted);font-family:var(--jds-font-mono);font-size:.75rem;line-height:1rem">{{ $size }}</code>
        </div>
    @endforeach
</div>
