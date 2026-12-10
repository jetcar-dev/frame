<?php

namespace Jetcar\Jds\Components\ChainOfThought;

use Illuminate\Contracts\View\View;
use Illuminate\Support\HtmlString;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use InvalidArgumentException;

final class ChainOfThought extends Component
{
    private array $steps = [];

    public const LABELS = ['complete' => 'Completed', 'active' => 'In progress', 'pending' => 'Not started', 'error' => 'Failed', 'interrupted' => "Didn't finish"];

    public function __construct(public ?string $status = null, public array $statusLabels = [])
    {
        if ($status !== null && ! in_array($status, ['streaming', 'complete', 'stopped', 'error'], true)) {
            throw new InvalidArgumentException('ChainOfThought status must be streaming, complete, stopped or error.');
        }
    }

    public function jdsChainOfThought(): self { return $this; }

    public function stepTemplate(): HtmlString
    {
        return new HtmlString(view('jds::components.chain-of-thought.step-item', [
            'attributes' => new ComponentAttributeBag(),
            'slot' => new ComponentSlot('<span class="jds-chain-of-thought__step-title" data-slot="chain-of-thought-step-title"></span>'),
            'status' => null, 'displayStatus' => null, 'statusLabel' => '',
            'indicator' => null, 'suppressed' => false,
        ])->render());
    }

    public function step(ComponentAttributeBag $attributes, ComponentSlot $slot, ?string $status, ?ComponentSlot $indicator): HtmlString
    {
        if ($status !== null && ! in_array($status, ['complete', 'active', 'pending', 'error'], true)) {
            throw new InvalidArgumentException('ChainOfThought step status must be complete, active, pending or error.');
        }
        $marker = '<!--jds-cot-'.bin2hex(random_bytes(10)).'-->';
        $this->steps[$marker] = compact('attributes', 'slot', 'status', 'indicator');
        return new HtmlString($marker);
    }

    public function renderSteps(ComponentSlot $slot, string $runStatus): HtmlString
    {
        $replacements = [];
        foreach ($this->steps as $marker => $step) {
            $displayStatus = in_array($runStatus, ['stopped', 'error'], true) && $step['status'] === 'active' ? 'interrupted' : $step['status'];
            $label = $displayStatus ? ($this->statusLabels[$displayStatus] ?? '') ?: self::LABELS[$displayStatus] : '';
            $replacements[$marker] = view('jds::components.chain-of-thought.step-item', $step + [
                'displayStatus' => $displayStatus,
                'statusLabel' => $label,
                'suppressed' => in_array($runStatus, ['stopped', 'error'], true) && $step['status'] === 'pending',
            ])->render();
        }
        return new HtmlString(trim(strtr($slot->toHtml(), $replacements)));
    }

    public function render(): View { return view('jds::components.chain-of-thought.chain-of-thought'); }
}
