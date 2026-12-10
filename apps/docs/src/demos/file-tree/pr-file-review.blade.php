@php($icons = [
    'folder' => 'M3 7a2 2 0 0 1 2-2h5l2 2h7a2 2 0 0 1 2 2v10H3z',
    'open-folder' => 'M3 18V7a2 2 0 0 1 2-2h5l2 2h6a2 2 0 0 1 2 2v1M3 19l3-8h15l-3 8z',
    'code' => 'M5 3h9l5 5v13H5zM14 3v5h5m-9 4-2 2 2 2m4-4 2 2-2 2',
    'config' => 'M5 3h9l5 5v13H5zM14 3v5h5m-8 4c-2 0-1 2-3 2 2 0 1 2 3 2m2-4c2 0 1 2 3 2-2 0-1 2-3 2',
])

<style>
    .jds-file-tree__icon .file-tree-folder-open,
    .jds-file-tree__item[data-expanded="true"] .file-tree-folder-closed { display: none; }
    .jds-file-tree__item[data-expanded="true"] .file-tree-folder-open { display: inline; }
</style>

<div style="display: grid; gap: .75rem; width: min(100%, 19.375rem);">
    <div style="display: flex; align-items: center; gap: .75rem; padding-inline: .5rem;">
        <x-jds::search-field style="flex: 1; min-width: 0;">
            <x-jds::search-field.group>
                <x-jds::search-field.search-icon />
                <x-jds::search-field.input id="pr-file-query" aria-label="파일 이름 검색" placeholder="파일 검색…" style="min-width: 0; width: 100%;" />
                <x-jds::search-field.clear-button />
            </x-jds::search-field.group>
        </x-jds::search-field>
        <x-jds::dropdown>
            <x-jds::button variant="secondary" is-icon-only aria-label="파일 확장자">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M6 12h12m-8 6h4" /></svg>
            </x-jds::button>
            <x-jds::dropdown.popover style="min-width: 13.125rem;">
                <x-jds::dropdown.menu id="pr-file-extensions" selection-mode="multiple"
                    :default-selected-keys="['.jsonc', '.ts', '.tsx']">
                    <x-jds::dropdown.section>
                        <x-jds::dropdown.section-header>파일 확장자</x-jds::dropdown.section-header>
                        @foreach (['.jsonc', '.ts', '.tsx'] as $extension)
                            <x-jds::dropdown.item :id="$extension">
                                <x-jds::dropdown.item-indicator />
                                <x-jds::label>{{ $extension }}</x-jds::label>
                            </x-jds::dropdown.item>
                        @endforeach
                    </x-jds::dropdown.section>
                    <x-jds::separator />
                    <x-jds::dropdown.section>
                        <x-jds::dropdown.item id="deleted-files">
                            <x-jds::label>삭제된 파일</x-jds::label>
                            <x-jds::dropdown.item-indicator />
                        </x-jds::dropdown.item>
                        <x-jds::dropdown.item id="viewed-files">
                            <x-jds::label>확인한 파일</x-jds::label>
                            <x-jds::dropdown.item-indicator />
                        </x-jds::dropdown.item>
                    </x-jds::dropdown.section>
                </x-jds::dropdown.menu>
            </x-jds::dropdown.popover>
        </x-jds::dropdown>
    </div>

    <x-jds::file-tree id="pr-file-tree" aria-label="변경된 파일" show-guide-lines="hover"
        empty-text="일치하는 파일이 없습니다." style="max-height: 26.25rem;">
        <x-jds::file-tree.item title="apps" expanded>
            <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
            <x-jds::file-tree.item title="api" expanded>
                <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
                <x-jds::file-tree.item title="src" expanded>
                    <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
                    <x-jds::file-tree.item title="lib" folder>
                        <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
                    </x-jds::file-tree.item>
                    <x-jds::file-tree.item title="routes" folder>
                        <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
                    </x-jds::file-tree.item>
                    <x-jds::file-tree.item title="tests" expanded>
                        <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
                        <x-jds::file-tree.item title="middlewares" expanded>
                            <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
                            <x-jds::file-tree.item title="cliAuthMiddleware.spec.ts" data-extension=".ts">
                                <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['code'] }}" /></svg></x-slot:icon>
                            </x-jds::file-tree.item>
                        </x-jds::file-tree.item>
                        <x-jds::file-tree.item title="routes" expanded>
                            <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
                            <x-jds::file-tree.item title="license-key.spec.ts" data-extension=".ts">
                                <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['code'] }}" /></svg></x-slot:icon>
                            </x-jds::file-tree.item>
                        </x-jds::file-tree.item>
                        <x-jds::file-tree.item title="services" expanded>
                            <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
                            <x-jds::file-tree.item title="projectService.spec.ts" data-extension=".ts">
                                <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['code'] }}" /></svg></x-slot:icon>
                            </x-jds::file-tree.item>
                        </x-jds::file-tree.item>
                        <x-jds::file-tree.item title="utils" expanded>
                            <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
                            <x-jds::file-tree.item title="email.spec.ts" data-extension=".ts">
                                <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['code'] }}" /></svg></x-slot:icon>
                            </x-jds::file-tree.item>
                        </x-jds::file-tree.item>
                    </x-jds::file-tree.item>
                    <x-jds::file-tree.item title="auth.ts" data-extension=".ts">
                        <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['code'] }}" /></svg></x-slot:icon>
                    </x-jds::file-tree.item>
                    <x-jds::file-tree.item title="index.ts" data-extension=".ts">
                        <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['code'] }}" /></svg></x-slot:icon>
                    </x-jds::file-tree.item>
                    <x-jds::file-tree.item title="openapi.ts" data-extension=".ts">
                        <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['code'] }}" /></svg></x-slot:icon>
                    </x-jds::file-tree.item>
                </x-jds::file-tree.item>
                <x-jds::file-tree.item title="wrangler.jsonc" data-extension=".jsonc">
                    <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['config'] }}" /></svg></x-slot:icon>
                </x-jds::file-tree.item>
            </x-jds::file-tree.item>
            <x-jds::file-tree.item title="frontend/src" expanded>
                <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
                <x-jds::file-tree.item title="app" expanded>
                    <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
                    <x-jds::file-tree.item title="dashboard" folder>
                        <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
                    </x-jds::file-tree.item>
                    <x-jds::file-tree.item title="invite/[token]" folder>
                        <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
                    </x-jds::file-tree.item>
                </x-jds::file-tree.item>
                <x-jds::file-tree.item title="components" expanded>
                    <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
                    <x-jds::file-tree.item title="dashboard" expanded>
                        <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
                        <x-jds::file-tree.item title="dashboard-sidebar.tsx" data-extension=".tsx">
                            <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['code'] }}" /></svg></x-slot:icon>
                        </x-jds::file-tree.item>
                    </x-jds::file-tree.item>
                    <x-jds::file-tree.item title="license-keys" expanded>
                        <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
                        <x-jds::file-tree.item title="create-license-key-modal.tsx" data-extension=".tsx">
                            <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['code'] }}" /></svg></x-slot:icon>
                        </x-jds::file-tree.item>
                    </x-jds::file-tree.item>
                    <x-jds::file-tree.item title="teams" expanded>
                        <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
                        <x-jds::file-tree.item title="team-name-editor.tsx" data-extension=".tsx">
                            <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['code'] }}" /></svg></x-slot:icon>
                        </x-jds::file-tree.item>
                    </x-jds::file-tree.item>
                </x-jds::file-tree.item>
                <x-jds::file-tree.item title="lib" expanded>
                    <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path class="file-tree-folder-closed" d="{{ $icons['folder'] }}" /><path class="file-tree-folder-open" d="{{ $icons['open-folder'] }}" /></svg></x-slot:icon>
                    <x-jds::file-tree.item title="license-key-api.ts" data-extension=".ts">
                        <x-slot:icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['code'] }}" /></svg></x-slot:icon>
                    </x-jds::file-tree.item>
                </x-jds::file-tree.item>
            </x-jds::file-tree.item>
        </x-jds::file-tree.item>
    </x-jds::file-tree>
