@aware(['jdsPromptInput' => null])
@props(['value' => null, 'disableAutosize' => false, 'isDisabled' => false, 'isReadOnly' => false])
@php
    $prompt = $jdsPromptInput?->__invoke();
    $ownDisabled = $isDisabled || $attributes->has('disabled');
    $ownReadOnly = $isReadOnly || $attributes->has('readonly');
    $name = $attributes->get('name', $prompt?->name ?? 'prompt');
    $placeholder = $attributes->get('placeholder', $prompt?->placeholder ?? '무엇이 궁금하신가요?');
@endphp
<textarea {{ $attributes->except(['disabled', 'readonly'])->class('jds-prompt-input__textarea')->merge([
    'name' => $name,
    'rows' => '1',
    'placeholder' => $placeholder,
    'aria-label' => $attributes->hasAny(['aria-labelledby', 'id']) ? null : '프롬프트',
    'data-slot' => 'prompt-input-textarea',
    'data-disable-autosize' => $disableAutosize ? 'true' : null,
    'data-part-disabled' => $ownDisabled ? 'true' : null,
    'data-part-readonly' => $ownReadOnly ? 'true' : null,
    'disabled' => $ownDisabled || $prompt?->isDisabled,
    'readonly' => $ownReadOnly || ($prompt?->running() && $prompt->lockInputOnRun),
]) }}>{{ $value ?? ($slot->hasActualContent() ? (string) $slot : $prompt?->value) }}</textarea>
