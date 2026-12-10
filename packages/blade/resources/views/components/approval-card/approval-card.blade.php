@props([
    'questions' => [], 'variant' => 'default', 'defaultValue' => [], 'defaultStep' => 0,
    'dismissible' => false, 'maxVisible' => 7, 'labels' => [], 'skipVariant' => 'ghost',
    'autoClose' => false, 'escapeSkips' => false,
])
@php
    $questions = array_values($questions);
    $total = count($questions);
    $current = max(0, min((int) $defaultStep, $total - 1));
    $labels += [
        'skip' => 'Skip', 'continue' => 'Continue', 'send' => 'Send', 'dismiss' => 'Dismiss',
        'other' => 'Other answer', 'placeholder' => 'Something else…', 'questions' => 'Questions',
        'question' => 'Question', 'of' => 'of', 'answered' => 'answered', 'unanswered' => 'not answered', 'skipped' => 'skipped',
    ];
    $cardId = $attributes->get('id') ?? 'jds-approval-'.\Illuminate\Support\Str::uuid();
    $titleId = $cardId.'-title';
    $hasSteps = $total > 1;
    $currentQuestion = $questions[$current] ?? [];
    $confirmation = empty($currentQuestion['options']) && empty($currentQuestion['allowCustom']);
    $initial = $defaultValue[$currentQuestion['id'] ?? ''] ?? [];
    $enabled = array_filter($currentQuestion['options'] ?? [], fn ($option) => empty($option['disabled']));
    $ready = $confirmation || array_intersect(array_column($enabled, 'id'), $initial['selected'] ?? [])
        || (!empty($currentQuestion['allowCustom']) && trim((string) ($initial['custom'] ?? '')) !== '');
