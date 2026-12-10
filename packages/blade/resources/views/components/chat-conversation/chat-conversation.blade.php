@props(['initial' => 'smooth', 'initialOffset' => 0, 'resize' => 'smooth'])

<div {{ $attributes->class('jds-chat-conversation')->merge([
    'data-slot' => 'chat-conversation',
    'role' => 'log',
    'data-initial' => $initial === 'instant' ? 'instant' : 'smooth',
    'data-initial-offset' => max(0, (int) $initialOffset),
    'data-resize' => $resize === 'instant' ? 'instant' : 'smooth',
]) }}>{{ $slot }}</div>
