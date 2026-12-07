<div style="display:flex;align-items:center;flex-wrap:wrap;gap:1.25rem">
    @foreach (['accent', 'current', 'success', 'warning', 'danger'] as $color)
        <x-jds::loader :$color :label="$color" variant="pulse" />
    @endforeach
</div>
