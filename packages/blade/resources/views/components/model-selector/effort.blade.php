@aware(['jdsModelSelector' => null])
@props(['showOuterSparks' => true, 'showEnds' => true])
@php
    $selector = $jdsModelSelector();
    $labelId = $selector->reference.'-effort-label';
    $endsId = $selector->reference.'-effort-ends';
    $levels = $selector->current['efforts'] ?? [];
    $level = $selector->level;
    $steps = max(1, count($levels) - 1);
    $index = array_search($level['id'] ?? null, array_column($levels, 'id'), true) ?: 0;
    $description = $level['description'] ?? '';
    $ends = $slot->hasActualContent() || $showEnds;
@endphp

<div {{ $attributes->class('jds-model-selector__effort')->style('--model-selector-effort-progress: '.($index / $steps))->merge([
    'data-slot' => 'model-selector-effort',
    'data-effort' => $level['id'] ?? null,
    'data-tone' => $level['tone'] ?? null,
    'data-disabled' => $selector->isUnavailable() ? 'true' : null,
    'hidden' => count($levels) < 2,
]) }}>
    <div class="jds-model-selector__effort-header">
        <span id="{{ $labelId }}" class="jds-model-selector__effort-label">{{ $selector->copy['effort'] }}</span>
        <span class="jds-model-selector__effort-value" data-model-effort-value>{{ $level['label'] ?? '' }}</span>
    </div>
    <div class="jds-model-selector__effort-body">
        <div class="jds-model-selector__effort-control">
            <div class="jds-model-selector__effort-glow" aria-hidden="true"></div>
            @if ($showOuterSparks)
                @include('jds::components.model-selector.sparks', ['layer' => 'outer'])
            @endif
            <div class="jds-model-selector__effort-track" aria-hidden="true">
                <div class="jds-model-selector__effort-fill">
                    <div class="jds-model-selector__effort-sheen"></div>
                    @include('jds::components.model-selector.sparks', ['layer' => 'inner'])
                </div>
                <div class="jds-model-selector__effort-rail">
                    <span class="jds-model-selector__effort-ticks" data-model-effort-ticks>
                        @foreach ($levels as $step)
                            <i @if($loop->index <= $index) data-filled @endif></i>
                        @endforeach
                    </span>
                    <i class="jds-model-selector__effort-thumb"></i>
                </div>
            </div>
            <input class="jds-model-selector__effort-input" type="range" min="0" max="{{ $steps }}" value="{{ $index }}"
                aria-labelledby="{{ $labelId }}" aria-valuetext="{{ $level['label'] ?? '' }}"
                @if($ends) aria-describedby="{{ $endsId }}" @endif
                @disabled($selector->isUnavailable() || count($levels) < 2)
                data-model-effort-input
            >
        </div>
        @if ($ends)
            <div class="jds-model-selector__effort-ends" id="{{ $endsId }}">
                @if ($slot->hasActualContent())
                    {{ $slot }}
                @else
                    <span>{{ $selector->copy['faster'] }}</span>
                    <span>{{ $selector->copy['smarter'] }}</span>
                @endif
            </div>
        @endif
    </div>
    <div class="jds-model-selector__effort-hint" data-model-effort-hint @if($description === '') data-empty aria-hidden="true" @endif>
        <div class="jds-model-selector__effort-hint-content">
            <div class="jds-model-selector__effort-hint-body">
                <svg viewBox="0 0 16 16" aria-hidden="true" class="jds-model-selector__effort-hint-icon" fill="none" stroke="currentColor" stroke-width="1.4">
                    <circle cx="8" cy="8" r="6"/><path d="M8 7v4m0-6v1"/>
                </svg>
                <span data-model-effort-description>{{ $description }}</span>
            </div>
        </div>
    </div>
</div>
