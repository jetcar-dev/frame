@php
    $labelId = isset($label) ? $label->attributes->get('id', $generatedId().'-label') : null;
    $valueId = $generatedId().'-value';
    $labelledBy = $attributes->get('aria-labelledby') ?? (isset($label) && ! $attributes->has('aria-label') ? $labelId : null);
    $initial = $initialValue();
    $content = $slot->toHtml();
    if (isset($icon) && $icon->hasActualContent()) {
        $content = preg_replace_callback('/<!--jds-rating-default-icon-->.*?<!--\/jds-rating-default-icon-->/s', fn () => $icon->toHtml(), $content);
    }
@endphp
<div {{ $attributes->except('aria-labelledby')->class(['jds-rating', 'jds-rating--'.$size])->merge([
    'data-slot' => 'rating',
    'data-value' => $initial,
    'data-controlled' => $value !== false ? 'true' : null,
    'data-readonly' => $isReadOnly ? 'true' : null,
    'data-disabled' => $isDisabled ? 'true' : null,
    'data-orientation' => $isReadOnly ? null : 'horizontal',
    'role' => $isReadOnly ? 'img' : 'radiogroup',
    'aria-label' => $isReadOnly ? $valueLabel() : ($labelledBy === null ? '평점' : null),
    'aria-labelledby' => $isReadOnly && $labelledBy !== null ? $labelledBy.' '.$valueId : $labelledBy,
    'aria-orientation' => $isReadOnly ? null : 'horizontal',
    'aria-required' => ! $isReadOnly && $isRequired ? 'true' : null,
    'aria-disabled' => $isDisabled ? 'true' : null,
]) }}>
    @isset($label)
        <span {{ $label->attributes->class('jds-rating__label')->merge(['id' => $labelId, 'data-slot' => 'rating-label']) }}>{{ $label }}</span>
    @endisset
    @if ($isReadOnly && $labelledBy !== null)
        <span id="{{ $valueId }}" hidden>{{ $valueLabel() }}</span>
    @endif
    {!! $content !!}
    @if ($isReadOnly && ! $isDisabled && $initial !== null)
        <input type="hidden" name="{{ $name }}" value="{{ $initial }}" @if ($form !== null) form="{{ $form }}" @endif>
    @endif
</div>
