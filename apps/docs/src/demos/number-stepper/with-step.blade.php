<div style="display:grid;justify-items:center;gap:1rem;">
    @foreach ([5, 10] as $step)
        <div style="display:grid;justify-items:center;gap:.5rem;">
            <span style="font-size:.75rem;line-height:1rem;color:var(--jds-muted);">Step: {{ $step }}</span>
            <x-jds::number-stepper :aria-label="'Step '.$step" :min-value="0" :step="$step" />
        </div>
    @endforeach
</div>
