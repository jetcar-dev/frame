<?php

namespace Jetcar\Jds\Components\Kbd;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use InvalidArgumentException;

final class KbdAbbr extends Component
{
    private const KEYS = [
        'command' => ['⌘', 'Command'],
        'shift' => ['⇧', 'Shift'],
        'ctrl' => ['⌃', 'Control'],
        'option' => ['⌥', 'Option'],
        'enter' => ['↵', 'Enter'],
        'delete' => ['⌫', 'Delete'],
        'escape' => ['⎋', 'Escape'],
        'tab' => ['⇥', 'Tab'],
        'capslock' => ['⇪', 'Caps Lock'],
        'up' => ['↑', 'Up'],
        'right' => ['→', 'Right'],
        'down' => ['↓', 'Down'],
        'left' => ['←', 'Left'],
        'pageup' => ['⇞', 'Page Up'],
        'pagedown' => ['⇟', 'Page Down'],
        'home' => ['↖', 'Home'],
        'end' => ['↘', 'End'],
        'help' => ['?', 'Help'],
        'space' => ['␣', 'Space'],
        'fn' => ['Fn', 'Fn'],
        'win' => ['⌘', 'Win'],
        'alt' => ['⌥', 'Alt'],
    ];

    public function __construct(public ?string $keyValue = null)
    {
        if ($this->keyValue !== null && ! isset(self::KEYS[$this->keyValue])) {
            throw new InvalidArgumentException("Invalid JDS kbd key value: {$this->keyValue}.");
        }
    }

    public function definition(): array
    {
        return $this->keyValue === null ? [null, null] : self::KEYS[$this->keyValue];
    }

    public function render(): View
    {
        return view('jds::components.kbd.abbr');
    }
}
