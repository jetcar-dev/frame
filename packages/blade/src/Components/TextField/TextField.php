<?php

namespace Jetcar\Jds\Components\TextField;

use Illuminate\Contracts\View\View;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use InvalidArgumentException;
use Jetcar\Jds\Support\FieldAttributes;

class TextField extends Component
{
    protected const SLOT = 'textfield';

    private const CONTROL_ATTRIBUTES = [
        'id', 'name', 'type', 'value', 'form', 'required', 'disabled', 'readonly', 'autofocus',
        'autocomplete', 'inputmode', 'enterkeyhint', 'placeholder', 'pattern', 'minlength', 'maxlength',
        'min', 'max', 'step', 'list', 'spellcheck', 'autocapitalize', 'tabindex',
    ];

    private string $generatedId;

    private ?ComponentAttributeBag $control = null;

    private ?string $descriptionId = null;

    private ?string $errorId = null;

    public function __construct(
        public string $variant = 'primary',
        public bool $fullWidth = false,
        public bool $isRequired = false,
        public bool $isDisabled = false,
        public bool $isReadOnly = false,
        public ?bool $isInvalid = null,
        public ?string $defaultValue = null,
        public array $validationErrors = [],
    ) {
        if (! in_array($this->variant, ['primary', 'secondary'], true)) {
            throw new InvalidArgumentException("Invalid JED text field variant: {$this->variant}.");
        }

        $this->generatedId = 'jds-text-field-'.Str::uuid();
    }

    public function jdsTextField(): self
    {
        return $this;
    }

    public function controlAttributes(ComponentAttributeBag $attributes, bool $textarea = false): ComponentAttributeBag
    {
        if ($this->control !== null) {
            throw new InvalidArgumentException('A JED text field accepts one input or textarea, including inside InputGroup.');
        }

        $defaults = $this->attributes->filter(fn ($value, $name) => $this->belongsToControl($name))->all();
        if ($textarea) {
            unset($defaults['type']);
        }

        // Both bags already contain Blade-escaped values.
        $control = $attributes->merge($defaults, escape: false)->all();
        $control['id'] ??= $this->generatedId;
        $control['value'] ??= $this->defaultValue === null ? null : e($this->defaultValue);
        $control['required'] = $this->isRequired || self::hasAttribute($control['required'] ?? null);
        $control['disabled'] = $this->isDisabled || self::hasAttribute($control['disabled'] ?? null);
        $control['readonly'] = $this->isReadOnly || self::hasAttribute($control['readonly'] ?? null);

        if (($this->isInvalid ?? ($this->validationErrors !== []))
            || $this->attributes->get('data-invalid') === 'true'
            || ($control['data-invalid'] ?? null) === 'true') {
            $control['aria-invalid'] = 'true';
        }

        $control = FieldAttributes::normalizeAriaStates($control);
        $this->control = new ComponentAttributeBag($control);
        $control['aria-describedby'] = $this->generatedId.'-links';

        return new ComponentAttributeBag($control);
    }

    public function labelAttributes(ComponentAttributeBag $attributes): ComponentAttributeBag
    {
        return $attributes->merge(['for' => $this->generatedId.'-label']);
    }

    public function messageAttributes(ComponentAttributeBag $attributes, bool $error = false, bool $hasContent = true): ComponentAttributeBag
    {
        $id = $attributes->get('id') ?? $this->generatedId.($error ? '-error' : '-description');
        if ($hasContent && ! self::hasAttribute($attributes->get('hidden'))) {
            if ($error) {
                $this->errorId = (string) $id;
            } else {
                $this->descriptionId = (string) $id;
            }
        }

        return $attributes->merge(['id' => $id], escape: false);
    }

    public function fieldAttributes(): ComponentAttributeBag
    {
        $class = 'jds-'.static::SLOT;

        return $this->attributes->filter(fn ($value, $name) => ! $this->belongsToControl($name))
            ->class([$class, $class.'--full-width' => $this->fullWidth])
            ->merge(['data-slot' => static::SLOT] + $this->stateAttributes());
    }

    public function stateAttributes(): array
    {
        return [
            'data-invalid' => $this->invalid() ? 'true' : null,
            'data-required' => $this->control?->get('required') ? 'true' : null,
            'data-disabled' => $this->control?->get('disabled') ? 'true' : null,
            'data-readonly' => $this->control?->get('readonly') ? 'true' : null,
        ];
    }

    public function fieldContent(ComponentSlot $slot): HtmlString
    {
        // Blade renders sibling slots before this view, so their IDs are now available.
        $ids = preg_split('/\s+/', trim((string) $this->control?->get('aria-describedby')), flags: PREG_SPLIT_NO_EMPTY);
        $activeId = $this->invalid() ? $this->errorId : $this->descriptionId;
        $ids = array_diff($ids, [$this->descriptionId, $this->errorId]);
        if ($activeId !== null) {
            $ids[] = $activeId;
        }

        return new HtmlString(strtr($slot->toHtml(), [
            'for="'.$this->generatedId.'-label"' => (string) new ComponentAttributeBag(['for' => $this->control?->get('id')]),
            ' aria-describedby="'.$this->generatedId.'-links"' => $ids === [] ? '' : ' '.new ComponentAttributeBag([
                'aria-describedby' => implode(' ', array_unique($ids)),
            ]),
        ]));
    }

    public function render(): View
    {
        return view('jds::components.textfield.textfield');
    }

    private function invalid(): bool
    {
        return ! in_array($this->control?->get('aria-invalid'), [null, '', 'false'], true);
    }

    private function belongsToControl(string $name): bool
    {
        return in_array($name, self::CONTROL_ATTRIBUTES, true)
            || str_starts_with($name, 'aria-')
            || str_starts_with($name, 'on')
            || str_starts_with($name, 'wire:model')
            || str_starts_with($name, 'x-model');
    }

    private static function hasAttribute(mixed $value): bool
    {
        return $value !== null && $value !== false;
    }
}
