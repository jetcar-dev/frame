<?php

namespace Jetcar\Jds\Components\Calendar;

use DateTimeImmutable;
use DateTimeZone;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use IntlCalendar;
use IntlDateFormatter;
use InvalidArgumentException;

class Calendar extends Component
{
    protected const BLOCK = 'calendar';
    private const WEEKDAYS = ['sun', 'mon', 'tue', 'wed', 'thu', 'fri', 'sat'];

    private string $uid;

    private array $selected;

    private array $formatters = [];

    private ?IntlCalendar $calendar = null;

    private string $unit;

    private int $duration;

    public function __construct(
        public string|array|null $value = null,
        public string|array|null $defaultValue = null,
        public ?string $focusedValue = null,
        public ?string $defaultFocusedValue = null,
        public string $minValue = '1900-01-01',
        public string $maxValue = '2099-12-31',
        public string $selectionMode = 'single',
        public array $visibleDuration = ['months' => 1],
        public string $pageBehavior = 'visible',
        public string $selectionAlignment = 'center',
        public ?string $locale = null,
        public ?string $firstDayOfWeek = null,
        public ?int $weeksInMonth = null,
        public array $unavailableDates = [],
        public array $unavailableWeekdays = [],
        public array $indicators = [],
        public bool $isDisabled = false,
        public bool $isReadOnly = false,
        public bool $isInvalid = false,
        public bool $defaultYearPickerOpen = false,
        public ?bool $isYearPickerOpen = null,
        public bool $autoFocus = false,
        public bool $allowsNonContiguousRanges = false,
    ) {
        $unit = array_key_first($visibleDuration);
        $count = $visibleDuration[$unit] ?? null;
        if (! in_array($unit, ['months', 'weeks', 'days'], true) || count($visibleDuration) !== 1
            || ! is_int($count) || $count < 1
            || ! in_array($selectionMode, ['single', 'multiple'], true)
            || ! in_array($pageBehavior, ['visible', 'single'], true)
            || ! in_array($selectionAlignment, ['start', 'center', 'end'], true)
            || ($firstDayOfWeek !== null && ! in_array($firstDayOfWeek, self::WEEKDAYS, true))
            || ($weeksInMonth !== null && ($weeksInMonth < 1 || $weeksInMonth > 6))
            || array_diff($unavailableWeekdays, self::WEEKDAYS)
            || $minValue > $maxValue) {
            throw new InvalidArgumentException('Invalid JED Calendar options.');
        }

        foreach ([$minValue, $maxValue, ...$unavailableDates, ...array_keys($indicators)] as $date) {
            self::date($date);
        }
        foreach ([$focusedValue, $defaultFocusedValue] as $date) {
            if ($date !== null) {
                self::date($date);
            }
        }

        $this->selected = $this->selection($value ?? $defaultValue);
        $this->unit = $unit;
        $this->duration = $count;
        $this->uid = 'jds-'.static::BLOCK.'-'.Str::uuid();
    }

    public function jdsCalendar(): self
    {
        return $this;
    }

    public function block(): string
    {
        return static::BLOCK;
    }

    public function isRange(): bool
    {
        return static::BLOCK === 'range-calendar';
    }

    public function render(): View
    {
        return view('jds::components.calendar.calendar');
    }

