@aware(['jdsPromptInput' => null])
@props(['segments' => null, 'triggers' => ['@', '/'], 'allowsSpaces' => false, 'allowsNewlines' => true, 'isReadOnly' => false, 'isDisabled' => false])
@php
    $prompt = $jdsPromptInput?->__invoke();
    $name = $attributes->get('name', $prompt?->name ?? 'prompt');
    $locked = $isReadOnly || ($prompt?->running() && $prompt->lockInputOnRun);
    $disabled = $isDisabled || $prompt?->isDisabled;
    $text = $segments === null ? ($slot->hasActualContent() ? trim(strip_tags((string) $slot)) : ($prompt?->value ?? '')) : implode('', array_column($segments, 'text'));
    $editorAttrs = $attributes->except(['name', 'placeholder', 'tabindex'])->class('jds-prompt-input__token-input')->merge([
        'role' => 'textbox',
        'aria-multiline' => $allowsNewlines ? 'true' : 'false',
        'aria-label' => $attributes->hasAny(['aria-labelledby', 'id']) ? null : '프롬프트',
        'aria-placeholder' => $attributes->get('placeholder', $prompt?->placeholder ?? '무엇이 궁금하신가요?'),
        'aria-readonly' => $locked ? 'true' : 'false',
        'aria-disabled' => $disabled ? 'true' : 'false',
        'data-slot' => 'prompt-input-token-input',
        'data-trigger-characters' => json_encode(array_values($triggers), JSON_THROW_ON_ERROR),
        'data-allows-spaces' => $allowsSpaces ? 'true' : null,
        'data-allows-newlines' => $allowsNewlines ? 'true' : 'false',
        'data-part-disabled' => $isDisabled ? 'true' : null,
        'data-part-readonly' => $isReadOnly ? 'true' : null,
        'data-part-tabindex' => $attributes->get('tabindex'),
        'data-empty' => $text === '' ? 'true' : null,
        'data-placeholder' => $attributes->get('placeholder', $prompt?->placeholder ?? '무엇이 궁금하신가요?'),
        'contenteditable' => $disabled || $locked ? 'false' : 'plaintext-only',
        'tabindex' => $disabled ? '-1' : $attributes->get('tabindex', '0'),
    ]);
@endphp
<input type="hidden" data-prompt-input-token-value name="{{ $name }}" value="{{ $text }}" @disabled($disabled)>
<div {{ $editorAttrs }}>@if ($segments !== null)
@foreach ($segments as $segment)
@if (($segment['type'] ?? 'text') === 'token')<x-jds::prompt-input.token :value="$segment['value'] ?? null">{{ $segment['text'] }}</x-jds::prompt-input.token>@else{{ $segment['text'] }}@endif
@endforeach
@elseif ($slot->hasActualContent()){{ $slot }}@else{{ $text }}@endif</div>
