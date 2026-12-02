<?php

namespace Jetcar\Jds\Components\Overlay;

use Illuminate\View\ComponentAttributeBag;
use InvalidArgumentException;

final class Sheet extends Modal
{
    protected const KIND = 'sheet';

    public function __construct(
        bool $defaultOpen = false,
        ?bool $isOpen = null,
        bool $reduceMotion = false,
        public string $placement = 'bottom',
        public bool $isDismissable = true,
        public bool $isDetached = false,
        public array $snapPoints = [],
    ) {
        parent::__construct($defaultOpen, $isOpen, $reduceMotion);

        if (! in_array($placement, ['bottom', 'top', 'left', 'right'], true)) {
            throw new InvalidArgumentException('Invalid Frame sheet placement.');
        }

        $points = array_values($snapPoints);
        if (in_array(end($points), [1, '1', '100%'], true)) array_pop($points);
        foreach ($points as $point) {
            if ((! is_numeric($point) && ! is_string($point)) || (is_numeric($point) && $point <= 0)) {
                throw new InvalidArgumentException('Invalid Frame sheet snap point.');
            }
        }
        $this->snapPoints = $points;
    }

    public function shellAttributes(): ComponentAttributeBag
    {
        return parent::shellAttributes()->merge(['role' => $this->dialogRole()]);
    }
}
