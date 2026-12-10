<?php

namespace Jetcar\Jds\Components\ChatAttachment;

final class FileKind
{
    public const EXTENSIONS = [
        'image' => ['avif','bmp','gif','heic','jpeg','jpg','png','svg','webp'],
        'video' => ['avi','m4v','mov','mp4','ogv','webm'],
        'audio' => ['aac','flac','m4a','mp3','ogg','wav'],
        'pdf' => ['pdf'],
        'archive' => ['7z','bz2','gz','rar','tar','zip'],
        'spreadsheet' => ['csv','ods','tsv','xls','xlsx'],
        'document' => ['doc','docx','md','odt','pages','ppt','pptx','rtf','txt'],
        'code' => ['css','html','java','js','json','jsx','php','py','rs','sql','ts','tsx','xml','yaml','yml'],
    ];

    public static function infer(string $name, ?string $mimeType, ?string $mediaType): string
    {
        $mime = strtolower(trim(explode(';', $mimeType ?? '', 2)[0]));
        $category = explode('/', $mime, 2)[0];
        if (in_array($mediaType, ['image', 'video', 'audio'], true)) {
            return $mediaType;
        }
        if ($mediaType === 'unknown') {
            return 'file';
        }
        if ($mediaType !== 'document' && in_array($category, ['image', 'video', 'audio'], true)) {
            return $category;
        }
        $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        foreach (self::EXTENSIONS as $kind => $extensions) {
            if (in_array($extension, $extensions, true)) {
                return $mediaType === 'document' && in_array($kind, ['image', 'video', 'audio'], true) ? 'document' : $kind;
            }
        }

        return $mime === 'application/pdf' ? 'pdf' : ($mediaType === 'document' || $category === 'text' ? 'document' : 'file');
    }

    public static function size(?int $size): ?string
    {
        if ($size === null || $size < 0) {
            return null;
        }
        foreach (['B', 'KB', 'MB', 'GB'] as $unit) {
            if ($size < 1024 || $unit === 'GB') {
                $formatted = number_format($size, in_array($unit, ['B', 'KB'], true) ? 0 : 1, '.', '');
                return (str_contains($formatted, '.') ? rtrim(rtrim($formatted, '0'), '.') : $formatted).' '.$unit;
            }
            $size /= 1024;
        }

        return null;
    }
}
