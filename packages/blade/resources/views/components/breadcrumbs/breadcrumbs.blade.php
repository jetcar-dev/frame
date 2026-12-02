<ol {{ $attributes->class('jds-breadcrumbs')->merge(['data-slot' => 'breadcrumbs']) }}>
    {{ $renderItems($slot, $separator ?? null) }}
</ol>
