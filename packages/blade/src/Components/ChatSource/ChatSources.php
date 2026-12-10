<?php

namespace Jetcar\Jds\Components\ChatSource;

use Illuminate\Contracts\View\View;
use Jetcar\Jds\Components\Disclosure\DisclosureSection;

final class ChatSources extends DisclosureSection
{
    public function jdsChatSources(): self
    {
        return $this;
    }

    public function render(): View
    {
        return view('jds::components.chat-source.chat-sources');
    }
}
