<div style="display: grid; gap: 1rem;">
    @foreach (['sm' => 'Small', 'md' => 'Medium (default)', 'lg' => 'Large'] as $size => $name)
        <div style="display: grid; justify-items: start; gap: .5rem;">
            <span style="color: var(--jds-muted); font-size: .875rem; line-height: 1.25rem;">{{ $name }}</span>
            <x-jds::button-group :size="$size" variant="secondary" :aria-label="$name">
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
