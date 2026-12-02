@aware(['jdsSelect' => null, 'jdsListBox' => null])
<div {{ $options(($jdsSelect ?? $jdsListBox)?->__invoke(), $slot) }}>{{ $slot }}</div>
