@php
    $messages = ['Use at least 3 characters', 'Use only letters and numbers'];
@endphp

<div class="jds-textfield" style="width: min(100%, 16rem);">
    <x-jds::label for="username">Username</x-jds::label>
    <x-jds::input id="username" value="j?" aria-invalid="true" aria-describedby="username-errors" full-width />
    <x-jds::field-error id="username-errors" element-type="div">
        <ul style="margin: 0; padding-inline-start: 1rem;">
            @foreach ($messages as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </x-jds::field-error>
</div>
