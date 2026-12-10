@aware(['jdsReasoning' => null])
@php($root = $jdsReasoning())
<span {{ $attributes->class('jds-reasoning__label')->merge(['data-slot' => 'reasoning-label', 'data-auto-label' => ! $slot->hasActualContent() ? 'true' : null, 'data-status' => $root->status]) }}>
    @if($slot->hasActualContent())
        {{ $slot }}
    @elseif($root->status === 'streaming')
        <span class="jds-reasoning__shimmer"><span class="jds-reasoning__shimmer-text">Thinking</span><span class="jds-reasoning__shimmer-highlight" aria-hidden="true" inert>Thinking</span></span>
    @elseif($root->status === 'error')
        Couldn't finish thinking
    @elseif($root->status === 'stopped')
        @if($root->duration) Stopped after <x-jds::reasoning.duration /> @else Stopped thinking @endif
    @else
        @if($root->duration) Thought for <x-jds::reasoning.duration /> @else Thought for a few seconds @endif
    @endif
</span>
