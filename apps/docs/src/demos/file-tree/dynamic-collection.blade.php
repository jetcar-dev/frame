@php($groups = [
    'apps' => ['frontend' => ['layout.tsx', 'page.tsx', 'globals.css'], 'api' => ['index.ts', 'routes.ts']],
    'packages' => ['react' => ['index.ts', 'package.json']],
])

<x-jds::file-tree aria-label="프로젝트 파일 목록" :default-expanded-keys="['apps', 'packages', 'apps/frontend', 'packages/react']"
    style="width: min(100%, 18.75rem); max-height: 23.75rem;">
    @foreach ($groups as $group => $folders)
        <x-jds::file-tree.item :item-key="$group" :title="$group">
            @foreach ($folders as $folder => $files)
                <x-jds::file-tree.item :item-key="$group.'/'.$folder" :title="$folder">
                    @foreach ($files as $file)
                        <x-jds::file-tree.item :item-key="$group.'/'.$folder.'/'.$file" :title="$file" />
                    @endforeach
                </x-jds::file-tree.item>
            @endforeach
        </x-jds::file-tree.item>
    @endforeach
    @foreach (['README.md', 'AGENTS.md', 'package.json'] as $file)
        <x-jds::file-tree.item :item-key="$file" :title="$file" />
    @endforeach
</x-jds::file-tree>