    public function rootAttributes(): ComponentAttributeBag
    {
        return $this->attributes->except(['name', 'form', 'aria-label'])->class([
            'jds-'.static::BLOCK,
            'jds-'.static::BLOCK.'--week-view' => $this->unit === 'weeks',
            'jds-'.static::BLOCK.'--day-view' => $this->unit === 'days',
        ])->merge([
            'id' => $this->uid,
            'role' => 'application',
            'aria-label' => $this->gridLabel(),
            'data-slot' => static::BLOCK,
            'data-disabled' => $this->isDisabled ? 'true' : null,
            'data-readonly' => $this->isReadOnly ? 'true' : null,
            'data-invalid' => $this->isInvalid ? 'true' : null,
            'data-jds-calendar' => json_encode([
                'label' => $this->label(),
                'locale' => $this->locale,
                'min' => $this->minValue,
                'max' => $this->maxValue,
                'selected' => $this->selected,
                'initialFocus' => $this->focusedValue ?? $this->defaultFocusedValue,
                'multiple' => $this->selectionMode === 'multiple',
                'range' => $this->isRange(),
                'allowsNonContiguousRanges' => $this->allowsNonContiguousRanges,
                'unit' => $this->unit,
                'duration' => $this->duration,
                'alignment' => $this->selectionAlignment,
                'pageBehavior' => $this->pageBehavior,
                'firstDay' => $this->firstDayOfWeek,
                'weeksInMonth' => $this->weeksInMonth,
                'unavailableDates' => $this->unavailableDates,
                'unavailableWeekdays' => array_values(array_intersect(self::WEEKDAYS, $this->unavailableWeekdays)),
                'indicators' => (object) $this->indicators,
                'open' => $this->isYearPickerOpen ?? $this->defaultYearPickerOpen,
                'autoFocus' => $this->autoFocus,
                'name' => $this->attributes->get('name'),
                'form' => $this->attributes->get('form'),
            ], JSON_THROW_ON_ERROR),
        ]);
    }

    public function submissionAttributes(string|int|null $boundary = null): ComponentAttributeBag
    {
        $name = $this->attributes->get('name');
        if ($name && $this->isRange()) {
            if ($boundary !== null) {
                $name .= '['.$boundary.']';
            }
        } elseif ($name && $this->selectionMode === 'multiple' && ! str_ends_with($name, '[]')) {
            $name .= '[]';
        }

        return new ComponentAttributeBag([
            'type' => 'hidden', 'name' => $name, 'form' => $this->attributes->get('form'), 'disabled' => $this->isDisabled,
        ]);
    }

    public function values(): array
    {
        if ($this->isRange()) {
            return ['start' => $this->selected[0] ?? '', 'end' => $this->selected[1] ?? ''];
        }
        return $this->selected ?: ($this->selectionMode === 'single' ? [''] : []);
    }

    public function label(): string
    {
        return $this->attributes->get('aria-label', $this->isKorean() ? '달력' : 'Calendar');
    }

    public function directionLabel(string $direction): string
    {
        return $this->isKorean()
            ? ($direction === 'previous' ? '이전' : '다음')
            : ucfirst($direction);
    }

    public function yearLabel(): string
    {
        return $this->isKorean() ? '연도' : 'year';
    }

    public function yearTriggerLabel(): string
    {
        return $this->heading().($this->isKorean() ? ', 연도 선택' : ', year selector');
    }

    public function gridLabel(int $offset = 0): string
    {
        return $this->label().', '.$this->heading($offset);
    }

    public function heading(int $offset = 0, ?array $format = null): string
    {
        [$start, $end] = $this->window($offset);
        $first = $this->format($start, 'LLLL y', 'F Y');
        if ($format !== null) {
            $pattern = implode(' ', array_filter([
                isset($format['weekday']) ? ($format['weekday'] === 'long' ? 'EEEE' : 'EEE') : null,
                isset($format['month']) ? match ($format['month']) {
                    'short' => 'MMM', 'numeric' => 'M', '2-digit' => 'MM', default => 'MMMM',
                } : null,
                isset($format['day']) ? ($format['day'] === '2-digit' ? 'dd' : 'd') : null,
                isset($format['year']) ? ($format['year'] === '2-digit' ? 'yy' : 'y') : null,
            ]));

            return $this->format($start, $pattern ?: 'LLLL y', 'F Y');
        }

        if ($this->unit === 'months') {
            return $first;
        }

        return $this->format($start, 'MMM d', 'M j').' – '.$this->format($end, 'MMM d, y', 'M j, Y');
    }

    public function weekdays(int $offset = 0, string $style = 'short'): array
    {
        [$start] = $this->window($offset);
        $start = $this->unit === 'days' ? $start : $this->weekStart($start);
        $count = $this->unit === 'days' ? min(7, $this->duration) : 7;
        $pattern = match ($style) {
            'long' => 'EEEE', 'narrow' => 'EEEEE', default => 'EEE',
        };

        return array_map(fn ($day) => $this->format($start->modify("+{$day} days"), $pattern, 'D'), range(0, $count - 1));
    }

