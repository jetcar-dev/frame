<div id="agent-trace" style="display:flex;width:100%;flex-direction:column;gap:12px">
    <x-jds::reasoning id="trace-thought" default-expanded collapse-delay="Infinity" duration="2s" status="streaming">
        <x-jds::reasoning.trigger />
        <x-jds::reasoning.content><x-jds::reasoning.text id="trace-text" /></x-jds::reasoning.content>
    </x-jds::reasoning>
    <x-jds::reasoning id="trace-group-0" default-expanded collapse-delay="Infinity" status="streaming" hidden>
        <x-jds::reasoning.trigger><x-jds::reasoning.loader /><x-jds::reasoning.label id="trace-label-0">Exploring files</x-jds::reasoning.label><x-jds::reasoning.indicator /></x-jds::reasoning.trigger>
        <x-jds::reasoning.content><x-jds::chain-of-thought>
            <x-jds::chain-of-thought.step id="trace-step-0-0" status="pending" hidden>
                <x-slot:indicator><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M5 13.5h6a1.5 1.5 0 0 0 1.5-1.5V7.243a1.5 1.5 0 0 0-.44-1.061L8.819 2.939a1.5 1.5 0 0 0-1.06-.439H5A1.5 1.5 0 0 0 3.5 4v8A1.5 1.5 0 0 0 5 13.5m9-6.257a3 3 0 0 0-.879-2.122L9.88 1.88A3 3 0 0 0 7.757 1H5a3 3 0 0 0-3 3v8a3 3 0 0 0 3 3h6a3 3 0 0 0 3-3zM5 8.25a.75.75 0 0 1 .75-.75h4.5a.75.75 0 0 1 0 1.5h-4.5A.75.75 0 0 1 5 8.25m.75 2.25a.75.75 0 0 0 0 1.5h2.5a.75.75 0 0 0 0-1.5z" clip-rule="evenodd"></path></svg></x-slot:indicator>
                <x-jds::chain-of-thought.step-title>Read app/layout.tsx</x-jds::chain-of-thought.step-title>
            </x-jds::chain-of-thought.step>
            <x-jds::chain-of-thought.step id="trace-step-0-1" status="pending" hidden>
                <x-slot:indicator><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M5 13.5h6a1.5 1.5 0 0 0 1.5-1.5V7.243a1.5 1.5 0 0 0-.44-1.061L8.819 2.939a1.5 1.5 0 0 0-1.06-.439H5A1.5 1.5 0 0 0 3.5 4v8A1.5 1.5 0 0 0 5 13.5m9-6.257a3 3 0 0 0-.879-2.122L9.88 1.88A3 3 0 0 0 7.757 1H5a3 3 0 0 0-3 3v8a3 3 0 0 0 3 3h6a3 3 0 0 0 3-3zM5 8.25a.75.75 0 0 1 .75-.75h4.5a.75.75 0 0 1 0 1.5h-4.5A.75.75 0 0 1 5 8.25m.75 2.25a.75.75 0 0 0 0 1.5h2.5a.75.75 0 0 0 0-1.5z" clip-rule="evenodd"></path></svg></x-slot:indicator>
                <x-jds::chain-of-thought.step-title>Read app/globals.css</x-jds::chain-of-thought.step-title>
            </x-jds::chain-of-thought.step>
            <x-jds::chain-of-thought.step id="trace-step-0-2" status="pending" hidden>
                <x-slot:indicator><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M5 13.5h6a1.5 1.5 0 0 0 1.5-1.5V7.243a1.5 1.5 0 0 0-.44-1.061L8.819 2.939a1.5 1.5 0 0 0-1.06-.439H5A1.5 1.5 0 0 0 3.5 4v8A1.5 1.5 0 0 0 5 13.5m9-6.257a3 3 0 0 0-.879-2.122L9.88 1.88A3 3 0 0 0 7.757 1H5a3 3 0 0 0-3 3v8a3 3 0 0 0 3 3h6a3 3 0 0 0 3-3zM5 8.25a.75.75 0 0 1 .75-.75h4.5a.75.75 0 0 1 0 1.5h-4.5A.75.75 0 0 1 5 8.25m.75 2.25a.75.75 0 0 0 0 1.5h2.5a.75.75 0 0 0 0-1.5z" clip-rule="evenodd"></path></svg></x-slot:indicator>
                <x-jds::chain-of-thought.step-title>Read components/ui/input.tsx</x-jds::chain-of-thought.step-title>
                <x-jds::chain-of-thought.step-description>Exports Input and Label</x-jds::chain-of-thought.step-description>
            </x-jds::chain-of-thought.step>
        </x-jds::chain-of-thought></x-jds::reasoning.content>
    </x-jds::reasoning>
    <x-jds::reasoning id="trace-group-1" default-expanded collapse-delay="Infinity" status="streaming" hidden>
        <x-jds::reasoning.trigger><x-jds::reasoning.loader /><x-jds::reasoning.label id="trace-label-1">Editing files</x-jds::reasoning.label><x-jds::reasoning.indicator /></x-jds::reasoning.trigger>
        <x-jds::reasoning.content><x-jds::chain-of-thought>
            <x-jds::chain-of-thought.step id="trace-step-1-0" status="pending" hidden>
                <x-slot:indicator><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M12.5 12a1.5 1.5 0 0 1-1.5 1.5H5A1.5 1.5 0 0 1 3.5 12V4A1.5 1.5 0 0 1 5 2.5h2.757a1.5 1.5 0 0 1 1.061.44l3.243 3.242a1.5 1.5 0 0 1 .439 1.06zm.621-6.879A3 3 0 0 1 14 7.243V12a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3V4a3 3 0 0 1 3-3h2.757a3 3 0 0 1 2.122.879zM8.75 6.75a.75.75 0 0 0-1.5 0v1.5h-1.5a.75.75 0 0 0 0 1.5h1.5v1.5a.75.75 0 0 0 1.5 0v-1.5h1.5a.75.75 0 0 0 0-1.5h-1.5z" clip-rule="evenodd"></path></svg></x-slot:indicator>
                <x-jds::chain-of-thought.step-title>Created app/login/page.tsx</x-jds::chain-of-thought.step-title>
                <x-jds::chain-of-thought.step-description>Email and password fields</x-jds::chain-of-thought.step-description>
            </x-jds::chain-of-thought.step>
            <x-jds::chain-of-thought.step id="trace-step-1-1" status="pending" hidden>
                <x-slot:indicator><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M6.169 6.331a3 3 0 0 0-.833 1.6l-.338 1.912a1 1 0 0 0 1.159 1.159l1.912-.338a3 3 0 0 0 1.6-.833l3.07-3.07 2-2A.9.9 0 0 0 15 4.13 3.13 3.13 0 0 0 11.87 1a.9.9 0 0 0-.632.262l-2 2zm3.936-1.814L7.229 7.392a1.5 1.5 0 0 0-.416.8L6.6 9.4l1.208-.213.057-.01a1.5 1.5 0 0 0 .743-.406l2.875-2.876a1.63 1.63 0 0 0-1.378-1.378m2.558.199a3.14 3.14 0 0 0-1.379-1.38l.82-.82a1.63 1.63 0 0 1 1.38 1.38zM8 2.25a.75.75 0 0 0-.75-.75H4.5a3 3 0 0 0-3 3v7a3 3 0 0 0 3 3h7a3 3 0 0 0 3-3V8.75a.75.75 0 0 0-1.5 0v2.75a1.5 1.5 0 0 1-1.5 1.5h-7A1.5 1.5 0 0 1 3 11.5v-7A1.5 1.5 0 0 1 4.5 3h2.75A.75.75 0 0 0 8 2.25" clip-rule="evenodd"></path></svg></x-slot:indicator>
                <x-jds::chain-of-thought.step-title>Updated app/layout.tsx</x-jds::chain-of-thought.step-title>
                <x-jds::chain-of-thought.step-description>Linked the login page from the header</x-jds::chain-of-thought.step-description>
            </x-jds::chain-of-thought.step>
        </x-jds::chain-of-thought></x-jds::reasoning.content>
    </x-jds::reasoning>
    <x-jds::reasoning id="trace-group-2" default-expanded collapse-delay="Infinity" status="streaming" hidden>
        <x-jds::reasoning.trigger><x-jds::reasoning.loader /><x-jds::reasoning.label id="trace-label-2">Running checks</x-jds::reasoning.label><x-jds::reasoning.indicator /></x-jds::reasoning.trigger>
        <x-jds::reasoning.content><x-jds::chain-of-thought>
            <x-jds::chain-of-thought.step id="trace-step-2-0" status="pending" hidden>
                <x-slot:indicator><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M12 3.5H4A1.5 1.5 0 0 0 2.5 5v6A1.5 1.5 0 0 0 4 12.5h8a1.5 1.5 0 0 0 1.5-1.5V5A1.5 1.5 0 0 0 12 3.5M4 2a3 3 0 0 0-3 3v6a3 3 0 0 0 3 3h8a3 3 0 0 0 3-3V5a3 3 0 0 0-3-3zm.47 8.53a.75.75 0 0 1 0-1.06L5.94 8 4.47 6.53a.75.75 0 0 1 1.06-1.06l2 2a.75.75 0 0 1 0 1.06l-2 2a.75.75 0 0 1-1.06 0M8.75 9.5a.75.75 0 0 0 0 1.5h2.5a.75.75 0 0 0 0-1.5z" clip-rule="evenodd"></path></svg></x-slot:indicator>
                <x-jds::chain-of-thought.step-title>Ran the type check</x-jds::chain-of-thought.step-title>
                <x-jds::chain-of-thought.step-description>No errors</x-jds::chain-of-thought.step-description>
            </x-jds::chain-of-thought.step>
            <x-jds::chain-of-thought.step id="trace-step-2-1" status="pending" hidden>
                <x-slot:indicator><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M12 3.5H4A1.5 1.5 0 0 0 2.5 5v6A1.5 1.5 0 0 0 4 12.5h8a1.5 1.5 0 0 0 1.5-1.5V5A1.5 1.5 0 0 0 12 3.5M4 2a3 3 0 0 0-3 3v6a3 3 0 0 0 3 3h8a3 3 0 0 0 3-3V5a3 3 0 0 0-3-3zm.47 8.53a.75.75 0 0 1 0-1.06L5.94 8 4.47 6.53a.75.75 0 0 1 1.06-1.06l2 2a.75.75 0 0 1 0 1.06l-2 2a.75.75 0 0 1-1.06 0M8.75 9.5a.75.75 0 0 0 0 1.5h2.5a.75.75 0 0 0 0-1.5z" clip-rule="evenodd"></path></svg></x-slot:indicator>
                <x-jds::chain-of-thought.step-title>Ran the linter</x-jds::chain-of-thought.step-title>
                <x-jds::chain-of-thought.step-description>No warnings</x-jds::chain-of-thought.step-description>
            </x-jds::chain-of-thought.step>
        </x-jds::chain-of-thought></x-jds::reasoning.content>
    </x-jds::reasoning>
