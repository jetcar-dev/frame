<?php

namespace Jetcar\Jds\Components\InlineSelect;

use Illuminate\Contracts\View\View;
use Illuminate\View\ComponentAttributeBag;
use Jetcar\Jds\Components\Select\Select;

class InlineSelect extends Select
{
    public function rootAttributes(): ComponentAttributeBag
    {
        return parent::rootAttributes()->class('jds-inline-select');
    }

    public function render(): View
    {
        return view('jds::components.select.select');
    }
}