    public function rows(int $offset = 0): array
    {
        [$start, $end] = $this->window($offset);
        $first = $this->unit === 'days' ? $start : $this->weekStart($start);
        $days = (int) $first->diff($end)->days + 1;
        if ($this->unit === 'months') {
            $days = max($this->weeksInMonth ?? 0, (int) ceil($days / 7)) * 7;
        }
        $cells = [];
        $focus = $this->focusDate()->format('Y-m-d');
        for ($index = 0; $index < $days; $index++) {
            $date = $first->modify("+{$index} days");
            $iso = $date->format('Y-m-d');
            $outside = $date < $start || $date > $end;
            $disabled = $this->isDisabled || $outside || $iso < $this->minValue || $iso > $this->maxValue;
            $unavailable = in_array($iso, $this->unavailableDates, true)
                || in_array(self::WEEKDAYS[(int) $date->format('w')], $this->unavailableWeekdays, true);
            $inSelection = $this->isRange()
                ? $this->selected !== [] && $iso >= $this->selected[0] && $iso <= $this->selected[1]
                : in_array($iso, $this->selected, true);
            $selected = ! $disabled && $inSelection && (! $unavailable || $this->isInvalid);
            $today = $iso === date('Y-m-d');
            $label = $this->format($date, 'EEEE, MMMM d, y', 'l, F j, Y');
            $indicator = $this->indicators[$iso] ?? null;
            $cells[] = [
                'text' => $this->format($date, 'd', 'j'),
                'indicator' => $indicator,
                'attributes' => [
                    'data-date' => $iso,
                    'data-today' => $today ? 'true' : null,
                    'data-selected' => $selected ? 'true' : null,
                    'data-selection-start' => $selected && $this->isRange() && $iso === $this->selected[0] ? 'true' : null,
                    'data-selection-end' => $selected && $this->isRange() && $iso === $this->selected[1] ? 'true' : null,
                    'data-outside-month' => $this->unit === 'months' && $outside ? 'true' : null,
                    'data-outside-visible-range' => $outside ? 'true' : null,
                    'data-disabled' => $disabled ? 'true' : null,
                    'data-unavailable' => $unavailable ? 'true' : null,
                    'data-invalid' => $selected && $this->isInvalid ? 'true' : null,
                    'tabindex' => ! $disabled && $iso === $focus ? '0' : '-1',
                    'aria-label' => $indicator !== null ? $label.', '.$indicator : $label,
                    'aria-current' => $today ? 'date' : null,
                    'aria-disabled' => $disabled || $unavailable ? 'true' : null,
                    'aria-invalid' => $selected && $this->isInvalid ? 'true' : null,
                ],
                'cellAttributes' => [
                    'aria-selected' => $selected ? 'true' : null,
                    'aria-disabled' => $disabled || $unavailable ? 'true' : null,
                ],
            ];
        }

        return array_chunk($cells, 7);
    }

    private function selection(string|array|null $value): array
    {
        if ($value === null) {
            return [];
        }
        if ($this->isRange()) {
            if (! is_array($value) || ! is_string($value['start'] ?? null) || ! is_string($value['end'] ?? null)
                || $value['start'] > $value['end']) {
                throw new InvalidArgumentException('RangeCalendar requires a start and end date in chronological order.');
            }
            self::date($value['start']);
            self::date($value['end']);

            return [$value['start'], $value['end']];
        }
        if (is_array($value) !== ($this->selectionMode === 'multiple')) {
            throw new InvalidArgumentException('Calendar values must match the selection mode.');
        }
        $values = is_array($value) ? $value : [$value];
        foreach ($values as $date) {
            self::date($date);
        }

        return array_values(array_unique($values));
    }

