@aware(['jdsPromptInput' => null])
@php($prompt = $jdsPromptInput?->__invoke())
<div {{ $attributes->class([
    'jds-prompt-input__shell',
    'jds-prompt-input__shell--'.($prompt?->variant ?? 'primary'),
    'jds-prompt-input__shell--'.($prompt?->layout ?? 'stacked') => $prompt?->layout !== null && $prompt->layout !== 'stacked',
])->merge(['data-slot' => 'prompt-input-shell']) }}>{{ $slot }}</div>
