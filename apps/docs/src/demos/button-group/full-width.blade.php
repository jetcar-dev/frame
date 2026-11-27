{{-- Icons from @gravity-ui/icons (MIT). See LICENSE in this directory. --}}
<div style="display: grid; width: min(100%, 25rem); gap: .75rem;">
    <x-jds::button-group full-width aria-label="Steps">
        @foreach (['First', 'Second', 'Third'] as $label)
            <x-jds::button>
                @unless ($loop->first)<x-jds::button-group.separator />@endunless
                {{ $label }}
            </x-jds::button>
        @endforeach
    </x-jds::button-group>

    <x-jds::button-group full-width aria-label="Text alignment">
        @foreach ([
            'Align left' => 'M2.75 2a.75.75 0 0 0 0 1.5h10.5a.75.75 0 0 0 0-1.5zm0 7a.75.75 0 0 0 0 1.5h10.5a.75.75 0 0 0 0-1.5zm0 3.5a.75.75 0 0 0 0 1.5h6.5a.75.75 0 0 0 0-1.5zM2 6.25a.75.75 0 0 1 .75-.75h6.5a.75.75 0 0 1 0 1.5h-6.5A.75.75 0 0 1 2 6.25',
            'Align center' => 'M2.75 2a.75.75 0 0 0 0 1.5h10.5a.75.75 0 0 0 0-1.5zm0 7a.75.75 0 0 0 0 1.5h10.5a.75.75 0 0 0 0-1.5zm2 3.5a.75.75 0 0 0 0 1.5h6.5a.75.75 0 0 0 0-1.5zM4 6.25a.75.75 0 0 1 .75-.75h6.5a.75.75 0 0 1 0 1.5h-6.5A.75.75 0 0 1 4 6.25',
            'Align right' => 'M2.75 2a.75.75 0 0 0 0 1.5h10.5a.75.75 0 0 0 0-1.5zM6 6.25a.75.75 0 0 1 .75-.75h6.5a.75.75 0 0 1 0 1.5h-6.5A.75.75 0 0 1 6 6.25M2.75 9a.75.75 0 0 0 0 1.5h10.5a.75.75 0 0 0 0-1.5zm4 3.5a.75.75 0 0 0 0 1.5h6.5a.75.75 0 0 0 0-1.5z',
        ] as $label => $path)
            <x-jds::button is-icon-only :aria-label="$label">
                @unless ($loop->first)<x-jds::button-group.separator />@endunless
                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="{{ $path }}" /></svg>
            </x-jds::button>
        @endforeach
    </x-jds::button-group>
</div>
