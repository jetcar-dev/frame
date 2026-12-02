<div {{ $attributes->except('class')->class('jds-accordion__body')->merge(['data-slot' => 'accordion-body']) }}>
    <div {{ $attributes->only('class')->class('jds-accordion__body-inner') }}>{{ $slot }}</div>
</div>
