<?php

namespace Jetcar\Jds\Components\CodeBlock;

use DomainException;
use Highlight\Highlighter;

final class CodeHighlight
{
    public static function render(string $code, string $language): string
    {
        if (in_array($language, ['', 'plaintext', 'text', 'txt'], true)
            || strlen($code) > 65536
            || ! preg_match('/^[a-z0-9_+.-]+$/D', $language)
            || ! class_exists(Highlighter::class)) {
            return self::escape($code);
        }

        try {
            static $highlighter = null;
            $highlighter ??= new Highlighter;

            // Highlighter escapes source text and emits only formatting spans.
            return $highlighter->highlight($language, $code)->value;
        } catch (DomainException) {
            return self::escape($code);
        }
    }

    private static function escape(string $code): string
    {
        return htmlspecialchars($code, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
