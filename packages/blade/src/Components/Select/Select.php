<?php

namespace Jetcar\Jds\Components\Select;

use Illuminate\Contracts\View\View;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use InvalidArgumentException;
use Jetcar\Jds\Support\FieldAttributes;
use Jetcar\Jds\Support\VisualOptions;

class Select extends Component
{
    public const COMPONENT = 'select';

    private string $uid;

    private array $options = [];

    private array $selection;

    private ?string $labelId = null;

    private array $messageIds = [];

    public function __construct(
        public string|array|null $value = null,
        public string|array|null $defaultValue = null,
        public string $selectionMode = 'single',
        public string $variant = 'primary',
        public ?string $placeholder = null,
        public bool $fullWidth = false,
        public bool $isRequired = false,
        public bool $isDisabled = false,
        public ?bool $isInvalid = null,
        public string $validationBehavior = 'native',
        public array $validationErrors = [],
        public array $disabledKeys = [],
        public bool $defaultOpen = false,
        public ?bool $isOpen = null,
        public bool $autoFocus = false,
        public bool $allowsEmptyCollection = false,
        public string $size = 'md',
        public ?string $radius = null,
    ) {
        VisualOptions::validate($this->radius, $this->size);
        $initial = $value ?? $defaultValue;
        if (! in_array($selectionMode, ['single', 'multiple'], true)
            || ! in_array($variant, static::COMPONENT === 'combo-box' ? ['primary', 'secondary'] : ['primary', 'secondary', 'outline'], true)
            || ! in_array($validationBehavior, ['native', 'aria'], true)
            || ($initial !== null && is_array($initial) !== ($selectionMode === 'multiple'))) {
            throw new InvalidArgumentException('Invalid JED '.static::COMPONENT.' options.');
        }
        $this->selection = $initial === null || $initial === '' ? [] : array_values(array_unique((array) $initial));
        $this->placeholder ??= static::COMPONENT === 'autocomplete' ? 'Select an item' : 'Select an option';
        $this->uid = 'jds-'.static::COMPONENT.'-'.Str::uuid();
    }

    public function jdsSelect(): self
    {
        return $this;
    }

