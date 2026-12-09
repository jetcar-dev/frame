<x-jds::sheet>
    <x-jds::sheet.trigger>
        <x-jds::button variant="secondary">Open Parent Sheet</x-jds::button>
    </x-jds::sheet.trigger>
    <x-jds::sheet.backdrop>
        <x-jds::sheet.content style="margin-inline:auto; max-width:420px">
            <x-jds::sheet.dialog style="height:320px">
                <x-jds::sheet.handle />
                <x-jds::sheet.close-trigger />
                <x-jds::sheet.header>
                    <x-jds::sheet.heading>Parent Sheet</x-jds::sheet.heading>
                </x-jds::sheet.header>
                <x-jds::sheet.body style="display:flex; flex-direction:column; justify-content:space-between; padding-bottom:16px">
                    <p style="margin:0 0 16px; font-size:14px; line-height:20px; color:var(--jds-muted)">
                        This is the parent sheet. Open a nested sheet from here — the parent will scale down
                        and the child slides on top.
                    </p>
                    <x-jds::sheet.nested-root>
                        <x-jds::sheet.trigger>
                            <x-jds::button style="width:100%" variant="secondary">
                                Open Nested Sheet
                            </x-jds::button>
                        </x-jds::sheet.trigger>
                        <x-jds::sheet.backdrop>
                            <x-jds::sheet.content style="margin-inline:auto; max-width:420px">
                                <x-jds::sheet.dialog style="height:320px">
                                    <x-jds::sheet.handle />
                                    <x-jds::sheet.close-trigger />
                                    <x-jds::sheet.header>
                                        <x-jds::sheet.heading>Nested Sheet</x-jds::sheet.heading>
                                    </x-jds::sheet.header>
                                    <x-jds::sheet.body>
                                        <p style="margin:0 0 16px; font-size:14px; line-height:20px; color:var(--jds-muted)">
                                            This is a nested sheet that sits on top of the parent. Drag it down to
                                            dismiss and return to the parent sheet.
                                        </p>
                                        <x-jds::sheet.nested-root>
                                            <x-jds::sheet.trigger>
                                                <x-jds::button style="width:100%" variant="secondary">
                                                    Go Deeper
                                                </x-jds::button>
                                            </x-jds::sheet.trigger>
                                            <x-jds::sheet.backdrop>
                                                <x-jds::sheet.content style="margin-inline:auto; max-width:420px">
                                                    <x-jds::sheet.dialog style="height:320px">
                                                        <x-jds::sheet.handle />
                                                        <x-jds::sheet.close-trigger />
                                                        <x-jds::sheet.header>
                                                            <x-jds::sheet.heading>Third Level</x-jds::sheet.heading>
                                                        </x-jds::sheet.header>
                                                        <x-jds::sheet.body>
                                                            <p style="margin:0; font-size:14px; line-height:20px; color:var(--jds-muted)">
                                                                Three levels deep! Each parent sheet scales down as the next one
                                                                opens, creating a stacking effect.
                                                            </p>
                                                        </x-jds::sheet.body>
                                                        <x-jds::sheet.footer>
                                                            <x-jds::sheet.close>
                                                                <x-jds::button style="width:100%">Close</x-jds::button>
                                                            </x-jds::sheet.close>
                                                        </x-jds::sheet.footer>
                                                    </x-jds::sheet.dialog>
                                                </x-jds::sheet.content>
                                            </x-jds::sheet.backdrop>
                                        </x-jds::sheet.nested-root>
                                    </x-jds::sheet.body>
                                    <x-jds::sheet.footer>
                                        <x-jds::sheet.close>
                                            <x-jds::button variant="secondary">Back</x-jds::button>
                                        </x-jds::sheet.close>
                                    </x-jds::sheet.footer>
                                </x-jds::sheet.dialog>
                            </x-jds::sheet.content>
                        </x-jds::sheet.backdrop>
                    </x-jds::sheet.nested-root>
                </x-jds::sheet.body>
            </x-jds::sheet.dialog>
        </x-jds::sheet.content>
    </x-jds::sheet.backdrop>
</x-jds::sheet>
