<?php

namespace Jetcar\Jds\Components\TimeField;

use InvalidArgumentException;
use Jetcar\Jds\Components\DateInputGroup\SegmentedField;

final class TimeField extends SegmentedField
{
    protected const SLOT = 'time-field';

    public function __construct(
        public bool $fullWidth = false,
        public ?string $value = null,
        public ?string $defaultValue = null,
        public ?string $placeholderValue = null,
        public ?string $minValue = null,
        public ?string $maxValue = null,
        public string $granularity = 'minute',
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
        if (! in_array($granularity, ['hour', 'minute', 'second'], true)
            || ! in_array($hourCycle, [null, 12, 24], true)
            || ! in_array($validationBehavior, ['native', 'aria'], true)) {
            throw new InvalidArgumentException('Invalid JED TimeField formatting or validation option.');
        }

        $this->value = self::parseTime($value);
        $this->defaultValue = self::parseTime($defaultValue);
        $this->placeholderValue = self::parseTime($placeholderValue);
        $this->minValue = self::parseTime($minValue);
        $this->maxValue = self::parseTime($maxValue);

        if ($this->minValue !== null && $this->maxValue !== null && $this->minValue > $this->maxValue) {
            throw new InvalidArgumentException('JED TimeField min-value must be at or before max-value.');
        }

        $this->initialize();
    }

    public function segments(): array
    {
        return $this->timeSegments($this->value ?? $this->defaultValue, $this->placeholderValue);
    }

    private static function parseTime(?string $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (! preg_match('/\A(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?\z/', $value)) {
            throw new InvalidArgumentException('JED TimeField requires a time in HH:mm or HH:mm:ss format.');
        }

        return strlen($value) === 5 ? $value.':00' : $value;
    }
}
