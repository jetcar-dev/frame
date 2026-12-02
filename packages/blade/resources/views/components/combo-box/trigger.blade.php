<button {{ $attributes->class('jds-combo-box__trigger')->merge([
    'type' => 'button', 'tabindex' => '-1', 'aria-label' => 'Show suggestions',
    'aria-haspopup' => 'listbox', 'aria-expanded' => 'false', 'data-slot' => 'combo-box-trigger',
]) }}>
    @if ($slot->isEmpty())
        <svg data-slot="combo-box-trigger-default-icon" aria-hidden="true" viewBox="0 0 16 16" fill="none"><path d="m4 6 4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /></svg>
    @else
        {{ $slot }}
    @endif
</button>
