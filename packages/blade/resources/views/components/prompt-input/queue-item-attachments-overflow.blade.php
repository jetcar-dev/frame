@props(['hiddenCount' => 0, 'noun' => 'files'])
@if ($hiddenCount > 0)
    <span {{ $attributes->class('jds-prompt-input__queue-item-attachments-overflow')->merge(['data-slot' => 'prompt-input-queue-item-attachments-overflow']) }}>
        {{ $slot->hasActualContent() ? $slot : "+{$hiddenCount} {$noun}" }}
    </span>
@endif
