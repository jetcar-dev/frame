@aware(['variant' => 'pill'])
<div {{ $attributes->class(['jds-prompt-suggestion__items', 'jds-prompt-suggestion__items--'.$variant])->merge(['data-slot' => 'prompt-suggestion-items']) }}>{{ $slot }}</div>
