@props(['maxVisible' => null, 'defaultShowAll' => false, 'showAll' => null, 'showMoreLabel' => null, 'showLessLabel' => 'Show less'])
@php($limit = is_numeric($maxVisible) && is_finite((float) $maxVisible) ? max(0, floor((float) $maxVisible)) : null)
<div {{ $attributes->class('jds-chat-sources__list')->merge([
    'data-slot' => 'chat-sources-list',
    'data-max-visible' => $limit,
    'data-show-all' => ($showAll ?? $defaultShowAll) ? 'true' : null,
    'data-show-all-controlled' => $showAll !== null ? 'true' : null,
    'data-show-more-label' => $showMoreLabel,
    'data-show-less-label' => $showLessLabel,
]) }}>
    {{ $slot }}
    @if ($limit !== null)
        <button type="button" class="jds-chat-sources__toggle" data-slot="chat-sources-toggle" hidden aria-expanded="false">
            <span data-chat-sources-toggle-label></span>
            <span data-chat-sources-toggle-description class="jds-chat-sources__toggle-hidden-text"></span>
        </button>
    @endif
</div>
