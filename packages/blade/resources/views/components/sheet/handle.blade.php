<div {{ $attributes->class('jds-sheet__handle')->merge(['data-slot' => 'sheet-handle', 'aria-hidden' => 'true']) }}>
    @if ($slot->isEmpty())
        <span class="jds-sheet__handle-bar"></span>
    @else
        {{ $slot }}
    @endif
</div>
