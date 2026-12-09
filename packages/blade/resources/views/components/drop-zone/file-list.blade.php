@aware(['jdsDropZone' => null])
@props(['progressLabel' => 'percent', 'showProgress' => true, 'newFiles' => 'first'])
@php
    if (! in_array($progressLabel, ['percent', 'status', 'none'], true)) throw new \InvalidArgumentException('Invalid Drop Zone progress label.');
    if (! in_array($newFiles, ['first', 'last'], true)) throw new \InvalidArgumentException('Invalid Drop Zone file order.');
    if ($jdsDropZone) $jdsDropZone->__invoke()->hasFileList = true;
@endphp
<div {{ $attributes->class('jds-drop-zone__file-list')->merge(['data-slot' => 'drop-zone-file-list', 'data-progress-label' => $progressLabel, 'data-show-progress' => $showProgress ? 'true' : 'false', 'data-new-files' => $newFiles]) }}>{{ $slot }}</div>
