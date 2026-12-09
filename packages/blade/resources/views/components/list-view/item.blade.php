@aware(['jdsListView' => null])
@props(['itemKey' => null, 'textValue' => null, 'isDisabled' => false, 'href' => null])
@php
    $list = $jdsListView?->__invoke();
    if (! $list) {
        throw new LogicException('Frame List View Item must be inside a List View.');
    }
    $key = (string) ($itemKey ?? $attributes->get('id', ''));
    [$disabled, $selected] = $list->register($key, $isDisabled);
    $selectable = $list->selectionMode !== 'none';
    $itemName = $list->name && $list->selectionMode === 'multiple' && !str_ends_with($list->name, '[]')
        ? $list->name.'[]'
        : $list->name;
@endphp
<div {{ $attributes->class('jds-list-view__item')->merge([
    'role' => 'row',
    'tabindex' => '-1',
    'data-slot' => 'list-view-item',
    'data-key' => $key,
    'data-text-value' => $textValue,
    'data-actionable' => $href && ! $disabled ? 'true' : null,
    'aria-disabled' => $disabled ? 'true' : null,
    'data-disabled' => $disabled ? 'true' : null,
    'aria-selected' => $selectable ? ($selected ? 'true' : 'false') : null,
    'data-selected' => $selected ? 'true' : null,
]) }}>
    <div role="gridcell" class="jds-list-view__cell">
        @if ($selectable)
            <x-jds::checkbox
                class="jds-list-view__checkbox"
                :variant="$list->variant === 'primary' ? 'secondary' : 'primary'"
                :name="$itemName"
                :value="$key"
                :checked="$selected"
                :disabled="$disabled"
                :aria-label="$textValue ?: $key"
                tabindex="-1"
            />
        @endif
        @if ($href && ! $disabled)
            <a href="{{ $href }}" data-jds-list-view-link class="jds-list-view__link" tabindex="-1">
                {{ $slot }}
            </a>
        @else
            <div class="jds-list-view__body">{{ $slot }}</div>
        @endif
        @isset($action)
            <x-jds::list-view.item-action :attributes="$action->attributes" :inert="$disabled">{{ $action }}</x-jds::list-view.item-action>
        @endisset
    </div>
</div>
