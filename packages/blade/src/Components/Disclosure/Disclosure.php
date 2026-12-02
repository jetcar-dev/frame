<?php

namespace Jetcar\Jds\Components\Disclosure;

use Illuminate\Contracts\View\View;

final class Disclosure extends DisclosureSection
{
    public function jdsDisclosure(): self
    {
        return $this;
    }

    public function expanded(?DisclosureGroup $group = null): bool
    {
        return $group?->isOpen($this->key) ?? parent::expanded();
    }

    public function render(): View
    {
        return view('jds::components.disclosure.disclosure');
    }
}
