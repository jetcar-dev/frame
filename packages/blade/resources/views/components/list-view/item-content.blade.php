<div {{ $attributes->class('jds-list-view__item-content')->merge(['data-slot' => 'list-view-item-content']) }}>
    @isset($icon)
        <span class="jds-list-view__item-icon" data-slot="list-view-item-icon">{{ $icon }}</span>
    @endisset
    <div class="jds-list-view__item-text">{{ $slot }}</div>
</div>
