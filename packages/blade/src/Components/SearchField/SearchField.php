<?php

namespace Jetcar\Jds\Components\SearchField;

use Illuminate\Contracts\View\View;
use Illuminate\View\ComponentAttributeBag;
use Jetcar\Jds\Components\TextField\TextField;

final class SearchField extends TextField
{
    protected const SLOT = 'search-field';

    private bool $empty = true;

    public function jdsSearchField(): self
    {
        return $this;
    }

    public function searchInputAttributes(ComponentAttributeBag $attributes): ComponentAttributeBag
    {
        $input = $this->controlAttributes($attributes);
        $this->empty = (string) $input->get('value') === '';

        return $input;
    }

    public function searchFieldAttributes(bool $embedded): ComponentAttributeBag
    {
        $variant = 'jds-search-field--'.$this->variant;
        if ($embedded) {
            return $this->attributes->class([
                'jds-search-field', $variant, 'jds-search-field--full-width' => $this->fullWidth,
            ])->merge(['data-slot' => self::SLOT]);
        }

        return $this->fieldAttributes()->class($variant)->merge([
            'data-jds-standalone-search' => '',
            'data-empty' => $this->empty ? 'true' : null,
        ]);
    }

    public function render(): View
    {
        return view('jds::components.search-field.search-field');
    }
}
