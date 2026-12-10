@props(['placement' => 'bottom start', 'offset' => 4])
<div {{ $attributes->class('jds-prompt-input__token-suggestions')->merge([
    'id' => 'jds-prompt-token-menu-'.\Illuminate\Support\Str::uuid(),
    'role' => 'listbox',
    'aria-label' => '추천 토큰',
    'popover' => 'manual',
    'data-slot' => 'prompt-input-token-suggestions',
    'data-placement' => $placement,
    'data-offset' => $offset,
]) }}>{{ $slot }}</div>