    private static function date(string $iso): DateTimeImmutable
    {
        if (! preg_match('/\A(\d{4})-(\d{2})-(\d{2})\z/', $iso, $parts)
            || ! checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])) {
            throw new InvalidArgumentException('JED Calendar dates must use YYYY-MM-DD.');
        }

        return new DateTimeImmutable($iso, new DateTimeZone('UTC'));
    }

    private function focusDate(): DateTimeImmutable
    {
        $focus = $this->focusedValue ?? $this->defaultFocusedValue ?? $this->selected[0] ?? date('Y-m-d');

        return self::date(max($this->minValue, min($this->maxValue, $focus)));
    }

    private function weekStart(DateTimeImmutable $date): DateTimeImmutable
    {
        $locale = $this->locale ?? 'en-US';
        $calendar = $this->intlCalendar();
        $first = $this->firstDayOfWeek === null
            ? (($calendar?->getFirstDayOfWeek() ?: (preg_match('/^(en-US|ko|ja)/i', $locale) ? 1 : 2)) - 1)
            : array_search($this->firstDayOfWeek, self::WEEKDAYS, true);
        $back = ((int) $date->format('w') - $first + 7) % 7;

        return $date->modify("-{$back} days");
    }

    private function window(int $offset): array
    {
        $focus = $this->focusDate();
        $alignment = match ($this->selectionAlignment) {
            'start' => 0, 'end' => $this->duration - 1, default => intdiv($this->duration - 1, 2),
        };
        if ($this->unit === 'days') {
            $first = $this->duration > 7 ? $this->weekStart($focus) : $focus;
            $start = $first->modify(($offset - $alignment).' days');

            return [$start, $start->modify('+'.($this->duration - 1).' days')];
        }
        if ($this->unit === 'weeks') {
            $start = $this->weekStart($focus)->modify(($offset - $alignment).' weeks');

            return [$start, $start->modify('+'.($this->duration * 7 - 1).' days')];
        }
        $start = $this->monthStart($focus);
        $shift = $offset - $alignment;
        for ($index = 0; $index < abs($shift); $index++) {
            $start = $shift > 0 ? $this->nextMonth($start) : $this->monthStart($start->modify('-1 day'));
        }

        return [$start, $this->nextMonth($start)->modify('-1 day')];
    }

    private function intlCalendar(): ?IntlCalendar
    {
        if (class_exists(IntlCalendar::class)) {
            $this->calendar ??= IntlCalendar::createInstance('UTC', $this->locale ?? 'en-US');
        }

        return $this->calendar;
    }

    private function monthStart(DateTimeImmutable $date): DateTimeImmutable
    {
        $calendar = $this->intlCalendar();
        if ($calendar === null || $calendar->getType() === 'gregorian') {
            return $date->modify('first day of this month');
        }
        $calendar->setTime($date->getTimestamp() * 1000.0);
        $back = (int) $calendar->get(IntlCalendar::FIELD_DAY_OF_MONTH) - 1;

        return $date->modify("-{$back} days");
    }

    private function nextMonth(DateTimeImmutable $start): DateTimeImmutable
    {
        $calendar = $this->intlCalendar();
        if ($calendar === null || $calendar->getType() === 'gregorian') {
            return $start->modify('first day of next month');
        }
        $calendar->setTime($start->getTimestamp() * 1000.0);
        $length = (int) $calendar->getActualMaximum(IntlCalendar::FIELD_DAY_OF_MONTH);

        return $start->modify("+{$length} days");
    }

    private function format(DateTimeImmutable $date, string $pattern, string $fallback): string
    {
        if ($this->isKorean() && $pattern === 'LLLL y') {
            return $date->format('Y년 n월');
        }
        if (class_exists(IntlDateFormatter::class)) {
            $formatter = $this->formatters[$pattern] ??= IntlDateFormatter::create(
                $this->locale ?? 'en-US', IntlDateFormatter::NONE, IntlDateFormatter::NONE, 'UTC', IntlDateFormatter::TRADITIONAL, $pattern,
            );

            return ($formatter ? $formatter->format($date) : false) ?: $date->format($fallback);
        }

        return $date->format($fallback);
    }

    private function isKorean(): bool
    {
        return str_starts_with(strtolower($this->locale ?? ''), 'ko');
    }
}
