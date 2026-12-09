<div style="display:flex; flex-direction:column; align-items:flex-start; gap:16px">
    <div style="display:flex; align-items:center; gap:12px">
        <x-jds::button id="sheet-open" size="sm" variant="secondary">Open Sheet</x-jds::button>
        <x-jds::button id="sheet-toggle" size="sm" variant="secondary">Toggle</x-jds::button>
        <p style="margin:0; font-size:12px; color:var(--jds-muted)">
            Status: <code id="sheet-status" style="font-weight:500; color:var(--jds-foreground)">closed</code>
        </p>
    </div>

    <x-jds::sheet id="controlled-sheet" :is-open="false">
        <x-jds::sheet.backdrop>
            <x-jds::sheet.content style="margin-inline:auto; max-width:420px">
                <x-jds::sheet.dialog>
                    <x-jds::sheet.handle />
                    <x-jds::sheet.close-trigger />
                    <x-jds::sheet.header>
                        <x-jds::sheet.heading>Controlled Sheet</x-jds::sheet.heading>
                    </x-jds::sheet.header>
                    <x-jds::sheet.body>
                        <p style="margin:0; font-size:14px; line-height:20px; color:var(--jds-muted)">
                            This sheet is controlled via <code>sheet.isOpen</code> and <code>openchange</code>.
                            The parent manages the state externally.
                        </p>
                    </x-jds::sheet.body>
                    <x-jds::sheet.footer>
                        <x-jds::sheet.close><x-jds::button>Close</x-jds::button></x-jds::sheet.close>
                    </x-jds::sheet.footer>
                </x-jds::sheet.dialog>
            </x-jds::sheet.content>
        </x-jds::sheet.backdrop>
    </x-jds::sheet>
</div>

<script>
    const sheet = document.getElementById('controlled-sheet');
    const status = document.getElementById('sheet-status');
    function setOpen(open) {
        sheet.isOpen = open;
        status.textContent = open ? 'open' : 'closed';
    }

    document.getElementById('sheet-open').addEventListener('click', () => setOpen(true));
    document.getElementById('sheet-toggle').addEventListener('click', () => setOpen(!sheet.isOpen));
    sheet.addEventListener('openchange', event => {
        if (event.target === sheet) setOpen(event.detail);
    });
</script>
