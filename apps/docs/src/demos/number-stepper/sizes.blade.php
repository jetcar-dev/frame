<div style="display:flex;align-items:center;justify-content:center;flex-wrap:wrap;gap:1.5rem;">
    @foreach (['sm', 'md', 'lg'] as $size)
        <div style="display:grid;justify-items:center;gap:.5rem;">
            <span style="font-size:.75rem;line-height:1rem;color:var(--jds-muted);">{{ $size }}</span>
            <x-jds::number-stepper :size="$size" :aria-label="'Quantity ('.$size.')'" :default-value="1" />
        </div>
    @endforeach
</div>
