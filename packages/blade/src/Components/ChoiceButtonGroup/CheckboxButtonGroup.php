<?php

namespace Jetcar\Jds\Components\ChoiceButtonGroup;

use Jetcar\Jds\Components\CheckboxGroup\CheckboxGroup;

final class CheckboxButtonGroup extends ChoiceButtonGroup
{
    public function __construct(
        ?string $name = null,
        ?array $value = null,
        ?array $defaultValue = null,
        string $layout = 'flex',
        string $variant = 'primary',
        bool $isDisabled = false,
        bool $isRequired = false,
        bool $isReadOnly = false,
        ?bool $isInvalid = null,
        array $validationErrors = [],
        ?string $form = null,
    ) {
        parent::__construct(
            new CheckboxGroup($name, $value, $defaultValue, $variant, $isDisabled, $isRequired, $isReadOnly, $isInvalid, $validationErrors, $form),
            $layout,
            'checkbox',
        );
    }

    public function jdsCheckboxGroup(): CheckboxGroup
    {
        return $this->group;
    }
}
