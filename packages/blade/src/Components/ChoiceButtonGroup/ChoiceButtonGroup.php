<?php

namespace Jetcar\Jds\Components\ChoiceButtonGroup;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use InvalidArgumentException;
use Jetcar\Jds\Components\CheckboxGroup\CheckboxGroup;
use Jetcar\Jds\Components\RadioGroup\RadioGroup;

abstract class ChoiceButtonGroup extends Component
{
    public function __construct(
        protected CheckboxGroup|RadioGroup $group,
        public string $layout,
        public string $type,
    ) {
        if (! in_array($layout, ['flex', 'grid'], true)) {
            throw new InvalidArgumentException("Invalid JDS choice button group layout: {$layout}.");
        }
    }

    public function jdsChoiceButtonGroup(): self
    {
        return $this;
    }

    public function group(): CheckboxGroup|RadioGroup
    {
        return $this->group;
    }

    public function withAttributes(array $attributes)
    {
        parent::withAttributes($attributes);
        $this->group->withAttributes($this->attributes->merge(['data-slot' => $this->type.'-button-group'])->getAttributes());

        return $this;
    }

    public function groupAttributes(): ComponentAttributeBag
    {
        $block = 'jds-'.$this->type.'-button-group';
        return $this->group->groupAttributes()->class([$block, $block.'--grid' => $this->layout === 'grid']);
    }

    public function render(): View
    {
        return view('jds::components.choice-button-group.choice-button-group');
    }
}
