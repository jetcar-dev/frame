<div {{ $attributes->class('jds-popover__dialog')->merge(['role' => 'dialog', 'tabindex' => -1, 'data-slot' => 'popover-dialog']) }}>
    {{ $slot }}
</div>
