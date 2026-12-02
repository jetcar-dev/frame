<div {{ $attributes->except('class')->class('jds-disclosure__body')->merge(['data-slot' => 'disclosure-body']) }}>
    <div {{ $attributes->only('class')->class('jds-disclosure__body-inner') }}>{{ $slot }}</div>
</div>
