@aware(['jdsChatLoaderSize' => null])
@php($size = $jdsChatLoaderSize?->__invoke() ?? 'md')
<div {{ $attributes->class([
    'jds-chat-loader__skeleton-line',
    'jds-chat-loader__skeleton-line--'.$size => $size !== 'md',
])->merge(['data-slot' => 'chat-loader-skeleton-line']) }}></div>
