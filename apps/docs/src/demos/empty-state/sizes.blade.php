<div style="display:flex;flex-wrap:wrap;align-items:flex-start;gap:1.5rem;width:min(100%, 948px);min-width:0">
    @foreach (['sm' => [16, 32], 'md' => [20, 48], 'lg' => [24, 64]] as $size => [$iconSize, $inlinePadding])
        <div style="display:grid;grid-template-columns:minmax(0,1fr);gap:.5rem;flex:0 1 300px;min-width:0;max-width:100%">
            <span style="color:var(--jds-muted);font-size:.75rem;line-height:1rem;text-align:center">{{ $size }}</span>
            <div style="border:1px dashed var(--jds-border);border-radius:calc(var(--jds-radius) * 2)">
                <x-jds::empty-state :$size>
                    <x-jds::empty-state.header>
                        <x-jds::empty-state.media variant="icon" aria-hidden="true">
                            {{-- folder-open: Gravity UI Icons 2.23.1 (MIT), see NOTICE. --}}
                            <svg width="{{ $iconSize }}" height="{{ $iconSize }}" viewBox="0 0 16 16" fill="none"><path fill="currentColor" fill-rule="evenodd" d="m6.379 4.5-.44-.44-.621-.62A1.5 1.5 0 0 0 4.258 3H3a1.5 1.5 0 0 0-1.5 1.5v5.25l1.376-2.293A3 3 0 0 1 5.45 6h7.05A1.5 1.5 0 0 0 11 4.5zM14 6.026V6a3 3 0 0 0-3-3H7l-.621-.621A3 3 0 0 0 4.257 1.5H3a3 3 0 0 0-3 3V11a3 3 0 0 0 3 3h8.301a3 3 0 0 0 2.573-1.457l1.791-2.985A2.35 2.35 0 0 0 14 6.026M10 12.5h1.301a1.5 1.5 0 0 0 1.287-.728l1.791-2.986 1.286.772-1.286-.772a.85.85 0 0 0-.728-1.286H5.449a1.5 1.5 0 0 0-1.287.728l-1.791 2.986a.85.85 0 0 0 .728 1.286z" clip-rule="evenodd"></path></svg>
                        </x-jds::empty-state.media>
                        <x-jds::empty-state.title>No Projects Yet</x-jds::empty-state.title>
                        <x-jds::empty-state.description>Your workspace has no projects. Create a new project or import one to get started.</x-jds::empty-state.description>
                    </x-jds::empty-state.header>
                    <x-jds::empty-state.content style="flex-direction:row;justify-content:center;flex-wrap:wrap;inline-size:max-content;max-inline-size:calc(100% + {{ $inlinePadding }}px)">
                        <x-jds::button :$size variant="primary">Create Project</x-jds::button>
                        <x-jds::button :$size variant="outline">Import Project</x-jds::button>
                    </x-jds::empty-state.content>
                </x-jds::empty-state>
            </div>
        </div>
    @endforeach
</div>
