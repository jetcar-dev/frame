@props(['type' => 'pill'])
@php($type = $type === 'drag' ? 'drag' : 'pill')
<span {{ $attributes->class(['jds-resizable__handle-indicator', 'jds-resizable__handle-indicator--'.$type])->merge([
    'data-slot' => 'resizable-indicator', 'aria-hidden' => 'true',
]) }}>
    @if ($slot->isNotEmpty())
        {{ $slot }}
    @elseif ($type === 'drag')
        <svg viewBox="0 0 12 12" fill="currentColor">
            <circle cx="4" cy="3" r=".85"/><circle cx="8" cy="3" r=".85"/><circle cx="4" cy="6" r=".85"/><circle cx="8" cy="6" r=".85"/><circle cx="4" cy="9" r=".85"/><circle cx="8" cy="9" r=".85"/>
        </svg>
    @endif
</span>
