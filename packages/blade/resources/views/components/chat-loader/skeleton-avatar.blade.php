@aware(['jdsChatLoaderSize' => null])
@php($size = $jdsChatLoaderSize?->__invoke() ?? 'md')
<div {{ $attributes->class([
    'jds-chat-loader__skeleton-avatar',
    'jds-chat-loader__skeleton-avatar--'.$size => $size !== 'md',
])->merge(['data-slot' => 'chat-loader-skeleton-avatar']) }}></div>
