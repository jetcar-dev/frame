<?php

namespace Jetcar\Jds\Components\Accordion;

use Illuminate\Contracts\View\View;
use Jetcar\Jds\Components\Disclosure\DisclosureSection;

final class AccordionItem extends DisclosureSection
{
    protected const SLOT_PREFIX = 'accordion';
    protected const PANEL_PART = 'panel';

    public function jdsAccordionItem(): self
    {
        return $this;
    }

    public function expanded(?Accordion $accordion = null): bool
    {
        return $this->isExpanded ?? ($accordion?->isOpen($this->key, $this->defaultExpanded) ?? $this->defaultExpanded);
    }

    public function render(): View
    {
        return view('jds::components.accordion.item');
    }
}