</div>
<script>
    // This example simulates streamed text and tool updates; your application supplies the real updates.
    const trace = document.getElementById('agent-trace');
    const thought = document.getElementById('trace-thought');
    const words = 'The user wants a login page. I will check the layout and the existing form components first, then build the page with them.'.split(/(?<= )/);
    const groups = [
    {
        "active": "Exploring files",
        "title": "Explored 3 files",
        "steps": [
            [
                "Reading app/layout.tsx",
                "Read app/layout.tsx"
            ],
            [
                "Reading app/globals.css",
                "Read app/globals.css"
            ],
            [
                "Reading components/ui/input.tsx",
                "Read components/ui/input.tsx",
                "Exports Input and Label"
            ]
        ]
    },
    {
        "active": "Editing files",
        "title": "Edited 2 files",
        "steps": [
            [
                "Creating app/login/page.tsx",
                "Created app/login/page.tsx",
                "Email and password fields"
            ],
            [
                "Updating app/layout.tsx",
                "Updated app/layout.tsx",
                "Linked the login page from the header"
            ]
        ]
    },
    {
        "active": "Running checks",
        "title": "Ran 2 checks",
        "steps": [
            [
                "Running the type check",
                "Ran the type check",
                "No errors"
            ],
            [
                "Running the linter",
                "Ran the linter",
                "No warnings"
            ]
        ]
    }
];
    const startOf = index => words.length + 1 + groups.slice(0, index).reduce((sum, group) => sum + group.steps.length, 0);
    const lastTick = startOf(groups.length);
    let tick = 0, visible = false, timer;
    function render() {
        thought.text = words.slice(0, tick).join('');
        thought.status = tick > words.length ? 'complete' : 'streaming';
        groups.forEach((group, index) => {
            const current = tick - startOf(index);
            const block = document.getElementById('trace-group-' + index);
            block.hidden = current < 0;
            if (current < 0) return;
            const running = current < group.steps.length;
            block.status = running ? 'streaming' : 'complete';
            block.label = running ? group.active : group.title;
            group.steps.forEach((step, stepIndex) => {
                const node = document.getElementById('trace-step-' + index + '-' + stepIndex);
                node.hidden = stepIndex > current;
                const active = stepIndex === current;
                node.status = active ? 'active' : stepIndex < current ? 'complete' : 'pending';
                node.text = active ? step[0] : step[1];
                node.description = active ? '' : step[2];
            });
        });
    }
    function play() {
        clearTimeout(timer);
        if (!visible || tick === lastTick) return;
        const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches || trace.closest('[data-reduce-motion="true"]');
        timer = setTimeout(() => { tick = reduce ? lastTick : tick + 1; render(); play(); }, reduce ? 0 : tick === 0 ? 1200 : tick < words.length ? 80 : 900);
    }
    new IntersectionObserver(([entry]) => { visible = entry.isIntersecting; play(); }).observe(trace);
</script>
