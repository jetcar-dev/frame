@props(['code', 'language' => 'plaintext', 'theme' => 'auto'])
@php
    $theme = in_array($theme, ['auto', 'github-light', 'github-dark'], true) ? $theme : 'auto';
    $language = strtolower(trim((string) $language));
    $html = \Jetcar\Jds\Components\CodeBlock\CodeHighlight::render((string) $code, $language);
@endphp
<div {{ $attributes->class('jds-code-block__code')->merge([
    'data-slot' => 'code-block-code', 'data-language' => $language, 'data-code-theme' => $theme,
    'tabindex' => 0, 'role' => 'region', 'aria-label' => '코드',
]) }}><pre><code>{!! $html !!}</code></pre></div>
