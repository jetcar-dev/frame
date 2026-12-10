@props(['approveLabel' => '승인', 'rejectLabel' => '거절'])

<div {{ $attributes->class('jds-chat-tool__approval')->merge(['data-slot' => 'chat-tool-approval']) }}>
    @if ($slot->hasActualContent())
        {{ $slot }}
    @else
        <div class="jds-chat-tool__approval-actions" data-slot="chat-tool-approval-actions">
            <x-jds::button type="button" value="reject" size="sm" variant="secondary" data-slot="chat-tool-reject">{{ $rejectLabel }}</x-jds::button>
            <x-jds::button type="button" value="approve" size="sm" data-slot="chat-tool-approve">{{ $approveLabel }}</x-jds::button>
        </div>
    @endif
</div>
