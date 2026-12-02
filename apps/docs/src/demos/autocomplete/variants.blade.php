<div style="display:flex; flex-direction:column; gap:32px">
    @foreach (['single' => 'Single Select Variants', 'multiple' => 'Multiple Select Variants'] as $mode => $heading)
        <section style="display:flex; flex-direction:column; gap:16px">
            <h3 style="margin:0; font-size:18px; line-height:28px; font-weight:600">{{ $heading }}</h3>
            @foreach (['primary', 'secondary'] as $variant)
                <x-jds::autocomplete style="width:min(100%, 256px)" :variant="$variant" :selection-mode="$mode" :placeholder="$mode === 'single' ? 'Select one' : 'Select multiple'">
                    <x-jds::label>{{ ucfirst($variant) }} variant</x-jds::label>
                    <x-jds::autocomplete.trigger>
                        @if ($mode === 'multiple')
                            <x-jds::autocomplete.value style="white-space:normal">
                            <span class="jds-tag jds-tag--default jds-tag--sm" style="margin-inline-end:4px" data-select-text></span>
                            </x-jds::autocomplete.value>
                        @else
                            <x-jds::autocomplete.value />
                        @endif
                        <x-slot:clear><x-jds::autocomplete.clear-button /></x-slot:clear>
                        <x-jds::autocomplete.indicator />
                    </x-jds::autocomplete.trigger>
                    <x-jds::autocomplete.popover>
                        <x-jds::autocomplete.filter>
                            <x-jds::search-field variant="secondary">
                                <x-jds::search-field.group>
                                    <x-jds::search-field.search-icon />
                                    <x-jds::search-field.input aria-label="Search options" placeholder="Search..." />
                                    <x-jds::search-field.clear-button />
                                </x-jds::search-field.group>
                            </x-jds::search-field>
                            <x-jds::list-box>
                                @foreach (['option1' => 'Option 1', 'option2' => 'Option 2', 'option3' => 'Option 3', 'option4' => 'Option 4'] as $value => $label)
                                    <x-jds::list-box.item :value="$value" :text-value="$label">
                                        <x-jds::label>{{ $label }}</x-jds::label>
                                        <x-jds::list-box.item-indicator />
                                    </x-jds::list-box.item>
                                @endforeach
                            </x-jds::list-box>
                            <x-jds::autocomplete.empty-state>No results found</x-jds::autocomplete.empty-state>
                        </x-jds::autocomplete.filter>
                    </x-jds::autocomplete.popover>
                </x-jds::autocomplete>
            @endforeach
        </section>
    @endforeach
</div>
