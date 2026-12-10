<div style="display:flex;width:100%;flex-direction:column;gap:24px">
    <x-jds::reasoning id="agent-run" default-expanded status="streaming" collapse-delay="Infinity">
        <x-jds::reasoning.trigger />
        <x-jds::reasoning.content>
            <x-jds::chain-of-thought>
                <x-jds::chain-of-thought.step status="complete"><x-jds::chain-of-thought.step-title>Read the project files</x-jds::chain-of-thought.step-title></x-jds::chain-of-thought.step>
                <x-jds::chain-of-thought.step id="agent-task" status="active"><x-jds::chain-of-thought.step-title>Build the login page</x-jds::chain-of-thought.step-title></x-jds::chain-of-thought.step>
                <x-jds::chain-of-thought.step status="pending"><x-jds::chain-of-thought.step-title>Run the checks</x-jds::chain-of-thought.step-title></x-jds::chain-of-thought.step>
            </x-jds::chain-of-thought>
        </x-jds::reasoning.content>
    </x-jds::reasoning>
    <div style="display:flex;flex-wrap:wrap;gap:8px">
        <x-jds::button size="sm" variant="secondary" onclick="document.getElementById('agent-task').status = 'complete'">Complete step</x-jds::button>
        <x-jds::button size="sm" variant="secondary" onclick="document.getElementById('agent-run').status = 'stopped'">Stop</x-jds::button>
        <x-jds::button size="sm" variant="secondary" onclick="document.getElementById('agent-run').status = 'streaming'; document.getElementById('agent-task').status = 'active'">Resume</x-jds::button>
        <x-jds::button size="sm" variant="secondary" onclick="const run = document.getElementById('agent-run'); run.isExpanded = !run.isExpanded">Toggle</x-jds::button>
    </div>
</div>
