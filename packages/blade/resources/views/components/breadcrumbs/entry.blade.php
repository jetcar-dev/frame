@php
    $linkKeys = ['target', 'rel', 'download', 'hreflang', 'ping', 'referrerpolicy', 'type', 'tabindex'];
    $linkAttributes = $attributes->filter(fn ($value, $name) => str_starts_with($name, 'aria-') || in_array($name, $linkKeys, true));
    $itemAttributes = $attributes->except(array_keys($linkAttributes->all()));
    $linkAttributes = $linkAttributes->except('aria-current')->merge(['aria-current' => $current ? 'page' : null]);
@endphp
<li {{ $itemAttributes->class('jds-breadcrumbs__item')->merge(['data-slot' => 'breadcrumbs-item']) }}>
    <x-jds::link :href="$href" :is-disabled="$current || $groupDisabled || $isDisabled"
        :class="trim('jds-breadcrumbs__link '.$linkClass)" :attributes="$linkAttributes">{{ $content }}</x-jds::link>
    @unless ($current)
        @if ($separator !== null)
            <span {{ $separator->attributes->class('jds-breadcrumbs__separator')->merge([
                'data-slot' => 'breadcrumbs-separator', 'aria-hidden' => 'true',
            ]) }}>{{ $separator }}</span>
        @else
            <svg data-slot="breadcrumbs-separator" class="jds-breadcrumbs__separator"
                viewBox="0 0 16 16" fill="none" aria-hidden="true" role="presentation">
                <path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"
                    d="M5.47 2.97a.75.75 0 0 1 1.06 0l4.5 4.5a.75.75 0 0 1 0 1.06l-4.5 4.5a.75.75 0 1 1-1.06-1.06L9.44 8 5.47 4.03a.75.75 0 0 1 0-1.06Z"/>
            </svg>
        @endif
    @endunless
</li>
