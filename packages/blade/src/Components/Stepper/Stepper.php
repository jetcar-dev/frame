<?php

namespace Jetcar\Jds\Components\Stepper;

use Illuminate\Contracts\View\View;
use Illuminate\Support\HtmlString;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use InvalidArgumentException;

final class Stepper extends Component
{
    private array $steps = [];
    private array $parts = [];

    public function __construct(
        public string $orientation = 'horizontal',
        public string $size = 'md',
        public int|float|null $currentStep = null,
        public int|float $defaultStep = 0,
        public bool $interactive = false,
    ) {
        if (! in_array($orientation, ['horizontal', 'vertical'], true)
            || ! in_array($size, ['sm', 'md', 'lg'], true)
            || ! is_finite((float) ($currentStep ?? $defaultStep))) {
            throw new InvalidArgumentException('Frame Stepper expects a valid orientation, size and finite step number.');
        }
    }

    public function jdsStepper(): self { return $this; }

    public function step(ComponentAttributeBag $attributes, ComponentSlot $content): HtmlString
    {
        $marker = '<!--jds-step-'.bin2hex(random_bytes(12)).'-->';
        $this->steps[$marker] = compact('attributes', 'content');
        return new HtmlString($marker);
    }

    public function part(string $kind, array $data): HtmlString
    {
        $marker = '<!--jds-stepper-part-'.bin2hex(random_bytes(12)).'-->';
        $this->parts[$marker] = ['kind' => $kind] + $data;
        return new HtmlString($marker);
    }

    public function renderParts(ComponentSlot $slot, bool $clickable): HtmlString
    {
        $step = $this->currentStep ?? $this->defaultStep;
        $replacements = [];
        $index = 0;
        foreach ($this->steps as $marker => $entry) {
            $status = floor($step) === (float) $index ? 'active' : (floor($step) > $index ? 'complete' : 'inactive');
            $context = ['index' => $index, 'status' => $status, 'orientation' => $this->orientation, 'size' => $this->size];
            $content = $entry['content']->toHtml();
            $parts = [];
            $separator = '';
            foreach ($this->parts as $partMarker => $part) {
                if (! str_contains($content, $partMarker)) continue;
                if ($part['kind'] === 'separator') {
                    $progress = min(1, max(0, $part['progress'] ?? ($step - $index)));
                    if ($index < count($this->steps) - 1 || $part['force']) {
                        $separator .= view('jds::components.stepper.separator-entry', $part + $context + ['progressValue' => $progress])->render();
                    }
                    $parts[$partMarker] = '';
                } else {
                    $parts[$partMarker] = view('jds::components.stepper.indicator-entry', $part + $context)->render();
                }
            }
            $replacements[$marker] = view('jds::components.stepper.step-entry', $context + [
                'attributes' => $entry['attributes'], 'clickable' => $clickable,
                'content' => new HtmlString(strtr($content, $parts)), 'separator' => new HtmlString($separator),
            ])->render();
            $index++;
        }
        return new HtmlString(strtr($slot->toHtml(), $replacements));
    }

    public function render(): View { return view('jds::components.stepper.stepper'); }
}
