<?php

namespace Jetcar\Jds\Components\DatePicker;

use Illuminate\View\ComponentAttributeBag;
use Jetcar\Jds\Components\DateField\DateField;

class DatePicker extends DateField
{
    protected const SLOT = 'date-picker';

    public function pickerSlot(): string
    {
        return static::SLOT;
    }

    public function fieldAttributes(): ComponentAttributeBag
    {
        $attributes = $this->attributes;
        $open = $attributes->get('is-open') ?? $attributes->get('default-open');

        return parent::fieldAttributes()->except(['is-open', 'default-open', 'first-day-of-week'])->merge([
            'data-default-open' => in_array($open, [true, '', 'true', 'default-open', 'is-open'], true) ? 'true' : null,
            'data-first-day-of-week' => $attributes->get('first-day-of-week'),
        ]);
    }

    public function triggerDisabled(): bool
    {
        $attributes = $this->submissionAttributes();

        return $attributes->get('disabled') || $attributes->get('readonly');
    }
}
