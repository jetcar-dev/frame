@aware(['jdsReasoning' => null])
<span {{ $attributes->class('jds-reasoning__duration')->merge(['data-slot' => 'reasoning-duration', 'data-auto-duration' => !$slot->hasActualContent() ? 'true' : null]) }}>{{ $slot->hasActualContent() ? $slot : $jdsReasoning?->__invoke()->duration }}</span>
