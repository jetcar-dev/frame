<x-jds::prompt-input id="prompt-input-run-state" style="max-width:640px">
    <x-jds::prompt-input.shell>
        <x-jds::prompt-input.content>
            <x-jds::prompt-input.textarea placeholder="Send to see submitted → streaming → ready" aria-label="Message" />
        </x-jds::prompt-input.content>
        <x-jds::prompt-input.toolbar>
            <x-jds::prompt-input.toolbar-end>
                <x-jds::prompt-input.send send-label="Send message" stop-label="Stop" />
            </x-jds::prompt-input.toolbar-end>
        </x-jds::prompt-input.toolbar>
    </x-jds::prompt-input.shell>
    <x-jds::prompt-input.footer>Status-driven send button with stop while generating.</x-jds::prompt-input.footer>
</x-jds::prompt-input>

<script>
    const composer = document.getElementById('prompt-input-run-state');
    let timers = [];
    function stop() {
        timers.forEach(clearTimeout);
        timers = [];
        composer.status = 'ready';
    }
    composer.addEventListener('stop', stop);
    composer.onsubmit = event => {
        event.preventDefault();
        if (composer.status !== 'ready') return;
        composer.value = '';
        composer.status = 'submitted';
        timers = [
            setTimeout(() => { composer.status = 'streaming'; }, 400),
            setTimeout(stop, 1800),
        ];
    };
</script>
