@aware(['jdsChatSources' => null])
@props(['isDisabled' => false, 'level' => 3])
@php($sources = $jdsChatSources())
<x-jds::disclosure.heading :$level>
    <button {{ $sources->triggerAttributes($attributes->class('jds-chat-sources__trigger'), $sources->expanded(), $isDisabled) }}>
        <span class="jds-chat-sources__trigger-label">{{ $slot }}</span>
        <span class="jds-disclosure__indicator jds-chat-sources__indicator" data-slot="disclosure-indicator" aria-hidden="true" @if($sources->expanded()) data-expanded="true" @endif>
            <svg viewBox="0 0 16 16" fill="none">
                <path fill="currentColor" d="M2.97 5.47a.75.75 0 0 1 1.06 0L8 9.44l3.97-3.97a.75.75 0 1 1 1.06 1.06l-4.5 4.5a.75.75 0 0 1-1.06 0l-4.5-4.5a.75.75 0 0 1 0-1.06" />
            </svg>
        </span>
    </button>
</x-jds::disclosure.heading>
