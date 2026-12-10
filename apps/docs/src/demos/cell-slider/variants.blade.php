<div style="display:grid;gap:.75rem;width:min(100%,252px);">
    @foreach (['default', 'secondary'] as $variant)
        <div style="display:grid;gap:.25rem;">
            <span style="color:var(--jds-muted);font-size:.75rem;line-height:1rem;">{{ $variant }}</span>
            <x-jds::cell-slider :variant="$variant" label="Spacing" :max-value="1" :step=".01" :default-value=".5"
                :format-options="['minimumFractionDigits' => 2, 'maximumFractionDigits' => 2]" />
        </div>
    @endforeach
</div>
