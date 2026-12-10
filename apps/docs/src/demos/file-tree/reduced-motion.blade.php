<x-jds::file-tree reduce-motion aria-label="프로젝트 구조" style="width: min(100%, 20rem); max-height: 26.25rem;">
    <x-jds::file-tree.item title="apps" expanded>
        <x-jds::file-tree.item title="frontend" expanded>
            <x-jds::file-tree.item title="package.json" />
            <x-jds::file-tree.item title="tsconfig.json" />
            <x-jds::file-tree.item title="src">
                <x-jds::file-tree.item title="app">
                    <x-jds::file-tree.item title="layout.tsx" />
                    <x-jds::file-tree.item title="page.tsx" />
                </x-jds::file-tree.item>
            </x-jds::file-tree.item>
        </x-jds::file-tree.item>
        <x-jds::file-tree.item title="api" expanded>
            <x-jds::file-tree.item title="package.json" />
            <x-jds::file-tree.item title="src">
                <x-jds::file-tree.item title="index.ts" />
                <x-jds::file-tree.item title="routes.ts" />
            </x-jds::file-tree.item>
        </x-jds::file-tree.item>
    </x-jds::file-tree.item>
    <x-jds::file-tree.item title="packages" expanded>
        <x-jds::file-tree.item title="react" expanded>
            <x-jds::file-tree.item title="package.json" />
            <x-jds::file-tree.item title="src">
                <x-jds::file-tree.item title="components">
                    <x-jds::file-tree.item title="index.ts" />
                </x-jds::file-tree.item>
            </x-jds::file-tree.item>
        </x-jds::file-tree.item>
    </x-jds::file-tree.item>
    <x-jds::file-tree.item title=".claude" expanded>
        <x-jds::file-tree.item title="skills">
            <x-jds::file-tree.item title="ui-design">
                <x-jds::file-tree.item title="SKILL.md" />
            </x-jds::file-tree.item>
        </x-jds::file-tree.item>
    </x-jds::file-tree.item>
    <x-jds::file-tree.item title="README.md" />
    <x-jds::file-tree.item title="AGENTS.md" />
    <x-jds::file-tree.item title="package.json" />
    <x-jds::file-tree.item title="tsconfig.json" />
</x-jds::file-tree>
