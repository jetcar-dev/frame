@php($icons = [
    'folder' => 'M3 7a2 2 0 0 1 2-2h5l2 2h7a2 2 0 0 1 2 2v10H3z',
    'open-folder' => 'M3 18V7a2 2 0 0 1 2-2h5l2 2h6a2 2 0 0 1 2 2v1M3 19l3-8h15l-3 8z',
    'file' => 'M5 3h9l5 5v13H5zM14 3v5h5M8 13h8m-8 4h6',
    'code' => 'M5 3h9l5 5v13H5zM14 3v5h5m-9 4-2 2 2 2m4-4 2 2-2 2',
    'css' => 'M5 3h9l5 5v13H5zM14 3v5h5m-10 6h6m-5 3h4m-2-6-2 8m5-8-2 8',
    'config' => 'M5 3h9l5 5v13H5zM14 3v5h5m-8 4c-2 0-1 2-3 2 2 0 1 2 3 2m2-4c2 0 1 2 3 2-2 0-1 2-3 2',
])

<style>
    .jds-file-tree__icon .file-tree-folder-open,
    .jds-file-tree__item[data-expanded="true"] .file-tree-folder-closed { display: none; }
    .jds-file-tree__item[data-expanded="true"] .file-tree-folder-open { display: inline; }
</style>
<style>
    .file-tree-guide-lines { display: grid; width: 100%; gap: 1.5rem; grid-template-columns: minmax(0, 1fr); }
    .file-tree-guide-lines > div { display: grid; align-content: start; gap: .5rem; min-width: 0; }
    @media (min-width: 640px) {
        .file-tree-guide-lines { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }
</style>
<div class="file-tree-guide-lines">
    @foreach (['항상' => true, '호버' => 'hover', '숨김' => false] as $label => $mode)
        <div>
            <span style="font-size: .75rem; color: var(--jds-muted);">{{ $label }}</span>
            <x-jds::file-tree :show-guide-lines="$mode" :aria-label="$label">
                <x-jds::file-tree.item title="src" expanded>
                    <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
                    <x-jds::file-tree.item title="components" expanded>
                        <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
                        <x-jds::file-tree.item title="button.tsx">
                            <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['code'] }}" /></svg></x-slot:icon>
                        </x-jds::file-tree.item>
                        <x-jds::file-tree.item title="card.tsx">
                            <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['code'] }}" /></svg></x-slot:icon>
                        </x-jds::file-tree.item>
                        <x-jds::file-tree.item title="button.css">
                            <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['css'] }}" /></svg></x-slot:icon>
                        </x-jds::file-tree.item>
                    </x-jds::file-tree.item>
                    <x-jds::file-tree.item title="utils" expanded>
                        <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
                        <x-jds::file-tree.item title="compose.ts">
                            <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['code'] }}" /></svg></x-slot:icon>
                        </x-jds::file-tree.item>
                        <x-jds::file-tree.item title="cn.ts">
                            <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['code'] }}" /></svg></x-slot:icon>
                        </x-jds::file-tree.item>
                    </x-jds::file-tree.item>
                    <x-jds::file-tree.item title="index.ts">
                        <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['code'] }}" /></svg></x-slot:icon>
                    </x-jds::file-tree.item>
                </x-jds::file-tree.item>
                <x-jds::file-tree.item title="package.json">
                    <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['config'] }}" /></svg></x-slot:icon>
                </x-jds::file-tree.item>
                <x-jds::file-tree.item title="tsconfig.json">
                    <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['config'] }}" /></svg></x-slot:icon>
                </x-jds::file-tree.item>
                <x-jds::file-tree.item title="README.md">
                    <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['file'] }}" /></svg></x-slot:icon>
                </x-jds::file-tree.item>
                <x-jds::file-tree.item title=".env">
                    <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['config'] }}" /></svg></x-slot:icon>
                </x-jds::file-tree.item>
            </x-jds::file-tree>
        </div>
    @endforeach
</div>
