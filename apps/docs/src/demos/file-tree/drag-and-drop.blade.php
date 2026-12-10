{{-- Folder, FolderOpen and FileCode icons from Gravity UI Icons (MIT). See packages/blade/NOTICE. --}}
@php($icons = [
    'folder' => 'm6.44 4.06.439.44H12.5A1.5 1.5 0 0 1 14 6v5a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 2 11V4.5A1.5 1.5 0 0 1 3.5 3h1.257a1.5 1.5 0 0 1 1.061.44zM.5 4.5a3 3 0 0 1 3-3h1.257a3 3 0 0 1 2.122.879L7.5 3h5a3 3 0 0 1 3 3v5a3 3 0 0 1-3 3h-9a3 3 0 0 1-3-3zm4.25 2a.75.75 0 0 0 0 1.5h6.5a.75.75 0 0 0 0-1.5z',
    'open-folder' => 'm6.379 4.5-.44-.44-.621-.62A1.5 1.5 0 0 0 4.258 3H3a1.5 1.5 0 0 0-1.5 1.5v5.25l1.376-2.293A3 3 0 0 1 5.45 6h7.05A1.5 1.5 0 0 0 11 4.5zM14 6.026V6a3 3 0 0 0-3-3H7l-.621-.621A3 3 0 0 0 4.257 1.5H3a3 3 0 0 0-3 3V11a3 3 0 0 0 3 3h8.301a3 3 0 0 0 2.573-1.457l1.791-2.985A2.35 2.35 0 0 0 14 6.026M10 12.5h1.301a1.5 1.5 0 0 0 1.287-.728l1.791-2.986 1.286.772-1.286-.772a.85.85 0 0 0-.728-1.286H5.449a1.5 1.5 0 0 0-1.287.728l-1.791 2.986a.85.85 0 0 0 .728 1.286z',
    'code' => 'M5 13.5h6a1.5 1.5 0 0 0 1.5-1.5V7.243a1.5 1.5 0 0 0-.44-1.061L8.819 2.939a1.5 1.5 0 0 0-1.06-.439H5A1.5 1.5 0 0 0 3.5 4v8A1.5 1.5 0 0 0 5 13.5m9-6.257a3 3 0 0 0-.879-2.122L9.88 1.88A3 3 0 0 0 7.757 1H5a3 3 0 0 0-3 3v8a3 3 0 0 0 3 3h6a3 3 0 0 0 3-3zM8.72 10.53a.75.75 0 0 1 0-1.06l.97-.97-.97-.97a.75.75 0 0 1 1.06-1.06l1.5 1.5a.75.75 0 0 1 0 1.06l-1.5 1.5a.75.75 0 0 1-1.06 0m-1.44-3a.75.75 0 0 0-1.06-1.06l-1.5 1.5a.75.75 0 0 0 0 1.06l1.5 1.5a.75.75 0 1 0 1.06-1.06l-.97-.97z',
])

<style>
    .jds-file-tree__icon :is(.file-tree-folder-closed, .file-tree-folder-open),
    .jds-file-tree__item[aria-expanded] .file-tree-file { display: none; }
    .jds-file-tree__item[aria-expanded="false"] .file-tree-folder-closed,
    .jds-file-tree__item[aria-expanded="true"] .file-tree-folder-open { display: inline; }
</style>

<x-jds::file-tree draggable selection-mode="multiple" aria-label="Draggable file tree" empty-text="No files" style="width: min(100%, 18.75rem);">
    <x-jds::file-tree.item item-key="src" title="src" expanded>
        <x-slot:icon><svg viewBox="0 0 16 16" fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"><path class="file-tree-file" d="{{ $icons['code'] }}" /><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
        <x-jds::file-tree.item item-key="src/components" title="components" expanded>
            <x-slot:icon><svg viewBox="0 0 16 16" fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"><path class="file-tree-file" d="{{ $icons['code'] }}" /><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
            <x-jds::file-tree.item item-key="src/components/button.tsx" title="button.tsx">
                <x-slot:icon><svg viewBox="0 0 16 16" fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"><path class="file-tree-file" d="{{ $icons['code'] }}" /><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
            </x-jds::file-tree.item>
            <x-jds::file-tree.item item-key="src/components/card.tsx" title="card.tsx">
                <x-slot:icon><svg viewBox="0 0 16 16" fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"><path class="file-tree-file" d="{{ $icons['code'] }}" /><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
            </x-jds::file-tree.item>
            <x-jds::file-tree.item item-key="src/components/modal.tsx" title="modal.tsx">
                <x-slot:icon><svg viewBox="0 0 16 16" fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"><path class="file-tree-file" d="{{ $icons['code'] }}" /><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
            </x-jds::file-tree.item>
        </x-jds::file-tree.item>
        <x-jds::file-tree.item item-key="src/utils" title="utils" expanded>
            <x-slot:icon><svg viewBox="0 0 16 16" fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"><path class="file-tree-file" d="{{ $icons['code'] }}" /><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
            <x-jds::file-tree.item item-key="src/utils/compose.ts" title="compose.ts">
                <x-slot:icon><svg viewBox="0 0 16 16" fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"><path class="file-tree-file" d="{{ $icons['code'] }}" /><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
            </x-jds::file-tree.item>
            <x-jds::file-tree.item item-key="src/utils/cn.ts" title="cn.ts">
                <x-slot:icon><svg viewBox="0 0 16 16" fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"><path class="file-tree-file" d="{{ $icons['code'] }}" /><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
            </x-jds::file-tree.item>
        </x-jds::file-tree.item>
        <x-jds::file-tree.item item-key="src/index.ts" title="index.ts">
            <x-slot:icon><svg viewBox="0 0 16 16" fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"><path class="file-tree-file" d="{{ $icons['code'] }}" /><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
        </x-jds::file-tree.item>
    </x-jds::file-tree.item>
    <x-jds::file-tree.item item-key="package.json" title="package.json">
        <x-slot:icon><svg viewBox="0 0 16 16" fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"><path class="file-tree-file" d="{{ $icons['code'] }}" /><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
    </x-jds::file-tree.item>
    <x-jds::file-tree.item item-key="tsconfig.json" title="tsconfig.json">
        <x-slot:icon><svg viewBox="0 0 16 16" fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"><path class="file-tree-file" d="{{ $icons['code'] }}" /><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
    </x-jds::file-tree.item>
    <x-jds::file-tree.item item-key="README.md" title="README.md">
        <x-slot:icon><svg viewBox="0 0 16 16" fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"><path class="file-tree-file" d="{{ $icons['code'] }}" /><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
    </x-jds::file-tree.item>
</x-jds::file-tree>
