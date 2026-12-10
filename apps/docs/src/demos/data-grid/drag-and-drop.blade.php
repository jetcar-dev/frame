@php
    $statusColors = ['To Do' => 'default', 'In Progress' => 'warning', 'Done' => 'success'];
    $priorityColors = ['High' => 'danger', 'Medium' => 'warning', 'Low' => 'default'];
    $chip = fn ($label, $color) => new \Illuminate\Support\HtmlString(\Illuminate\View\Compilers\BladeCompiler::render(
        '<x-jds::chip :color="$color" variant="soft" size="sm">{{ $label }}</x-jds::chip>', compact('label', 'color')));
    $columns = [
        ['id'=>'task', 'header'=>'Task', 'isRowHeader'=>true],
        ['id'=>'priority', 'header'=>'Priority', 'cell'=>fn ($row) => $chip($row['priority'], $priorityColors[$row['priority']])],
        ['id'=>'owner', 'header'=>'Assignee'],
        ['id'=>'status', 'header'=>'Status', 'cell'=>fn ($row) => $chip($row['status'], $statusColors[$row['status']])],
    ];
    $rows = array_map(fn ($entry) => array_combine(['id','task','priority','owner','status'], $entry), [
        [1,'Design system audit','High','Olivia','In Progress'],
        [2,'API rate limiting','High','Jackson','To Do'],
        [3,'Onboarding flow redesign','Medium','Isabella','In Progress'],
        [4,'Database migration script','High','William','To Do'],
        [5,'Unit test coverage report','Low','Sofia','Done'],
        [6,'Performance profiling','Medium','Liam','To Do'],
        [7,'Accessibility audit','Medium','Emma','In Progress'],
        [8,'CI pipeline optimization','Low','Noah','Done'],
    ]);
@endphp

<style>
    .demo-tasks { display:grid; gap:.75rem; width:100%; min-width:0; max-width:48rem; }
    .demo-tasks p { margin:0; color:var(--jds-muted); font-size:.875rem; line-height:1.25rem; }
</style>
<div class="demo-tasks">
    <p id="reorder-instructions">Drag rows to reorder. Use keyboard (Enter to grab, arrows to move, Enter to drop).</p>
    <x-jds::data-grid :columns="$columns" :rows="$rows" allows-reordering aria-label="Tasks"
        aria-describedby="reorder-instructions" style="min-width:500px" />
</div>
