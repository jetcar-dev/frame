<div style="width:min(100%,380px);">
    @foreach (['Adults' => 'Ages 13 or above', 'Children' => 'Ages 2–12', 'Infants' => 'Under 2', 'Pets' => 'Bringing a service animal?'] as $name => $description)
        <div style="display:flex;align-items:center;justify-content:space-between;gap:.75rem;padding-block:1.25rem;{{ $loop->last ? '' : 'border-block-end:1px solid var(--jds-separator);' }}">
            <div style="display:grid;gap:.125rem;">
                <div id="{{ strtolower($name) }}-label" style="font-size:.875rem;line-height:1.25rem;font-weight:500">{{ $name }}</div>
                <div id="{{ strtolower($name) }}-description" style="font-size:.75rem;line-height:1rem;color:var(--jds-muted)">{{ $description }}</div>
            </div>
            <x-jds::number-stepper size="sm" aria-labelledby="{{ strtolower($name) }}-label" aria-describedby="{{ strtolower($name) }}-description"
                :name="strtolower($name)" :min-value="0" />
        </div>
    @endforeach
</div>
