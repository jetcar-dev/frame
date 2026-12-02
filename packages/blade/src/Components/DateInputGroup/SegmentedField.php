<?php

namespace Jetcar\Jds\Components\DateInputGroup;

use Illuminate\Contracts\View\View;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use InvalidArgumentException;
use Jetcar\Jds\Support\FieldAttributes;

abstract class SegmentedField extends Component
{
    protected string $uid;

    protected ?string $labelId = null;

    private array $messageIds = [];

    private const FORM_ATTRIBUTES = ['name', 'form', 'autocomplete', 'required', 'readonly', 'disabled', 'autofocus'];

    protected const SLOT = '';

    protected function initialize(): void
    {
        $this->uid = 'jds-'.static::SLOT.'-'.Str::uuid();
    }

    abstract public function segments(): array;

    public function inputSegments(?string $boundary = null): array
    {
        return $this->segments();
    }

    public function jdsSegmentedField(): self
    {
        return $this;
    }

    public function labelAttributes(ComponentAttributeBag $attributes): ComponentAttributeBag
    {
        $this->labelId = $attributes->get('id', $this->uid.'-label');

        return $attributes->merge(['id' => $this->labelId]);
    }

    public function messageAttributes(ComponentAttributeBag $attributes, bool $error = false, bool $hasContent = true): ComponentAttributeBag
    {
        $key = $error ? 'error' : 'description';
        $id = $attributes->get('id', $this->uid.'-'.$key);
        if ($hasContent && ! $attributes->has('hidden')) {
            $this->messageIds[$key] = $id;
        }

        return $attributes->merge(['id' => $id]);
    }

    public function fieldAttributes(): ComponentAttributeBag
    {
        return $this->attributes
            ->filter(fn ($value, $name) => ! str_starts_with($name, 'aria-') && ! in_array($name, self::FORM_ATTRIBUTES, true))
            ->class(['jds-'.static::SLOT, 'jds-'.static::SLOT.'--full-width' => $this->fullWidth])
            ->merge([
                'id' => $this->uid,
                'data-slot' => static::SLOT,
                'data-locale' => $this->locale,
                'data-granularity' => $this->granularity,
                'data-hour-cycle' => $this->hourCycle,
                'data-leading-zeros' => $this->shouldForceLeadingZeros === null ? null : ($this->shouldForceLeadingZeros ? 'true' : 'false'),
                'data-placeholder-value' => $this->placeholderValue,
                'data-min' => $this->minValue,
                'data-max' => $this->maxValue,
                'data-validation-behavior' => $this->validationBehavior,
                'data-required' => $this->required() ? 'true' : null,
                'data-disabled' => $this->disabled() ? 'true' : null,
                'data-readonly' => $this->readOnly() ? 'true' : null,
                'data-invalid' => $this->invalid() ? 'true' : null,
                'data-jds-forced-invalid' => $this->invalid() ? 'true' : null,
                'data-autofocus' => $this->autoFocus || $this->flag('autofocus') ? 'true' : null,
            ]);
    }

    public function groupAttributes(ComponentAttributeBag $attributes, string $variant, bool $fullWidth): ComponentAttributeBag
    {
        if (! in_array($variant, ['primary', 'secondary'], true)) {
            throw new InvalidArgumentException("Invalid JED date input group variant: {$variant}.");
        }

        return $attributes->class([
            'jds-date-input-group', 'jds-date-input-group--'.$variant,
            'jds-date-input-group--full-width' => $fullWidth,
        ])->merge([
            'data-slot' => 'date-input-group',
            'data-disabled' => $this->disabled() ? 'true' : null,
            'data-invalid' => $this->invalid() ? 'true' : null,
            'data-readonly' => $this->readOnly() ? 'true' : null,
        ]);
    }

    public function inputAttributes(ComponentAttributeBag $attributes): ComponentAttributeBag
    {
        $aria = $this->attributes->filter(fn ($value, $name) => str_starts_with($name, 'aria-'))->all();
        $input = FieldAttributes::normalizeAriaStates($attributes->merge($aria, escape: false)->all());
        if (! isset($input['aria-label']) && ! isset($input['aria-labelledby'])) {
            $input['aria-labelledby'] = $this->uid.'-label-ref';
        }
        $input['aria-describedby'] = FieldAttributes::idReferences($input['aria-describedby'] ?? null, $this->uid.'-messages');
        if ($this->invalid()) {
            $input['aria-invalid'] = 'true';
        }
        return (new ComponentAttributeBag($input))->class('jds-date-input-group__input')->merge([
            'id' => $this->uid.'-input',
            'data-slot' => 'date-input-group-input',
            'role' => 'group',
        ]);
    }

