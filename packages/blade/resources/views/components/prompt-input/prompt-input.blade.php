<form {{ $attributes->class(['jds-prompt-input', 'jds-prompt-input--'.$size => $size !== 'md'])->merge([
    'data-slot' => 'prompt-input',
    'data-status' => $status,
    'data-layout' => $layout,
    'data-variant' => $variant,
    'data-disabled' => $isDisabled ? 'true' : null,
    'data-pending' => $running() ? 'true' : null,
    'data-lock-input' => $lockInputOnRun ? 'true' : 'false',
    'data-allow-submit-while-running' => $allowSubmitWhileRunning ? 'true' : null,
    'data-stoppable' => $stoppable ? 'true' : 'false',
])->style(['--prompt-input-max-height: '.$maximumHeight]) }}>
    @if ($slot->hasActualContent())
        {{ $slot }}
    @else
        <x-jds::prompt-input.shell>
            <x-jds::prompt-input.content>
                <x-jds::prompt-input.textarea />
            </x-jds::prompt-input.content>
            <x-jds::prompt-input.toolbar>
                <x-jds::prompt-input.toolbar-end>
                    <x-jds::prompt-input.send />
                </x-jds::prompt-input.toolbar-end>
            </x-jds::prompt-input.toolbar>
        </x-jds::prompt-input.shell>
    @endif
</form>
