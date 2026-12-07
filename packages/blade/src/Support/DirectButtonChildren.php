<?php

namespace Jetcar\Jds\Support;

final class DirectButtonChildren
{
    /** @return array<string, true> */
    public static function markers(string $html, string $attribute): array
    {
        return DirectComponentChildren::markers($html, 'button', $attribute);
    }
}
