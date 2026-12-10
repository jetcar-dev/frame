@aware(['jdsChatSources' => null])
@php($sources = $jdsChatSources())
<div {{ $sources->panelAttributes($attributes->class('jds-chat-sources__content'), $sources->expanded()) }}>
    <div class="jds-chat-sources__content-body">{{ $slot }}</div>
</div>
