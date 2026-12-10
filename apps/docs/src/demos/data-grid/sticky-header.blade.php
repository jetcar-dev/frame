@php

    $money = fn ($key) => fn ($row) => new \Illuminate\Support\HtmlString('<span class="demo-payment-money">$'.number_format($row[$key], 2).'</span>');
    $columns = [
        ['id' => 'customer', 'header' => 'Customer', 'width' => 240, 'minWidth' => 140, 'isRowHeader' => true, 'allowsSorting' => true,
            'cell' => fn ($row) => new \Illuminate\Support\HtmlString('<span class="demo-payment-customer">'.e($row['customer']).'<small>'.e($row['email']).'</small></span>')],
        ['id' => 'receipt', 'header' => 'Transaction ID', 'width' => 130,
            'cell' => fn ($row) => new \Illuminate\Support\HtmlString('<code class="demo-payment-id">'.e($row['receipt']).'</code>')],
        ['id' => 'status', 'header' => 'Status', 'width' => 120, 'allowsSorting' => true,
            'cell' => fn ($row) => new \Illuminate\Support\HtmlString(\Illuminate\View\Compilers\BladeCompiler::render(
                '<x-jds::chip :color="$color" size="sm" variant="soft">
                    <svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true"><circle cx="8" cy="8" r="6"/><path d="{{ $shape }}"/></svg>
                    {{ $status }}
                </x-jds::chip>',
                ['status' => $row['status'], 'color' => ['Succeeded' => 'success', 'Processing' => 'warning', 'Refunded' => 'default', 'Failed' => 'danger'][$row['status']],
                    'shape' => ['Succeeded' => 'm5 8 2 2 4-4', 'Processing' => 'M8 5v3l2 1', 'Refunded' => 'M5 8h6', 'Failed' => 'm6 6 4 4m0-4-4 4'][$row['status']]]
            ))],
        ['id' => 'amount', 'header' => 'Amount', 'width' => 110, 'align' => 'end', 'allowsSorting' => true, 'cell' => $money('amount')],
        ['id' => 'fee', 'header' => 'Fee', 'width' => 90, 'align' => 'end', 'allowsSorting' => true, 'cellClass' => 'demo-payment-muted', 'cell' => $money('fee')],
        ['id' => 'net', 'header' => 'Net', 'width' => 110, 'align' => 'end', 'allowsSorting' => true, 'cell' => $money('net')],
        ['id' => 'method', 'header' => 'Payment Method', 'width' => 170],
        ['id' => 'region', 'header' => 'Region', 'width' => 130, 'allowsSorting' => true],
        ['id' => 'description', 'header' => 'Description', 'width' => 240, 'minWidth' => 130],
        ['id' => 'date', 'header' => 'Date', 'width' => 120, 'allowsSorting' => true, 'cell' => fn ($row) => date('M j, Y', strtotime($row['date']))],
        ['id' => 'actions', 'header' => new \Illuminate\Support\HtmlString('<span class="jds-data-grid__status">작업</span>'), 'width' => 75, 'align' => 'end',
            'cell' => fn ($row) => new \Illuminate\Support\HtmlString(\Illuminate\View\Compilers\BladeCompiler::render('
                <x-jds::dropdown>
                    <x-jds::button variant="ghost" size="sm" is-icon-only aria-label="{{ $customer }} payment menu">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M3 8h.01M8 8h.01M13 8h.01"/></svg>
                    </x-jds::button>
                    <x-jds::dropdown.popover>
                        <x-jds::dropdown.menu aria-label="Payment actions" data-copy-payment="{{ $receipt }}">
                            <x-jds::dropdown.item :id="$receipt">Copy transaction ID</x-jds::dropdown.item>
                        </x-jds::dropdown.menu>
                    </x-jds::dropdown.popover>
                </x-jds::dropdown>', $row))],
    ];
    $columns = array_map(fn ($column) => $column + ['allowsResizing' => $column['id'] !== 'actions', 'minWidth' => 65], $columns);
    $rows = array_map(static function ($entry) {
        [$id, $customer, $receipt, $status, $amount, $fee, $method, $region, $description, $date] = $entry;
        $email = strtolower(strtok($customer, ' ')).'@example.com';
        $net = $amount - $fee;
        return compact('id', 'customer', 'email', 'receipt', 'status', 'amount', 'fee', 'net', 'method', 'region', 'description', 'date');
    }, [
        [1, 'Emma Wilson', 'pay_1N3xDR', 'Succeeded', 2450, 73.50, 'Visa •••• 4242', 'North America', 'Annual subscription — Enterprise plan', '2025-12-07'],
        [2, 'Isabella Nguyen', 'pay_1N3x9M', 'Succeeded', 299, 8.97, 'Visa •••• 1234', 'Asia Pacific', 'Quarterly subscription — Team plan', '2025-12-03'],
        [3, 'Jackson Lee', 'pay_1N3x8L', 'Processing', 39, 1.43, 'Mastercard •••• 5555', 'North America', 'Monthly add-on — Extra seats', '2025-12-02'],
        [4, 'Liam Johnson', 'pay_1N3xCQ', 'Refunded', 150, 4.50, 'Mastercard •••• 6789', 'Europe', 'Monthly subscription — Pro plan', '2025-12-06'],
        [5, 'Olivia Martin', 'pay_1N3x7K', 'Succeeded', 1999, 59.97, 'Visa •••• 4242', 'North America', 'Annual subscription — Pro plan', '2025-12-01'],
        [6, 'Sofia Davis', 'pay_1N3xBP', 'Succeeded', 450, 13.50, 'Visa •••• 9012', 'Europe', 'One-time purchase — Enterprise setup', '2025-12-05'],
        [7, 'William Kim', 'pay_1N3xAN', 'Failed', 99, 3.17, 'Amex •••• 3782', 'Asia Pacific', 'Monthly subscription — Starter plan', '2025-12-04'],
    ]);
@endphp

<style>
    .demo-payment-grid { max-width:64rem; --jds-data-grid-scroll-height:20rem; }
    .demo-payment-grid [data-slot="table-cell"] { height:4rem; white-space:nowrap; }
    .demo-payment-customer { display:flex; flex-direction:column; font-weight:500; }
    .demo-payment-customer small,.demo-payment-id { color:var(--jds-muted); font-size:.75rem; font-weight:400; line-height:1rem; }
    .demo-payment-id { font-family:var(--jds-font-mono, monospace); }
    .demo-payment-money { font-weight:500; font-variant-numeric:tabular-nums; }
    .demo-payment-muted .demo-payment-money { color:var(--jds-muted); font-weight:400; }
</style>

<x-jds::data-grid id="payments" :columns="$columns" :rows="$rows" aria-label="결제 내역"
    root-class="demo-payment-grid" selection-mode="multiple" show-selection-checkboxes
    sort-column="customer" allows-column-resize sticky-header style="min-width: 1575px;" />

<script>
    document.querySelectorAll('[data-copy-payment]').forEach(menu => {
        menu.addEventListener('action', async () => {
            await navigator.clipboard.writeText(menu.dataset.copyPayment);
        });
    });
</script>





