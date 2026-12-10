@aware(['variant' => 'pill'])
@props(['href' => null, 'showEndIcon' => true, 'isDisabled' => false, 'value' => null])
@php
    $tag = $href ? 'a' : 'button';
    $content = $slot->toHtml();
    $references = [];
    if ($variant === 'card') {
        foreach (['title', 'description'] as $part) {
            $content = preg_replace_callback('/<span\b[^>]*data-slot="prompt-suggestion-item-'. $part .'"[^>]*>/', function ($match) use ($part, &$references) {
                if (preg_match('/\bid="([^"]+)"/', $match[0], $id)) {
                    $references[$part] = $id[1];
                    return $match[0];
                }
                $references[$part] = 'jds-prompt-'.\Illuminate\Support\Str::uuid();
                return substr($match[0], 0, -1).' id="'.$references[$part].'">';
            }, $content, 1);
        }
    }
@endphp
<{{ $tag }} {{ $attributes->class(['jds-prompt-suggestion__item', 'jds-prompt-suggestion__item--'.$variant, 'jds-card' => $variant === 'card', 'jds-card--default' => $variant === 'card'])->merge([
    'data-slot' => 'prompt-suggestion-item', 'href' => $isDisabled ? null : $href,
    'type' => !$href ? 'button' : null, 'disabled' => !$href && $isDisabled,
    'aria-disabled' => $isDisabled ? 'true' : null, 'data-value' => $value,
    'aria-labelledby' => $references['title'] ?? null, 'aria-describedby' => $references['description'] ?? null,
]) }}>
    @if($variant === 'pill')<span class="jds-prompt-suggestion__item-label">{{ $slot }}</span>@if($showEndIcon)<svg class="jds-prompt-suggestion__item-end-icon" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M5.47 13.03a.75.75 0 0 1 0-1.06L9.44 8 5.47 4.03a.75.75 0 0 1 1.06-1.06l4.5 4.5a.75.75 0 0 1 0 1.06l-4.5 4.5a.75.75 0 0 1-1.06 0"/></svg>@endif
    @else{!! $content !!}@endif
</{{ $tag }}>
