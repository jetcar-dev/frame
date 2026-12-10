@props(['text', 'value' => null, 'trigger' => null, 'keywords' => null])
<div {{ $attributes->class('jds-prompt-input__token-option')->merge([
    'id' => 'jds-prompt-token-option-'.\Illuminate\Support\Str::uuid(),
    'role' => 'option',
    'aria-selected' => 'false',
    'data-slot' => 'prompt-input-token-option',
    'data-token-text' => $text,
    'data-token-value' => $value === null ? null : json_encode($value, JSON_THROW_ON_ERROR),
    'data-trigger' => $trigger,
    'data-keywords' => $keywords,
]) }}>{{ $slot->hasActualContent() ? $slot : $text }}</div>
