@aware(['jdsModelSelector' => null])
@props(['model'])
@php
    $selector = $jdsModelSelector();
    $model = $selector->items[$model['id'] ?? $model] ?? null;
@endphp

@if ($model)
    @php
        $selected = ($selector->current['id'] ?? null) === $model['id'];
        $id = $selector->reference.'-option-'.substr(hash('sha256', $model['id']), 0, 12);
        $descriptions = array_filter([$model['badge'], rtrim($model['description'], '. ')]);
        foreach (['intelligence', 'speed'] as $metric) {
            if ($model[$metric] !== null) {
                $descriptions[] = $selector->copy[$metric].' '.strtr($selector->copy['rating'], [':value' => $model[$metric], ':max' => 5]);
            }
        }
        if ($model['contextWindow'] !== null) {
            $descriptions[] = number_format($model['contextWindow']).' '.$selector->copy['contextWindow'];
        }
    @endphp
    <button {{ $attributes->class('jds-model-selector__item')->merge([
        'id' => $id,
        'type' => 'button',
        'role' => 'option',
        'tabindex' => '-1',
        'data-slot' => 'model-selector-item',
        'data-model-id' => $model['id'],
        'data-model-provider' => $model['provider'],
        'data-model-name' => $model['name'],
        'aria-selected' => $selected ? 'true' : 'false',
        'data-selected' => $selected ? 'true' : null,
        'disabled' => $model['isDisabled'],
        'aria-disabled' => $model['isDisabled'] ? 'true' : null,
        'data-disabled' => $model['isDisabled'] ? 'true' : null,
        'aria-labelledby' => $id.'-name',
        'aria-describedby' => ($descriptions || $slot->hasActualContent()) ? $id.'-description' : null,
    ]) }}>
        @if ($model['icon'])
            <span class="jds-model-selector__item-icon" aria-hidden="true">
                @include('jds::components.model-selector.icon-markup', ['icon' => $model['icon']])
            </span>
        @endif
        <span id="{{ $id }}-name" class="jds-model-selector__item-name">{{ $model['name'] }}</span>
        @if ($model['badge'] !== '')
            <x-jds::chip size="sm" variant="soft" color="accent" class="jds-model-selector__item-badge" aria-hidden="true">{{ $model['badge'] }}</x-jds::chip>
        @endif
        @if ($descriptions || $slot->hasActualContent())
            <span id="{{ $id }}-description" class="jds-model-selector__item-description">
                @if ($descriptions)
                    <span class="jds-model-selector__sr-only">{{ implode('. ', $descriptions) }}</span>
                @endif
                @if ($slot->hasActualContent())
                    <span class="jds-model-selector__item-meta">{{ $slot }}</span>
                @endif
            </span>
        @endif
        <svg aria-hidden="true" class="jds-model-selector__item-check" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="m3 8 3.25 3.25L13 4.5"/>
        </svg>
    </button>
    @if ($model['description'] || $model['speed'] !== null || $model['intelligence'] !== null || $model['contextWindow'] !== null || isset($detail))
        <template data-model-detail="{{ $model['id'] }}">
            <div class="jds-model-selector__detail-header">
                <div class="jds-model-selector__detail-title">
                    @if ($model['icon'])
                        <span class="jds-model-selector__detail-icon">
                            @include('jds::components.model-selector.icon-markup', ['icon' => $model['icon']])
                        </span>
                    @endif
                    <strong class="jds-model-selector__detail-name">{{ $model['name'] }}</strong>
                </div>
                @if ($model['description'])
                    <p class="jds-model-selector__detail-description">{{ $model['description'] }}</p>
                @endif
            </div>
            @if ($model['speed'] !== null || $model['intelligence'] !== null)
                <div class="jds-model-selector__detail-ratings">
                    @foreach (['intelligence', 'speed'] as $name)
                        @if ($model[$name] !== null)
                            <div class="jds-model-selector__detail-rating">
                                <span>{{ $selector->copy[$name] }}</span>
                                <span class="jds-model-selector__detail-dots">
                                    @for ($dot = 1; $dot <= 5; $dot++)
                                        <span class="jds-model-selector__detail-dot" @if($dot <= $model[$name]) data-filled @endif></span>
                                    @endfor
                                </span>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
            @if ($model['contextWindow'] !== null)
                <div class="jds-model-selector__detail-context"><strong data-model-context="{{ $model['contextWindow'] }}">{{ $selector->context($model['contextWindow']) }}</strong> {{ $selector->copy['contextWindow'] }}</div>
            @endif
            @isset($detail) {{ $detail }} @endisset
        </template>
    @endif
@endif
