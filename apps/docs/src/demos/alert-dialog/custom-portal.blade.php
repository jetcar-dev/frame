<div class="demo-alert-region-example">
    <div class="demo-alert-region-copy">
        <p>Open the dialog inside a bounded preview area.</p>
        <p>The native dialog uses the browser’s top layer. The example fits its backdrop to the preview area.</p>
    </div>

    <div class="demo-alert-region">
        <x-jds::alert-dialog id="alert-dialog-region">
            <x-jds::button>Open Alert Dialog</x-jds::button>
            <x-jds::alert-dialog.backdrop class="demo-alert-region-backdrop">
                <x-jds::alert-dialog.container>
                    <x-jds::alert-dialog.dialog class="demo-alert-region-panel">
                        <x-jds::alert-dialog.close-trigger />
                        <x-jds::alert-dialog.header>
                            <x-jds::alert-dialog.icon status="accent" />
                            <x-jds::alert-dialog.heading>Custom Container</x-jds::alert-dialog.heading>
                        </x-jds::alert-dialog.header>
                        <x-jds::alert-dialog.body>
                            @for ($paragraph = 0; $paragraph < 3; $paragraph++)
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
                            @endfor
                        </x-jds::alert-dialog.body>
                        <x-jds::alert-dialog.footer>
                            <x-jds::button slot="close" variant="tertiary">Cancel</x-jds::button>
                            <x-jds::button slot="close">Confirm</x-jds::button>
                        </x-jds::alert-dialog.footer>
                    </x-jds::alert-dialog.dialog>
                </x-jds::alert-dialog.container>
            </x-jds::alert-dialog.backdrop>
        </x-jds::alert-dialog>
    </div>
</div>

<style>
    .demo-alert-region-example {
        display: grid;
        gap: 16px;
        width: min(100%, 36rem);
        font-size: 14px;
        line-height: 20px;
    }
    .demo-alert-region-copy p { margin: 0; }
    .demo-alert-region-copy p + p { color: var(--jds-muted); }
    .demo-alert-region {
        display: grid;
        place-items: center;
        height: 380px;
        overflow: hidden;
        border-radius: 4px;
        background: color-mix(in oklab, var(--jds-muted) 20%, transparent);
    }
    .demo-alert-region-backdrop { inset: auto; border-radius: 4px; }
    .demo-alert-region-panel { height: 100%; }
    .demo-alert-region-panel p + p { margin-top: 12px; }
</style>

<script>
    {
        const dialog = document.getElementById('alert-dialog-region');
        const region = dialog.closest('.demo-alert-region');
        const backdrop = dialog.querySelector('[data-overlay-backdrop]');

        function fitBackdrop() {
            if (!dialog.hasAttribute('data-overlay-open')) return;
            const {left, top, width, height} = region.getBoundingClientRect();
            Object.assign(backdrop.style, {
                left: left + 'px',
                top: top + 'px',
                width: width + 'px',
                height: height + 'px',
            });
        }

        dialog.addEventListener('jds:alert-dialog-visibility', fitBackdrop);
        window.addEventListener('resize', fitBackdrop);
        new ResizeObserver(fitBackdrop).observe(region);
    }
</script>
