@props(['errorText' => null, 'label' => null])

<div {{ $attributes->class('jds-chat-tool__error')->merge(['data-slot' => 'chat-tool-error']) }}>
    @if (filled($label))
        <div class="jds-chat-tool__error-label">{{ $label }}</div>
    @endif
    {{ $slot->hasActualContent() ? $slot : $errorText }}
</div>
