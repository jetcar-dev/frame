<div {{ $attributes->class('jds-context-menu__trigger')->merge([
    'data-slot' => 'context-menu-trigger',
    'tabindex' => '-1',
]) }}>{{ $slot }}</div>
