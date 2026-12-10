@aware(['jdsNumberStepper' => null])
<button {{ $jdsNumberStepper()->buttonAttributes($attributes, 'increment') }}>
    @if ($slot->isEmpty())
        <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M4 8h8m-4-4v8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" /></svg>
    @else
        {{ $slot }}
    @endif
</button>
