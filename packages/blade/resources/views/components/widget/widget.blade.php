@props(['as' => 'div', 'title' => null, 'description' => null])
@php
    $element = in_array($as, ['div', 'article', 'section', 'aside'], true) ? $as : 'div';
    $hasLegend = isset($legend) && $legend->isNotEmpty();
    $hasFooter = isset($footer) && $footer->isNotEmpty();
    $hasHeader = filled($title) || filled($description) || $hasLegend;
    $simple = $hasHeader || $hasFooter;
    $label = $element !== 'div' && filled($title) && ! $attributes->has('aria-labelledby') ? $title : null;
@endphp
<{{ $element }} {{ $attributes->class('jds-widget')->merge(['data-slot' => 'widget', 'aria-label' => $label]) }}>
    @if ($simple)
        @if ($hasHeader)
            <x-jds::widget.header>
                @if (filled($title))<x-jds::widget.title>{{ $title }}</x-jds::widget.title>@endif
                @if (filled($description))<x-jds::widget.description>{{ $description }}</x-jds::widget.description>@endif
                @if ($hasLegend){{ $legend }}@endif
            </x-jds::widget.header>
        @endif
        @if ($slot->isNotEmpty())<x-jds::widget.content>{{ $slot }}</x-jds::widget.content>@endif
        @if ($hasFooter)<x-jds::widget.footer>{{ $footer }}</x-jds::widget.footer>@endif
    @else
        {{ $slot }}
    @endif
</{{ $element }}>
