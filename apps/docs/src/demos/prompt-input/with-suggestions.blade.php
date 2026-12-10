@php
    $suggestions = [
        ['Design a launch page', 'M4 3.5h8A1.5 1.5 0 0 1 13.5 5v.5h-11V5A1.5 1.5 0 0 1 4 3.5m-1.5 7v.5A1.5 1.5 0 0 0 4 12.5h3.25v-2zm0-1.5h4.75V7H2.5zm6.25 1.5V14H4a3 3 0 0 1-3-3V5a3 3 0 0 1 3-3h8a3 3 0 0 1 3 3v2H8.75zm4.592-.91A.75.75 0 0 0 12 8.92l-1.25 2.5a.75.75 0 0 0 .67 1.085h1.287L12 13.92a.75.75 0 0 0 1.342.67l1.25-2.5a.75.75 0 0 0-.671-1.085h-1.287z'],
        ['Summarize meeting notes', 'M3.279 2.544A.75.75 0 0 1 4 2h8a.75.75 0 0 1 .721.544l.5 1.75a.75.75 0 1 1-1.442.412L11.434 3.5H8.75l-.004 9H9.5a.75.75 0 0 1 0 1.5h-3a.75.75 0 0 1 0-1.5h.746l.004-9H4.566L4.22 4.706a.75.75 0 1 1-1.442-.412z'],
        ['Generate a sound brief', 'M13 5.46v3.08a3 3 0 0 0-.976 0q-.135.022-.274.055C10.231 8.96 9 10.263 9 11.505s1.231 1.955 2.75 1.59c1.519-.364 2.75-1.667 2.75-2.91q0-.057-.004-.113L14.5 10V1.25a.75.75 0 0 0-.932-.728L6.136 2.38l-.568.142A.75.75 0 0 0 5 3.25v7.291a3 3 0 0 0-.976 0q-.135.021-.274.054C2.231 10.96 1 12.263 1 13.506s1.231 1.955 2.75 1.59c1.519-.364 2.75-1.667 2.75-2.91q0-.057-.003-.113L6.5 12V7.086zm0-1.546V2.211L6.5 3.836v1.703l6.136-1.534zm-8.003 8.127a2 2 0 0 0 .003.144c0 .133-.079.419-.396.754a2.5 2.5 0 0 1-1.204.698c-.47.113-.748.023-.844-.032a.2.2 0 0 1-.047-.036l-.001-.002-.003-.007a.2.2 0 0 1-.005-.054c0-.133.079-.419.396-.754a2.5 2.5 0 0 1 1.204-.698 1.6 1.6 0 0 1 .637-.037q.13.024.26.024m8-2a2 2 0 0 0 .003.144c0 .133-.079.419-.396.754a2.5 2.5 0 0 1-1.204.698c-.47.113-.748.023-.844-.032a.2.2 0 0 1-.047-.036l-.001-.002-.003-.007a.2.2 0 0 1-.005-.054c0-.133.079-.419.396-.754a2.5 2.5 0 0 1 1.204-.698 1.6 1.6 0 0 1 .637-.037q.13.024.26.024'],
        ['Plan a data model', 'M11.615 4.888c.814-.375.885-.714.885-.888s-.071-.513-.885-.888S9.538 2.5 8 2.5s-2.799.237-3.615.612C3.57 3.487 3.5 3.826 3.5 4s.071.513.885.888S6.462 5.5 8 5.5s2.799-.237 3.615-.612m.885 1.235C11.4 6.708 9.792 7 8 7s-3.4-.292-4.5-.877V8c0 .174.071.513.885.888S6.462 9.5 8 9.5s2.799-.237 3.615-.612c.814-.375.885-.714.885-.888zm0 4C11.4 10.708 9.792 11 8 11s-3.4-.293-4.5-.877V12c0 .174.071.513.885.887.816.377 2.077.613 3.615.613s2.799-.236 3.615-.613c.814-.374.885-.713.885-.887zM14 4c0-2-2.686-3-6-3S2 2 2 4v8c0 2 2.686 3 6 3s6-1 6-3z'],
    ];
