<?php

namespace Jetcar\Jds\Components\PromptInput;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use InvalidArgumentException;

final class PromptInput extends Component
{
    public readonly string $maximumHeight;

    public function __construct(
        public string $value = '',
        public string $status = 'ready',
        public string $size = 'md',
        public string $variant = 'primary',
        public string $layout = 'stacked',
        public string $name = 'prompt',
        public string $placeholder = '무엇이 궁금하신가요?',
        public bool $isDisabled = false,
        public bool $lockInputOnRun = true,
        public bool $allowSubmitWhileRunning = false,
        public bool $stoppable = true,
        string|int|float $maxHeight = 240,
    ) {
        foreach ([
            'status' => ['ready', 'submitted', 'streaming', 'error'],
            'size' => ['sm', 'md', 'lg'],
            'variant' => ['primary', 'secondary'],
            'layout' => ['stacked', 'compact', 'inline'],
        ] as $prop => $choices) {
            if (! in_array($this->{$prop}, $choices, true)) {
                throw new InvalidArgumentException("Invalid JDS prompt input {$prop}: {$this->{$prop}}.");
            }
        }

        $this->maximumHeight = is_numeric($maxHeight) ? max(0, (float) $maxHeight).'px' : $maxHeight;
    }

    public function running(): bool
    {
        return in_array($this->status, ['submitted', 'streaming'], true);
    }

    public function jdsPromptInput(): self
    {
        return $this;
    }

    public function render(): View
    {
        return view('jds::components.prompt-input.prompt-input');
    }
}
