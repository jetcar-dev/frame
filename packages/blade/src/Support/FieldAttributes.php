<?php

namespace Jetcar\Jds\Support;

final class FieldAttributes
{
    private const ARIA_STATES = [
        'aria-busy',
        'aria-disabled',
        'aria-expanded',
        'aria-haspopup',
        'aria-hidden',
        'aria-invalid',
        'aria-readonly',
        'aria-required',
    ];

    public static function normalizeAriaStates(array $attributes): array
    {
        foreach (self::ARIA_STATES as $name) {
            $state = $attributes[$name] ?? null;

            if (is_bool($state)) {
                $attributes[$name] = $state ? 'true' : 'false';
            }
        }

        return $attributes;
    }

    public static function idReferences(?string ...$values): ?string
    {
        $ids = preg_split('/\s+/', trim(implode(' ', $values)), flags: PREG_SPLIT_NO_EMPTY);

        return $ids === [] ? null : implode(' ', array_unique($ids));
    }

    public static function replaceDescriptionReference(string $html, string $marker, ?string $ids): string
    {
        return preg_replace_callback('/ aria-describedby="([^"]*'.preg_quote($marker, '/').'[^"]*)"/', function (array $match) use ($marker, $ids) {
            $references = self::idReferences(str_replace($marker, $ids ?? '', $match[1]));

            return $references === null ? '' : ' aria-describedby="'.$references.'"';
        }, $html);
    }
}