@endphp
<div style="display:flex;min-height:520px;width:100%;max-width:920px;flex-direction:column;align-items:center;justify-content:center;gap:1.5rem;padding-inline:1rem;box-sizing:border-box">
    <div style="display:flex;flex-direction:column;align-items:center;gap:.5rem;text-align:center">
        <h2 style="margin:0;font-size:1.875rem;font-weight:400;line-height:1.2;letter-spacing:-.025em">
            Build something useful with <x-jds::text-shimmer style="color:var(--jds-muted)">Frame AI</x-jds::text-shimmer>
        </h2>
        <p style="margin:0;color:var(--jds-muted);font-size:.875rem">
            Start with a prompt, add files, or pick a suggestion to shape the first response.
        </p>
    </div>
    <x-jds::prompt-input id="prompt-input-suggestions" style="max-width:780px">
        <x-jds::prompt-input.shell style="box-shadow:var(--jds-overlay-shadow)">
            <x-jds::prompt-input.content>
                <x-jds::prompt-input.textarea style="min-height:76px" placeholder="Describe an app, workflow, or interface..." aria-label="Message" />
            </x-jds::prompt-input.content>
            <x-jds::prompt-input.toolbar>
                <x-jds::prompt-input.toolbar-start>
                    <x-jds::prompt-input.action aria-label="Use voice" tooltip="Use voice">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M9.5 7V3.5a1.5 1.5 0 1 0-3 0V7a1.5 1.5 0 1 0 3 0M8 .5a3 3 0 0 0-3 3V7a3 3 0 0 0 6 0V3.5a3 3 0 0 0-3-3m.75 12.454A6 6 0 0 0 14 7v-.25a.75.75 0 0 0-1.5 0V7a4.5 4.5 0 1 1-9 0v-.25a.75.75 0 0 0-1.5 0V7c0 3.06 2.29 5.585 5.25 5.954v1.796a.75.75 0 0 0 1.5 0z" /></svg>
                    </x-jds::prompt-input.action>
                    <x-jds::prompt-input.action aria-label="Add context" tooltip="Add context">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M13.5 8a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0M15 8A7 7 0 1 1 1 8a7 7 0 0 1 14 0M8.75 5.5a.75.75 0 0 0-1.5 0v1.75H5.5a.75.75 0 1 0 0 1.5h1.75v1.75a.75.75 0 0 0 1.5 0V8.75h1.75a.75.75 0 0 0 0-1.5H8.75z" /></svg>
                    </x-jds::prompt-input.action>
                </x-jds::prompt-input.toolbar-start>
                <x-jds::prompt-input.toolbar-end>
                    <x-jds::prompt-input.send send-label="Send message" stop-label="Stop" />
                </x-jds::prompt-input.toolbar-end>
            </x-jds::prompt-input.toolbar>
        </x-jds::prompt-input.shell>
    </x-jds::prompt-input>
    <x-jds::prompt-suggestion id="prompt-input-starters" style="width:100%;max-width:560px">
        <x-jds::prompt-suggestion.items style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,225px),1fr));gap:.5rem">
            @foreach ($suggestions as [$label, $path])
                <x-jds::prompt-suggestion.item :show-end-icon="false" :value="$label" style="justify-content:flex-start">
                    <span style="display:inline-flex;align-items:center;gap:.5rem">
                        <svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true" style="flex-shrink:0"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="{{ $path }}"/></svg>
                        {{ $label }}
                    </span>
                </x-jds::prompt-suggestion.item>
            @endforeach
        </x-jds::prompt-suggestion.items>
    </x-jds::prompt-suggestion>
</div>

<script>
    const composer = document.getElementById('prompt-input-suggestions');
    const suggestions = document.getElementById('prompt-input-starters');
    composer.onsubmit = event => {
        event.preventDefault();
        composer.value = '';
    };
    suggestions.onchange = () => { composer.value = suggestions.value; };
</script>
