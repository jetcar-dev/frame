<div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 1.25rem 2rem;">
    @foreach (['sm' => 'Small', 'md' => 'Medium', 'lg' => 'Large', 'xl' => 'Extra Large'] as $size => $label)
        <div style="display: flex; flex-direction: column; align-items: center; gap: .5rem;">
            <x-jds::spinner :size="$size" aria-hidden="true" />
            <span style="color: var(--jds-muted); font-size: .75rem; line-height: 1rem;">{{ $label }}</span>
        </div>
    @endforeach
</div>
