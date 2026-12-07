@php
    $code = <<<'CODE'
<?php

return [
    'name' => 'Frame',
    'features' => ['Blade', 'CSS', 'Vanilla JavaScript'],
];
CODE;
@endphp
<div style="display:grid;gap:1rem;width:min(100%,30rem)">
    <x-jds::code-block language="php" theme="github-light" label="PHP · Light">{{ $code }}</x-jds::code-block>
    <x-jds::code-block language="php" theme="github-dark" label="PHP · Dark">{{ $code }}</x-jds::code-block>
</div>
