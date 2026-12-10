<?php

namespace Jetcar\Jds\Components\Reasoning;

use Illuminate\Contracts\View\View;
use Jetcar\Jds\Components\Disclosure\DisclosureSection;
use InvalidArgumentException;

final class Reasoning extends DisclosureSection
{
    protected const SLOT_PREFIX = 'reasoning';

    public function __construct(
        public string $status = 'complete',
        public ?string $duration = null,
        public bool $autoExpand = true,
        public int|float|string $collapseDelay = 1000,
        string|int|null $id = null,
        bool $defaultExpanded = false,
        ?bool $isExpanded = null,
        bool $isDisabled = false,
    ) {
        if (! in_array($status, ['streaming', 'complete', 'stopped', 'error'], true)
            || ($collapseDelay !== 'Infinity' && (! is_numeric($collapseDelay) || (float) $collapseDelay < 0))) {
            throw new InvalidArgumentException('Reasoning expects a valid status and a nonnegative collapse-delay, or Infinity.');
        }
        parent::__construct(id: $id, isDisabled: $isDisabled, defaultExpanded: $defaultExpanded, isExpanded: $isExpanded);
    }

    public function jdsReasoning(): self { return $this; }

    public function render(): View { return view('jds::components.reasoning.reasoning'); }
}
