@props([
    'language' => 'plaintext',
    'theme' => 'auto',
    'label' => null,
    'hideHeader' => false,
])
@php
    $content = $slot->toHtml();
    // The existing composition starts with the rendered Header or Code part.
    $composed = preg_match('/\A\s*<div\b[^>]*\sdata-slot="code-block-(?:header|code)"/i', $content);
@endphp
<div {{ $attributes->class('jds-code-block')->merge(['data-slot' => 'code-block']) }}>
    @if ($composed || $slot->isEmpty())
        {{ $slot }}
    @else
        @php
            $code = html_entity_decode($content, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $language = trim((string) $language);
            $label ??= in_array(strtolower($language), ['', 'plaintext', 'text', 'txt'], true) ? '코드' : $language;
            $hideHeader = $hideHeader === '' || filter_var($hideHeader, FILTER_VALIDATE_BOOLEAN);
        @endphp
        @unless ($hideHeader)
            <x-jds::code-block.header>
                <span class="jds-code-block__language">{{ $label }}</span>
                <x-jds::code-block.copy-button />
            </x-jds::code-block.header>
        @endunless
        <x-jds::code-block.code :$code :$language :$theme :aria-label="$label" />
    @endif
</div>
