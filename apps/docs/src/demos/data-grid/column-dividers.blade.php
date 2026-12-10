@php
    $columns = [
        ['id'=>'name', 'header'=>'Name', 'isRowHeader'=>true],
        ['id'=>'role', 'header'=>'Role'],
        ['id'=>'email', 'header'=>'Email'],
    ];
    $rows = [
        ['id'=>1, 'name'=>'Kate Moore', 'role'=>'CEO', 'email'=>'kate@acme.com'],
        ['id'=>2, 'name'=>'John Smith', 'role'=>'CTO', 'email'=>'john@acme.com'],
        ['id'=>3, 'name'=>'Sara Johnson', 'role'=>'CMO', 'email'=>'sara@acme.com'],
    ];
@endphp
<x-jds::data-grid id="divided-grid" :columns="$columns" :rows="$rows" show-column-dividers aria-label="Team members with column dividers" />