    public function rootAttributes(): ComponentAttributeBag
    {
        return $this->attributes
            ->except(['name', 'form', 'autocomplete', 'required', 'disabled', 'autofocus', 'aria-label', 'aria-labelledby', 'aria-describedby', 'aria-invalid', 'aria-details'])
            ->class(['jds-'.static::COMPONENT, 'jds-'.static::COMPONENT.'--'.$this->variant, 'jds-'.static::COMPONENT.'--full-width' => $this->fullWidth])
            ->merge([
                'id' => $this->uid,
                'data-slot' => static::COMPONENT,
                'data-required' => $this->required() ? 'true' : null,
                'data-disabled' => $this->disabled() ? 'true' : null,
                'data-invalid' => $this->invalid() ? 'true' : null,
                'data-jds-forced-invalid' => $this->invalid() ? 'true' : null,
                'data-placeholder' => $this->placeholder,
                'data-variant' => $this->variant,
                'data-default-open' => ($this->isOpen ?? $this->defaultOpen) ? 'true' : null,
                'data-autofocus' => ($this->autoFocus || $this->attributes->has('autofocus')) ? 'true' : null,
                'data-validation-behavior' => $this->validationBehavior,
                'data-allows-empty-collection' => static::COMPONENT !== 'select' && $this->allowsEmptyCollection ? 'true' : null,
                'data-disabled-keys' => json_encode(array_values($this->disabledKeys), JSON_THROW_ON_ERROR),
                'data-jds-default-value' => json_encode($this->selection, JSON_THROW_ON_ERROR),
            ]);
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

    public function triggerAttributes(ComponentAttributeBag $attributes, bool $fullWidth): ComponentAttributeBag
    {
        $aria = $this->attributes->only(['aria-label', 'aria-labelledby', 'aria-describedby', 'aria-details'])->all();
        if (! isset($aria['aria-label']) && ! isset($aria['aria-labelledby'])) {
            $aria['aria-labelledby'] = $this->uid.'-label-ref';
        }
        $aria['aria-describedby'] = FieldAttributes::idReferences($aria['aria-describedby'] ?? null, $this->uid.'-messages');

        return $attributes->class([
            'jds-'.static::COMPONENT.'__trigger',
            'jds-'.static::COMPONENT.'__trigger--'.$this->size => $this->size !== 'md',
            VisualOptions::radiusClass($this->radius),
            'jds-'.static::COMPONENT.'__trigger--full-width' => $fullWidth,
        ])->merge($aria + [
            'type' => 'button', 'id' => $this->uid.'-trigger', 'data-slot' => static::COMPONENT.'-trigger',
            'aria-haspopup' => static::COMPONENT === 'select' ? 'listbox' : 'dialog', 'aria-expanded' => 'false',
            'aria-invalid' => $this->invalid() ? 'true' : null, 'disabled' => $this->disabled(),
        ]);
    }

    public function valueAttributes(ComponentAttributeBag $attributes): ComponentAttributeBag
    {
        return $attributes->class('jds-'.static::COMPONENT.'__value')->merge([
            'id' => $this->uid.'-value', 'data-slot' => static::COMPONENT.'-value',
            'data-placeholder' => $this->selection === [] ? 'true' : null,
        ]);
    }

    public function valueMarker(): string
    {
        return $this->uid.'-value-marker';
    }

    public function listAttributes(ComponentAttributeBag $attributes): ComponentAttributeBag
    {
        return $attributes->merge([
            'id' => $this->uid.'-list', 'aria-labelledby' => $this->uid.'-label-ref',
            'aria-multiselectable' => $this->selectionMode === 'multiple' ? 'true' : null,
            'aria-required' => $this->required() ? 'true' : null,
        ]);
    }

    public function registerOption(string $value, string $text, bool $disabled): array
    {
        if ($value === '' || isset($this->options[$value])) {
            throw new InvalidArgumentException('JED Select option values must be unique and non-empty.');
        }
        $option = [
            'value' => $value,
            'text' => $text,
            'disabled' => $disabled || in_array($value, $this->disabledKeys, true),
            'selected' => in_array($value, $this->selection, true),
        ];
        $this->options[$value] = $option;

        return $option;
    }

    public function options(): array
    {
        return $this->options;
    }

    public function nativeAttributes(): ComponentAttributeBag
    {
        $attributes = $this->attributes->only(['name', 'form', 'autocomplete']);
        $multiple = $this->selectionMode === 'multiple';
        $name = $attributes->get('name');
        if ($multiple && $name && ! str_ends_with($name, '[]')) {
            $attributes = $attributes->except('name')->merge(['name' => $name.'[]']);
        }

        return $attributes->merge([
            'data-jds-select-native' => true,
            'aria-hidden' => 'true', 'tabindex' => '-1', 'multiple' => $multiple,
            'required' => $this->required() && $this->validationBehavior === 'native', 'disabled' => $this->disabled(),
        ]);
    }

    public function fieldContent(ComponentSlot $slot): HtmlString
    {
        $initial = array_filter(array_map(fn ($key) => $this->options[$key] ?? null, $this->selection));
        $label = $this->labelId ?? $this->attributes->get('aria-labelledby');
        $html = str_replace(
            ' aria-labelledby="'.$this->uid.'-label-ref"',
            $label === null ? '' : ' '.new ComponentAttributeBag(['aria-labelledby' => $label]),
            $slot->toHtml(),
        );
        $html = FieldAttributes::replaceDescriptionReference(
            $html, $this->uid.'-messages', $this->messageIds[$this->invalid() ? 'error' : 'description'] ?? null,
        );

        return new HtmlString(str_replace(
            $this->valueMarker(),
            e($initial === [] ? $this->placeholder : implode(', ', array_column($initial, 'text'))),
            $html,
        ));
    }

    public function render(): View
    {
        return view('jds::components.select.select');
    }

    private function disabled(): bool
    {
        return $this->isDisabled || $this->attributes->has('disabled');
    }

    private function required(): bool
    {
        return $this->isRequired || $this->attributes->has('required');
    }

    private function invalid(): bool
    {
        return $this->isInvalid ?? ($this->validationErrors !== [] || in_array($this->attributes->get('aria-invalid'), [true, 'true'], true));
    }
}