@endphp
@if ($total)
    <x-jds::card :variant="$variant" :attributes="$attributes->class('jds-approval-card')->merge([
        'id' => $cardId, 'data-slot' => 'approval-card', 'role' => 'group', 'aria-labelledby' => $titleId,
        'data-step-index' => $current, 'data-max-visible' => max(3, (int) $maxVisible),
        'data-labels' => json_encode($labels, JSON_THROW_ON_ERROR),
        'data-auto-close' => $autoClose ? 'true' : null,
        'data-escape-skips' => $escapeSkips ? 'true' : null,
    ])">
        <div class="jds-approval-card__header" data-slot="approval-card-header">
            @isset($media) {{ $media }} @endisset
            <div class="jds-approval-card__heading">
                <div id="{{ $titleId }}" class="jds-approval-card__title" data-slot="approval-card-title" tabindex="-1">{{ $currentQuestion['title'] }}</div>
                @isset($subtitle) {{ $subtitle }} @endisset
            </div>
            @if ($dismissible)
                <x-jds::close-button class="jds-approval-card__dismiss" data-approval-action="dismiss" :aria-label="$labels['dismiss']" />
            @endif
        </div>

        @foreach ($questions as $index => $question)
            @php
                $options = array_values($question['options'] ?? []);
                $multiple = ($question['selectionMode'] ?? 'single') === 'multiple';
                $custom = $question['allowCustom'] ?? false;
                $answer = $defaultValue[$question['id']] ?? [];
                $selected = array_map('strval', $answer['selected'] ?? []);
                if (!$multiple && $custom && trim((string) ($answer['custom'] ?? '')) !== '') {
                    $selected = [];
                }
                $descriptionPrefix = $cardId.'-question-'.$index.'-option-';
            @endphp
            <div class="jds-approval-card__content" id="{{ $cardId }}-panel-{{ $index }}" data-slot="approval-card-content"
                data-question="{{ $question['id'] }}" data-title="{{ $question['title'] }}" tabindex="-1"
                @if($question['allowSkip'] ?? true) data-can-skip @endif
                @if(!$options && !$custom) data-confirmation @endif
                @if(!$options && !$custom && isset($defaultValue[$question['id']])) data-confirmed @endif
                @if($multiple) data-multiple @endif
                @if($hasSteps) role="tabpanel" aria-labelledby="{{ $cardId }}-step-{{ $index }}" @endif
                @if($index !== $current) hidden @endif>
                @if ($total === 1 && $slot->isNotEmpty())
                    {{ $slot }}
                @endif
                @if ($options)
                    <div class="jds-approval-card__options" data-slot="approval-card-options"
                        role="{{ $multiple ? 'group' : 'radiogroup' }}" aria-labelledby="{{ $titleId }}">
                        <div class="jds-approval-card__option-list" data-slot="approval-card-option-list">
                            @foreach ($options as $optionIndex => $option)
                                @php
                                    $descriptionId = $descriptionPrefix.$optionIndex;
                                    $hasDescription = filled($option['description'] ?? null);
                                @endphp
                                <label class="jds-approval-card__option" data-slot="approval-card-option">
                                    <input type="{{ $multiple ? 'checkbox' : 'radio' }}" name="{{ $cardId }}-question-{{ $index }}"
                                        value="{{ $option['id'] }}" data-approval-option aria-labelledby="{{ $descriptionId }}-label"
                                        @checked(in_array((string) $option['id'], $selected, true))
                                        @disabled($option['disabled'] ?? false)
                                        @if($hasDescription) aria-describedby="{{ $descriptionId }}" @endif>
                                    <span class="jds-approval-card__option-control" data-slot="approval-card-option-control" aria-hidden="true">
                                        @if ($multiple)
                                            <svg width="10" height="10" viewBox="0 0 17 18" fill="none" focusable="false">
                                                <polyline points="1 9 7 14 15 4" pathLength="1" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        @endif
                                    </span>
                                    <span class="jds-approval-card__option-content" data-slot="approval-card-option-content">
                                        <span class="jds-approval-card__option-label" id="{{ $descriptionId }}-label">{{ $option['label'] }}</span>
                                        @if ($hasDescription)
                                            <span class="jds-approval-card__option-description" id="{{ $descriptionId }}">{{ $option['description'] }}</span>
                                        @endif
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif
                @if ($custom)
                    <x-jds::input variant="secondary" class="jds-approval-card__custom-input"
                        :aria-label="$labels['other']" :placeholder="$labels['placeholder']"
                        :value="$answer['custom'] ?? ''" data-slot="approval-card-custom-input" data-approval-custom />
                @endif
            </div>
        @endforeach

        <div class="jds-approval-card__footer" data-slot="approval-card-footer">
            @isset($footerStart) {{ $footerStart }} @endisset
            @if ($hasSteps)
                <div class="jds-approval-card__steps" data-slot="approval-card-steps" role="tablist" aria-label="{{ $labels['questions'] }}">
                    @foreach ($questions as $index => $question)
                        <button type="button" class="jds-approval-card__step" data-slot="approval-card-step"
                            id="{{ $cardId }}-step-{{ $index }}" role="tab" aria-controls="{{ $cardId }}-panel-{{ $index }}"
                            aria-selected="{{ $index === $current ? 'true' : 'false' }}" tabindex="{{ $index === $current ? '0' : '-1' }}"
                            aria-label="{{ $labels['question'] }} {{ $index + 1 }}"
                            @if($index === $current) data-current @endif>
                        </button>
                    @endforeach
                </div>
                <span class="jds-approval-card__step-count" data-slot="approval-card-step-count">
                    <span aria-hidden="true"><span class="jds-approval-card__step-count-current" data-approval-count>{{ $current + 1 }}</span>/{{ $total }}</span>
                    <span class="jds-approval-card__sr-only" data-approval-announcement aria-live="polite">{{ $labels['question'] }} {{ $current + 1 }} {{ $labels['of'] }} {{ $total }}</span>
                </span>
                <span class="jds-approval-card__skipped-count" data-slot="approval-card-skipped-count" hidden></span>
            @endif
            <div class="jds-approval-card__actions" data-slot="approval-card-actions">
                <x-jds::button :variant="$skipVariant" size="sm" class="jds-approval-card__skip" data-approval-action="skip" :hidden="!($currentQuestion['allowSkip'] ?? true)">
                    {{ $labels['skip'] }}
                    @isset($skipShortcut) <span class="jds-approval-card__shortcut" aria-hidden="true">{{ $skipShortcut }}</span> @endisset
                </x-jds::button>
                <x-jds::button variant="primary" size="sm" class="jds-approval-card__continue" data-approval-action="continue" :is-disabled="!$ready">
                    <span class="jds-approval-card__continue-label" data-slot="approval-card-continue-label">
                        @if ($hasSteps)
                            <span data-approval-continue-label @if($current === $total - 1) data-inactive aria-hidden="true" @endif>{{ $labels['continue'] }}</span>
                        @endif
                        <span data-approval-send-label @if($current !== $total - 1) data-inactive aria-hidden="true" @endif>{{ $labels['send'] }}</span>
                    </span>
                    @isset($continueShortcut) <span class="jds-approval-card__shortcut" aria-hidden="true">{{ $continueShortcut }}</span> @endisset
                </x-jds::button>
            </div>
        </div>
    </x-jds::card>
@endif
