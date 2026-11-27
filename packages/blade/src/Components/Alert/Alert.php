<?php

namespace Jetcar\Jds\Components\Alert;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use InvalidArgumentException;

final class Alert extends Component
{
    private const STATUSES = ['default', 'accent', 'success', 'warning', 'danger'];

    public function __construct(public string $status = 'default')
    {
        if (! in_array($this->status, self::STATUSES, true)) {
            throw new InvalidArgumentException("Invalid JDS alert status: {$this->status}.");
        }
    }

    public function render(): View
    {
        return view('jds::components.alert.alert');
    }
}