</div>

<script type="module">
    const tree = document.getElementById('pr-file-tree');
    const menu = document.getElementById('pr-file-extensions');
    const search = document.getElementById('pr-file-query');
    const slot = name => '[data-slot="file-tree-' + name + '"]';

    function readEntries(container) {
        return Array.from(container.querySelectorAll(':scope > ' + slot('node')), node => {
            const row = node.querySelector(slot('item'));
            const group = node.querySelector(slot('children'));
            return {
                node, group, children: readEntries(group), extension: row.dataset.extension,
                name: row.querySelector(slot('label')).textContent.trim().toLowerCase(),
            };
        });
    }

    const files = readEntries(tree);
    let extensions = new Set(['.jsonc', '.ts', '.tsx']);

    function filterFiles() {
        const query = search.value.trim().toLowerCase();
        function update(container, entries) {
            let matches = false;
            for (const entry of entries) {
                const show = entry.children.length
                    ? update(entry.group, entry.children)
                    : entry.name.includes(query) && (!entry.extension || extensions.has(entry.extension));
                if (show) {
                    container.append(entry.node);
                    matches = true;
                } else {
                    entry.node.remove();
                }
            }
            return matches;
        }
        update(tree, files);
    }

    search.addEventListener('input', filterFiles);
    menu.addEventListener('selectionchange', event => {
        extensions = new Set(event.detail.selectedKeys);
        filterFiles();
    });
</script>
