<?php

namespace Jetcar\Jds\Support;

use Illuminate\View\ComponentSlot;

final class SlotContent
{
    public static function isPlainText(ComponentSlot $slot): bool
    {
        $content = $slot->toHtml();

        return $slot->hasActualContent() && strip_tags($content) === $content;
    }
}
