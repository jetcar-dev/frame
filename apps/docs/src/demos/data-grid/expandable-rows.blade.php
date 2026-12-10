@php
    $labels = ['folder' => 'Folder', 'text' => 'Text', 'image' => 'Image', 'pdf' => 'PDF'];
    $colors = ['folder' => 'warning', 'text' => 'default', 'image' => 'accent', 'pdf' => 'danger'];
    $columns = [
        ['id' => 'name', 'header' => 'Name', 'width' => '46%', 'isRowHeader' => true,
            'cell' => fn ($row) => new \Illuminate\Support\HtmlString(\Illuminate\View\Compilers\BladeCompiler::render(
                '<span class="demo-files-name"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-linejoin="round" aria-hidden="true"
                    @if ($type === "folder") style="color:var(--jds-warning)" @endif>
                    @if ($type === "folder")<path d="M2 4h5l1 2h6v7H2z"/>@else<path d="M4 2h5l3 3v9H4zM9 2v3h3M6 8h4m-4 2h4"/>@endif</svg><span>{{ $name }}</span></span>', $row))],
        ['id' => 'type', 'header' => 'Type', 'width' => '18%',
            'cell' => fn ($row) => new \Illuminate\Support\HtmlString(\Illuminate\View\Compilers\BladeCompiler::render(
                '<x-jds::chip :color="$color" size="sm" variant="soft">{{ $label }}</x-jds::chip>', ['color' => $colors[$row['type']], 'label' => $labels[$row['type']]]))],
        ['id' => 'size', 'header' => 'Size', 'width' => '14%', 'cellClass' => 'demo-files-meta'],
        ['id' => 'modified', 'header' => 'Date Modified', 'width' => '22%', 'cellClass' => 'demo-files-meta'],
    ];
    $rows = [
        ['id' => 'docs', 'name' => 'Documents', 'type' => 'folder', 'size' => '3 items', 'modified' => 'Oct 20, 2025', 'children' => [
            ['id' => 'alpha', 'name' => 'Project Alpha', 'type' => 'folder', 'size' => '2 items', 'modified' => 'Aug 2, 2025', 'children' => [
                ['id' => 'spec', 'name' => 'Spec.pdf', 'type' => 'pdf', 'size' => '250 KB', 'modified' => 'Jun 3, 2025'],
                ['id' => 'notes', 'name' => 'Project Notes.md', 'type' => 'text', 'size' => '24 KB', 'modified' => 'Aug 2, 2025'],
            ]],
            ['id' => 'meeting', 'name' => 'Meeting Notes.md', 'type' => 'text', 'size' => '12 KB', 'modified' => 'Sep 14, 2025'],
        ]],
        ['id' => 'photos', 'name' => 'Photos', 'type' => 'folder', 'size' => '2 items', 'modified' => 'Feb 3, 2026', 'children' => [
            ['id' => 'cover', 'name' => 'Cover.jpg', 'type' => 'image', 'size' => '1.2 MB', 'modified' => 'Feb 3, 2026'],
            ['id' => 'logo', 'name' => 'Logo.png', 'type' => 'image', 'size' => '82 KB', 'modified' => 'Feb 1, 2026'],
        ]],
        ['id' => 'readme', 'name' => 'readme.txt', 'type' => 'text', 'size' => '4 KB', 'modified' => 'Mar 1, 2026'],
    ];
@endphp

<style>
    .demo-files { max-width:48rem; }
    .demo-files [data-slot="table-cell"] { height:3.0625rem; }
    .demo-files-name { display:flex; align-items:center; gap:.5rem; min-width:0; font-weight:500; }
    .demo-files-name svg { flex:none; color:var(--jds-muted); }
    .demo-files-name span { overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
    .demo-files .demo-files-meta { color:var(--jds-muted); font-variant-numeric:tabular-nums; white-space:nowrap; }
</style>

<x-jds::data-grid root-class="demo-files" :columns="$columns" :rows="$rows" :expanded-keys="['docs']"
    aria-label="Project files" style="min-width:660px" />

