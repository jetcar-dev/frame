@aware(['jdsTagGroup' => null])
@php($group = $jdsTagGroup())
<div {{ $attributes->class('jds-tag-group__list')->merge($group->accessibleAttributes()->all())->merge([
    'data-slot' => 'tag-group-list',
    'role' => 'grid',
    'tabindex' => 0,
    'aria-disabled' => $group->isDisabled ? 'true' : null,
    'aria-invalid' => $group->isInvalid ? 'true' : null,
    'aria-multiselectable' => $group->selectionMode === 'multiple' ? 'true' : null,
    'aria-atomic' => 'false',
    'aria-relevant' => 'additions',
    'aria-live' => 'off',
]) }}>{{ $slot }}</div>
