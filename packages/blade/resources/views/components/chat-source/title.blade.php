@aware(['jdsChatSource' => null])
<span {{ $attributes->class('jds-chat-source__title')->merge(['data-slot' => 'chat-source-title']) }}>{{ $slot->hasActualContent() ? $slot : ($jdsChatSource?->__invoke()->label() ?? '출처') }}</span>
