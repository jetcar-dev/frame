<x-jds::number-field name="amount" default-value="99" min-value="0" locale="en-US" :format-options="['style' => 'currency', 'currency' => 'EUR', 'currencySign' => 'accounting']" style="width: min(100%, 16rem);">
    <x-jds::label>Number field with chevrons</x-jds::label>
    <x-jds::number-field.group class="quantity-chevrons">
        <x-jds::number-field.input style="flex: 1;" />
        <div class="quantity-chevrons__buttons">
            <x-jds::number-field.increment-button>
                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16"><path d="M3.47 9.53a.75.75 0 0 1 0-1.06l4-4a.75.75 0 0 1 1.06 0l4 4a.75.75 0 1 1-1.06 1.06L8 6.06 4.53 9.53a.75.75 0 0 1-1.06 0" fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" /></svg>
            </x-jds::number-field.increment-button>
            <x-jds::number-field.decrement-button>
                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16"><path d="M3.47 6.47a.75.75 0 0 1 1.06 0L8 9.94l3.47-3.47a.75.75 0 1 1 1.06 1.06l-4 4a.75.75 0 0 1-1.06 0l-4-4a.75.75 0 0 1 0-1.06" fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" /></svg>
            </x-jds::number-field.decrement-button>
        </div>
    </x-jds::number-field.group>
</x-jds::number-field>

<style>
    .quantity-chevrons { display: flex; }
    .quantity-chevrons__buttons {
        display: flex;
        flex-direction: column;
        height: 100%;
        border-inline-start: 1px solid color-mix(in oklab, var(--jds-field-placeholder) 15%, transparent);
    }
    .quantity-chevrons__buttons button { width: 1.5rem; height: 50%; border: 0; border-radius: 0; }
</style>
