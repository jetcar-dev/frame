<?php

namespace Jetcar\Jds\Components\DateField;

use DateTimeImmutable;
use DateTimeZone;
use IntlCalendar;
use IntlDateFormatter;
use IntlDatePatternGenerator;
use InvalidArgumentException;
use Jetcar\Jds\Components\DateInputGroup\SegmentedField;

class DateField extends SegmentedField
{
    protected const SLOT = 'date-field';

    public function __construct(
        public bool $fullWidth = false,
        public ?string $value = null,
        public ?string $defaultValue = null,
        public ?string $placeholderValue = null,
        public ?string $minValue = null,
        public ?string $maxValue = null,
        public string $granularity = 'day',
        public ?int $hourCycle = null,
        public ?string $locale = null,
        public ?bool $shouldForceLeadingZeros = null,
        public bool $isDisabled = false,
        public bool $isReadOnly = false,
        public bool $isRequired = false,
        public ?bool $isInvalid = null,
        public array $validationErrors = [],
        public string $validationBehavior = 'native',
        public bool $autoFocus = false,
    ) {
        if (! in_array($granularity, ['day', 'hour', 'minute', 'second'], true)
            || ! in_array($hourCycle, [null, 12, 24], true)
            || ! in_array($validationBehavior, ['native', 'aria'], true)) {
            throw new InvalidArgumentException('Invalid JED DateField formatting or validation option.');
        }

        $this->value = $this->parseDate($value);
        $this->defaultValue = $this->parseDate($defaultValue);
        $this->placeholderValue = $this->parseDate($placeholderValue);
        $this->minValue = $this->parseDate($minValue);
        $this->maxValue = $this->parseDate($maxValue);

        if ($this->minValue !== null && $this->maxValue !== null && $this->minValue > $this->maxValue) {
            throw new InvalidArgumentException('JED DateField min-value must be at or before max-value.');
        }

        $this->initialize();
    }

    public function segments(): array
    {
        return $this->dateSegments($this->value ?? $this->defaultValue);
    }

    protected function dateSegments(?string $initial, bool $indian = false): array
    {
        [$year, $month, $day] = array_map('intval', explode('-', substr($initial ?? '2000-01-01', 0, 10)));
        $era = '';
        if ($indian && class_exists(IntlCalendar::class)) {
            $date = new DateTimeImmutable($initial ?? '2000-01-01', new DateTimeZone('UTC'));
            $calendar = IntlCalendar::createInstance('UTC', $this->locale);
            $calendar->setTime($date->getTimestamp() * 1000.0);
            $year = $calendar->get(IntlCalendar::FIELD_YEAR);
            $month = $calendar->get(IntlCalendar::FIELD_MONTH) + 1;
            $day = $calendar->get(IntlCalendar::FIELD_DAY_OF_MONTH);
            $era = (new IntlDateFormatter($this->locale, 0, 0, 'UTC', $calendar, 'G'))->format($date);
        }
        $language = strtolower(preg_split('/[-_]/', $this->locale ?? 'en-US')[0]);
        $placeholders = match ($language) {
            'ko' => ['연도', '월', '일'],
            'de' => ['jjjj', 'mm', 'tt'],
            'es' => ['aaaa', 'mm', 'dd'],
            'ja', 'zh' => ['年', '月', '日'],
            'fr' => ['aaaa', 'mm', 'jj'],
            default => ['yyyy', 'mm', 'dd'],
        };
        $types = [
            'y' => ['year', $year, 9999, $placeholders[0]],
            'M' => ['month', $month, 12, $placeholders[1]],
            'd' => ['day', $day, 31, $placeholders[2]],
        ];
        $pattern = class_exists(IntlDatePatternGenerator::class)
            ? IntlDatePatternGenerator::create($this->locale ?? 'en-US')?->getBestPattern('yMd')
            : null;
        preg_match_all('/y+|M+|d+|G+|[^yMdG]+/u', $pattern ?: 'M/d/y', $parts);
        $segments = [];
        foreach ($parts[0] as $part) {
            if (! isset($types[$part[0]])) {
                $segments[] = ['type' => 'literal', 'text' => $part[0] === 'G' ? $era : $part];
                continue;
            }
            [$type, $value, $max, $placeholder] = $types[$part[0]];
            $pad = $type !== 'year' && ($this->shouldForceLeadingZeros ?? strlen($part) === 2);
            $segments[] = [
                'type' => $type,
                'text' => $initial === null ? $placeholder : ($pad ? sprintf('%02d', $value) : (string) $value),
                'value' => $initial === null ? null : $value,
                'min' => 1,
                'max' => $max,
            ];
        }
        if ($this->granularity !== 'day') {
            $segments[] = ['type' => 'literal', 'text' => ', '];
            array_push($segments, ...$this->timeSegments(
                $initial === null ? null : substr($initial, 11),
                $this->placeholderValue === null ? null : substr($this->placeholderValue, 11),
            ));
        }

        return $segments;
    }

    protected function parseDate(?string $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        if (! preg_match('/\A(\d{4})-(\d{2})-(\d{2})(?:T((?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?))?\z/', $value, $parts)
            || ! checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])) {
            throw new InvalidArgumentException('JED DateField requires YYYY-MM-DD or YYYY-MM-DDTHH:mm[:ss].');
        }

        $date = substr($value, 0, 10);
        if ($this->granularity === 'day') {
            return $date;
        }
        $time = $parts[4] ?? '00:00:00';

        return $date.'T'.$time.(strlen($time) === 5 ? ':00' : '');
    }
}
