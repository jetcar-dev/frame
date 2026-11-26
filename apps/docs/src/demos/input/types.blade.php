<div class="input-types">
    <div class="jds-textfield">
        <x-jds::label for="input-type-email">Email</x-jds::label>
        <x-jds::input id="input-type-email" type="email" placeholder="jane@example.com" />
    </div>
    <div class="jds-textfield">
        <x-jds::label for="input-type-number">Age</x-jds::label>
        <x-jds::input id="input-type-number" type="number" min="0" placeholder="30" />
    </div>
    <div class="jds-textfield">
        <x-jds::label for="input-type-password">Password</x-jds::label>
        <x-jds::input id="input-type-password" type="password" placeholder="••••••••" />
    </div>
</div>

<style>
    .input-types {
        display: grid;
        gap: 1rem;
        width: min(100%, 20rem);
    }

</style>
