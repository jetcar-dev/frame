<?php

namespace Jetcar\Jds\Components\Pagination;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use InvalidArgumentException;

final class Pagination extends Component
{
    public function __construct(
        public string $size = 'md',
        public int $page = 1,
        public ?int $totalPages = null,
        public bool $windowed = false,
        public bool $controlled = false,
    ) {
        if (! in_array($size, ['sm', 'md', 'lg'], true)) {
            throw new InvalidArgumentException("Invalid Frame pagination size: {$size}.");
        }

        if ($totalPages !== null) {
            $this->totalPages = max(1, $totalPages);
            $this->page = max(1, min($page, $this->totalPages));
        }
    }

    public function jdsPagination(): self
    {
        return $this;
    }

    public function showsItem(?int $number, ?string $ellipsis): bool
    {
        if (! $this->windowed || $this->totalPages === null) {
            return true;
        }

        return match ($ellipsis) {
            'start' => $this->page > 3,
            'end' => $this->page < $this->totalPages - 2,
            default => $number === null || $number === 1 || $number === $this->totalPages || abs($number - $this->page) <= 1,
        };
    }

    public function render(): View
    {
        return view('jds::components.pagination.pagination');
    }
}
