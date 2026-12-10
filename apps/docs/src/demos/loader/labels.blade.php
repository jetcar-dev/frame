<div class="loader-labels">
    @foreach ([
        'classic' => 'Fetching results', 'scan' => 'Reading report.pdf',
        'grid' => 'Running 3 of 5 steps', 'shuffle' => 'Organizing your notes',
        'wave' => 'Listening', 'sparkle' => 'Brainstorming ideas',
        'atom' => 'Reasoning through options', 'morph' => 'Drafting a plan',
        'helix' => 'Planning next steps', 'twist' => 'Solving the equation',
    ] as $variant => $label)
        <x-jds::loader :$variant :$label size="sm" />
    @endforeach
</div>
<style>.loader-labels { display:flex; flex-direction:column; gap:12px; }</style>
