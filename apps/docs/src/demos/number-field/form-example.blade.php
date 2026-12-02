<form id="order-form" style="display: flex; flex-direction: column; gap: 1rem; width: min(100%, 17.5rem);">
    <x-jds::number-field id="order-quantity" name="quantity" min-value="1" max-value="5" is-required>
        <x-jds::label>Order quantity</x-jds::label>
        <x-jds::number-field.group>
            <x-jds::number-field.decrement-button />
            <x-jds::number-field.input style="width: 120px;" />
            <x-jds::number-field.increment-button />
        </x-jds::number-field.group>
        <x-jds::description>Only 3 items available</x-jds::description>
        <x-jds::field-error>Only 3 items left in stock</x-jds::field-error>
    </x-jds::number-field>
    <x-jds::button id="place-order" type="submit" full-width disabled loading-text="Processing...">Place Order</x-jds::button>
    <output id="order-result" hidden></output>
</form>

<script>
    const form = document.getElementById('order-form');
    const input = document.getElementById('order-quantity');
    const field = input.closest('[data-slot="number-field"]');
    const button = document.getElementById('place-order');
    const result = document.getElementById('order-result');

    field.addEventListener('change', () => {
        const outOfStock = field.value > 3;

        input.setAttribute('aria-invalid', String(outOfStock));
        button.disabled = field.value === null || outOfStock;
    });

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        const quantity = Number(new FormData(form).get('quantity'));
        if (button.isPending || quantity < 1 || quantity > 3) return;

        button.isPending = true;
        setTimeout(() => {
            result.textContent = 'Order placed: ' + quantity;
            result.hidden = false;
            field.value = null;
            button.isPending = false;
        }, 1500);
    });
</script>
