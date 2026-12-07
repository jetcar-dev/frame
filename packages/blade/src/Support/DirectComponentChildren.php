<?php

namespace Jetcar\Jds\Support;

use DOMDocument;
use DOMElement;

final class DirectComponentChildren
{
    /** @return array<string, true> */
    public static function markers(string $html, string $tag, string $attribute): array
    {
        // Blade context also reaches components inside ordinary HTML wrappers.
        $document = new DOMDocument('1.0', 'UTF-8');
        $document->loadHTML(
            '<meta charset="utf-8"><div id="jds-component-slot">'.$html.'</div>',
            LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING,
        );

        $direct = [];
        foreach ($document->getElementById('jds-component-slot')?->childNodes ?? [] as $child) {
            if ($child instanceof DOMElement && $child->tagName === $tag && $child->hasAttribute($attribute)) {
                $direct[$child->getAttribute($attribute)] = true;
            }
        }

        return $direct;
    }
}