    public function submissionAttributes(): ComponentAttributeBag
    {
        return $this->attributes->only(['name', 'form', 'autocomplete'])->merge([
            'value' => $this->value ?? $this->defaultValue ?? '',
            'required' => $this->required() && $this->validationBehavior === 'native',
            'disabled' => $this->disabled(),
            'readonly' => $this->readOnly(),
        ]);
    }

    public function fieldContent(ComponentSlot $slot): HtmlString
    {
        $html = FieldAttributes::replaceDescriptionReference(
            $slot->toHtml(),
            $this->uid.'-messages',
            $this->messageIds[$this->invalid() ? 'error' : 'description'] ?? null,
        );

        return new HtmlString(str_replace(
            ' aria-labelledby="'.$this->uid.'-label-ref"',
            $this->labelId === null ? '' : ' '.new ComponentAttributeBag(['aria-labelledby' => $this->labelId]),
            $html,
        ));
    }

    protected function timeSegments(?string $initial, ?string $placeholder): array
    {
        [$hour, $minute, $second] = array_map('intval', explode(':', $initial ?? $placeholder ?? '00:00:00'));
        $format24 = $this->hourCycle === 24;
        $period = $hour >= 12 ? 1 : 0;
        $displayHour = $format24 ? $hour : ($hour % 12 ?: 12);
        $display = [
            'hour' => [$displayHour, ($this->shouldForceLeadingZeros ?? $format24) ? sprintf('%02d', $displayHour) : (string) $displayHour, '––', $format24 ? 0 : 1, $format24 ? 23 : 12],
            'minute' => [$minute, sprintf('%02d', $minute), '––', 0, 59],
            'second' => [$second, sprintf('%02d', $second), '––', 0, 59],
            'dayPeriod' => [$period, $period ? 'PM' : 'AM', $period ? 'PM' : 'AM', 0, 1],
        ];
        $parts = ["\u{2066}", 'hour'];
        if ($this->granularity !== 'hour') {
            array_push($parts, ':', 'minute');
        }
        if ($this->granularity === 'second') {
            array_push($parts, ':', 'second');
        }
        $parts[] = "\u{2069}";
        if (! $format24) {
            array_push($parts, "\u{202F}", 'dayPeriod');
        }

        return array_map(function (string $part) use ($initial, $display): array {
            if (! isset($display[$part])) {
                return ['type' => 'literal', 'text' => $part];
            }
            [$value, $text, $placeholder, $min, $max] = $display[$part];

            return [
                'type' => $part, 'text' => $initial === null ? $placeholder : $text,
                'value' => $initial === null ? null : $value, 'min' => $min, 'max' => $max,
            ];
        }, $parts);
    }

    public function segmentAttributes(array $segment, ComponentAttributeBag $attributes): ComponentAttributeBag
    {
        $base = ['class' => 'jds-date-input-group__segment', 'data-slot' => 'date-input-group-segment', 'data-type' => $segment['type']];
        if ($segment['type'] === 'literal') {
            return new ComponentAttributeBag($base + ['aria-hidden' => 'true']);
        }
        $placeholder = $segment['value'] === null;
        $name = $segment['type'] === 'dayPeriod' ? 'AM/PM' : $segment['type'];
        $invalid = $this->invalid();
        if ($id = $attributes->get('id')) {
            $attributes = $attributes->except('id')->merge(['id' => $id.'-'.$segment['type']]);
        }

        return $attributes->merge($base + [
            'role' => 'spinbutton',
            'aria-label' => $name,
            'aria-valuemin' => $segment['min'],
            'aria-valuemax' => $segment['max'],
            'aria-valuenow' => $segment['value'],
            'aria-valuetext' => $placeholder ? 'Empty' : $segment['text'],
            'aria-invalid' => $invalid ? 'true' : null,
            'aria-readonly' => $this->readOnly() ? 'true' : null,
            'aria-disabled' => $this->disabled() ? 'true' : null,
            'aria-required' => $this->required() ? 'true' : null,
            'data-placeholder' => $placeholder ? 'true' : null,
            'data-disabled' => $this->disabled() ? 'true' : null,
            'data-invalid' => $invalid ? 'true' : null,
        ]);
    }

    public function render(): View
    {
        return view('jds::components.date-input-group.field', ['valueAttribute' => 'data-jds-'.static::SLOT.'-value']);
    }

    private function flag(string $name): bool
    {
        return $this->attributes->has($name) && ! in_array($this->attributes->get($name), [null, false], true);
    }

    private function invalid(): bool
    {
        return $this->isInvalid ?? ($this->validationErrors !== [] || in_array($this->attributes->get('aria-invalid'), [true, 'true'], true));
    }

    private function required(): bool
    {
        return $this->isRequired || $this->flag('required');
    }

    private function disabled(): bool
    {
        return $this->isDisabled || $this->flag('disabled');
    }

    private function readOnly(): bool
    {
        return $this->isReadOnly || $this->flag('readonly');
    }
}
