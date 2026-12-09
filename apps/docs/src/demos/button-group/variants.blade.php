<div style="display: grid; gap: 1.5rem;">
    @foreach (['primary', 'secondary', 'tertiary', 'outline', 'ghost', 'danger'] as $variant)
        <div style="display: grid; justify-items: start; gap: .5rem;">
            <span style="color: var(--jds-muted); font-size: .875rem; line-height: 1.25rem;">{{ ucfirst($variant) }}</span>
            <x-jds::button-group :variant="$variant" :aria-label="ucfirst($variant)">
                @foreach (['First', 'Second', 'Third'] as $label)
                    <x-jds::button>
                        @unless ($loop->first)<x-jds::button-group.separator />@endunless
                        {{ $label }}
                    </x-jds::button>
                @endforeach
            </x-jds::button-group>
        </div>
    @endforeach
</div>
