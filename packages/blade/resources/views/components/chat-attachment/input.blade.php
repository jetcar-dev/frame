@props(['name' => null, 'accept' => null, 'multiple' => true, 'disabled' => false, 'label' => 'Attach file', 'removeLabel' => 'Remove attachment'])
<div {{ $attributes->class('jds-chat-attachment-input')->merge([
    'data-slot' => 'chat-attachment-input',
    'data-formats' => json_encode(\Jetcar\Jds\Components\ChatAttachment\FileKind::EXTENSIONS, JSON_THROW_ON_ERROR),
]) }}>
    <input type="file" data-chat-attachment-file hidden aria-label="{{ $label }}" @if($name) name="{{ $name }}" @endif
        @if($accept) accept="{{ $accept }}" @endif @if($multiple) multiple @endif @if($disabled) disabled @endif>
    <template data-chat-attachment-item-template><x-jds::chat-attachment removable :remove-label="$removeLabel" /></template>
    <template data-chat-attachment-icon-template>
        @foreach (['file', ...array_keys(\Jetcar\Jds\Components\ChatAttachment\FileKind::EXTENSIONS)] as $kind)
            <x-jds::chat-attachment.icon :kind="$kind" :data-file-kind="$kind" />
        @endforeach
    </template>
    {{ $slot }}
</div>
