@php([$symbol, $title] = $definition())
<abbr {{ $attributes->class('jds-kbd__abbr')->merge(['title' => $title]) }}>{{ $symbol ?? $slot }}</abbr>
