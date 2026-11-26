<div class="jds-textfield" style="width: min(100%, 16rem);">
    <x-jds::label for="handle">Handle</x-jds::label>
    <x-jds::input id="handle" value="jr" placeholder="min. 3 characters" aria-invalid="true" aria-describedby="handle-error" full-width />
    <x-jds::field-error id="handle-error" class="handle-error">Handle must be at least 3 characters</x-jds::field-error>
</div>

<style>
    .handle-error { font-weight: 500; }
</style>
