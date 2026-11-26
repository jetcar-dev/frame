<x-jds::text-field name="prompt" style="max-width: 32rem;" full-width aria-label="Prompt input">
    <x-jds::input-group full-width style="flex-direction: column; gap: .5rem; padding-block: .5rem; border-radius: 1.5rem;">
        <x-jds::input-group.prefix style="padding-top: 0;"><x-jds::button size="sm" variant="outline"><span aria-hidden="true">@</span>Add Context</x-jds::button></x-jds::input-group.prefix>
        <x-jds::input-group.textarea rows="5" placeholder="Assign tasks or ask anything..." style="width: 100%; resize: none; padding: 0 .875rem;" />
        <x-jds::input-group.suffix style="width: 100%; align-items: center; gap: .375rem; padding-top: 0;">
            <x-jds::button size="sm" is-icon-only aria-label="Attach file" variant="tertiary" title="Attach file"><svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3v10M3 8h10"/></svg></x-jds::button>
            <x-jds::button size="sm" is-icon-only aria-label="Connect apps" variant="tertiary" title="Connect apps"><svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 2v4m6-4v4M3 6h10v2a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V6Zm5 6v3"/></svg></x-jds::button>
            <span style="margin-inline-start: auto;"></span>
            <x-jds::button size="sm" is-icon-only aria-label="Voice input" variant="ghost" title="Voice input"><svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="5.5" y="1.5" width="5" height="8" rx="2.5"/><path d="M3 7.5a5 5 0 0 0 10 0M8 12.5V15"/></svg></x-jds::button>
            <x-jds::button size="sm" is-icon-only aria-label="Send prompt" id="send-prompt" is-disabled>
                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M8 13V3m-4.5 4.5L8 3l4.5 4.5"/></svg>
                <span class="prompt-spinner" aria-hidden="true"></span>
            </x-jds::button>
        </x-jds::input-group.suffix>
    </x-jds::input-group>
</x-jds::text-field>

<style>
    .prompt-spinner {
        display: none;
        box-sizing: border-box;
        width: 1rem;
        height: 1rem;
        border: 2px solid currentColor;
        border-inline-start-color: transparent;
        border-radius: 50%;
        animation: prompt-spin .75s linear infinite;
    }
    #send-prompt[is-pending] > svg { display: none; }
    #send-prompt[is-pending] > .prompt-spinner { display: block; }
    @keyframes prompt-spin { to { transform: rotate(1turn); } }
    @media (prefers-reduced-motion: reduce) { .prompt-spinner { animation: none; } }
</style>

<script>
    const prompt = document.querySelector('textarea[name="prompt"]');
    const send = document.getElementById('send-prompt');
    const update = () => send.disabled = !prompt.value.trim();
    prompt.addEventListener('input', update);
    send.addEventListener('click', () => {
        send.setAttribute('is-pending', '');
        setTimeout(() => {
            prompt.value = '';
            send.removeAttribute('is-pending');
            update();
        }, 1000);
    });
</script>
