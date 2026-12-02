<?php

namespace Jetcar\Jds\Components\DateRangePicker;

use Illuminate\Contracts\View\View;
use Illuminate\View\ComponentAttributeBag;
use InvalidArgumentException;
use Jetcar\Jds\Components\DatePicker\DatePicker;

final class DateRangePicker extends DatePicker
{
    protected const SLOT = 'date-range-picker';

    private array $initialRange;

    public function __construct(
        bool $fullWidth = false,
        ?array $value = null,
        ?array $defaultValue = null,
        ?string $placeholderValue = null,
        ?string $minValue = null,
        ?string $maxValue = null,
        string $granularity = 'day',
        ?int $hourCycle = null,
        ?string $locale = null,
        ?bool $shouldForceLeadingZeros = null,
        bool $isDisabled = false,
        bool $isReadOnly = false,
        bool $isRequired = false,
        ?bool $isInvalid = null,
        array $validationErrors = [],
        string $validationBehavior = 'native',
        bool $autoFocus = false,
        public ?string $startName = null,
        public ?string $endName = null,
        public bool $allowsNonContiguousRanges = false,
        public bool $shouldCloseOnSelect = true,
    ) {
        parent::__construct($fullWidth, null, null, $placeholderValue, $minValue, $maxValue, $granularity,
            $hourCycle, $locale, $shouldForceLeadingZeros, $isDisabled, $isReadOnly, $isRequired,
            $isInvalid, $validationErrors, $validationBehavior, $autoFocus);

        $this->normalizeRange($defaultValue);
        $this->initialRange = $this->normalizeRange($value ?? $defaultValue);
    }

    private function normalizeRange(?array $range): array
    {
        if ($range === null) {
            return ['start' => null, 'end' => null];
        }
        $start = $this->parseDate($range['start'] ?? null);
        $end = $this->parseDate($range['end'] ?? null);
        if ($start === null || $end === null || $start > $end) {
            throw new InvalidArgumentException('Frame DateRangePicker requires an ordered start and end.');
        }

        return ['start' => $start, 'end' => $end];
    }

    public function fieldAttributes(): ComponentAttributeBag
    {
        return parent::fieldAttributes()->merge([
            'role' => 'group',
            'aria-label' => $this->attributes->get('aria-label'),
            'aria-labelledby' => $this->attributes->get('aria-labelledby', $this->attributes->has('aria-label') ? null : $this->labelId),
            'data-allows-non-contiguous-ranges' => $this->allowsNonContiguousRanges ? 'true' : null,
            'data-close-on-select' => $this->shouldCloseOnSelect ? null : 'false',
        ]);
    }

    public function inputAttributes(ComponentAttributeBag $attributes): ComponentAttributeBag
    {
        $boundary = $attributes->get('slot', 'start');
        if (! in_array($boundary, ['start', 'end'], true)) {
            throw new InvalidArgumentException('Frame DateRangePicker input slot must be start or end.');
        }

        $labels = str_starts_with(strtolower($this->locale ?? app()->getLocale()), 'ko')
            ? ['start' => '시작 날짜', 'end' => '종료 날짜']
            : ['start' => 'Start date', 'end' => 'End date'];

        return parent::inputAttributes($attributes->merge([
            'id' => $this->uid.'-'.$boundary,
            'aria-label' => $attributes->has('aria-labelledby') ? null : $labels[$boundary],
        ]))->except($this->attributes->has('aria-labelledby') && ! $attributes->has('aria-labelledby')
            ? ['aria-labelledby'] : []);
    }

    public function inputSegments(?string $boundary = null): array
    {
        return $this->dateSegments(
            $this->initialRange[$boundary ?? 'start'] ?? null,
            preg_match('/(?:^|-)ca-indian(?:-|$)/i', $this->locale ?? '') === 1,
        );
    }

    public function rangeSubmissionAttributes(string $boundary): ComponentAttributeBag
    {
        $name = $boundary === 'start' ? $this->startName : $this->endName;
        $base = $this->attributes->get('name');

        return $this->submissionAttributes()->except(['name', 'value'])->merge([
            'name' => $name ?? ($base ? $base.'['.$boundary.']' : null),
            'value' => $this->initialRange[$boundary] ?? '',
        ]);
    }

    public function render(): View
    {
        return view('jds::components.date-range-picker.date-range-picker');
    }
}
