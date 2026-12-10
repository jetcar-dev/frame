@aware(['jdsRating' => null])
@props(['value' => null, 'isDisabled' => false])
@php
    $rating = $jdsRating?->__invoke();
    if (! $rating || ! is_numeric($value)) {
        throw new InvalidArgumentException('Frame Rating Item requires a numeric value and a Rating parent.');
    }
    $value = (float) $value;
    $rating->register($value);
    $initial = $rating->initialValue();
    $disabled = $isDisabled || $rating->isDisabled;
    $readonly = $rating->isReadOnly;
    $active = $initial !== null && $initial >= $value;
    $partial = $readonly && $initial !== null ? max(0, 1 - ($value - $initial)) * 100 : 0;
    $tag = $readonly ? 'span' : 'label';
    $iconContent = $slot->hasActualContent() ? $slot->toHtml() : '<!--jds-rating-default-icon--><svg viewBox="0 0 16 16" fill="currentColor"><path d="M7 1.15Q8-1 9 1.15l1.4 3.4 3.72.29q2.27.23.58 1.8L11.9 9.1l.9 3.68q.54 2.28-1.47 1.09L8 11.87l-3.33 2q-2.01 1.19-1.47-1.09l.9-3.68-2.8-2.46q-1.69-1.57.58-1.8l3.72-.29Z"/></svg><!--/jds-rating-default-icon-->';
    $isInputAttr = static fn ($attr) => in_array($attr, ['id', 'autofocus', 'tabindex'], true) || str_starts_with($attr, 'aria-') || str_starts_with($attr, 'on');
    $itemAttributes = $readonly ? $attributes : $attributes->filter(fn ($value, $attr) => ! $isInputAttr($attr));
@endphp
<{{ $tag }} {{ $itemAttributes->class(['jds-rating__item', 'jds-rating__item--'.$rating->size])->merge([
    'data-slot' => 'rating-item',
    'data-value' => $value,
    'data-active' => $active ? 'true' : null,
    'data-selected' => ! $readonly && $initial === $value ? 'true' : null,
    'data-partial' => ! $active && $partial > 0 ? 'true' : null,
    'data-readonly' => $readonly ? 'true' : null,
    'data-disabled' => $disabled ? 'true' : null,
    'aria-hidden' => $readonly ? 'true' : null,
]) }}>
    @unless ($readonly)
        <input {{ $attributes->filter(fn ($value, $attr) => $isInputAttr($attr))->merge([
            'type' => 'radio',
            'class' => 'jds-rating__input',
            'data-slot' => 'rating-input',
            'aria-label' => $attributes->has('aria-labelledby') ? null : $value.'점',
            'name' => $rating->name,
            'form' => $rating->form,
            'value' => $value,
            'checked' => $initial === $value,
            'disabled' => $disabled,
            'required' => $rating->isRequired,
        ]) }}>
    @endunless
    <span class="jds-rating__icon" data-slot="rating-icon" aria-hidden="true">
        @isset($activeIcon)
            <span class="jds-rating__icon-inactive">{!! $iconContent !!}</span>
            <span class="jds-rating__icon-active">{{ $activeIcon }}</span>
        @else
            {!! $iconContent !!}
        @endisset
        @if (! $active && $partial > 0)
            <span class="jds-rating__icon-partial" data-slot="rating-icon-partial" style="--jds-rating-partial: {{ $partial }}%">{{ $activeIcon ?? new \Illuminate\Support\HtmlString($iconContent) }}</span>
        @endif
    </span>
</{{ $tag }}>
