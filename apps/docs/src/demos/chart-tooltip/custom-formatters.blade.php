<div style="width:min(100%,28rem); margin-inline:auto;">
    <x-jds::line-chart aria-label="Monthly revenue and expenses" height="220"
        :data="[
            ['label'=>'January','revenue'=>12400,'expenses'=>8200],
            ['label'=>'February','revenue'=>16100,'expenses'=>9600],
            ['label'=>'March','revenue'=>14800,'expenses'=>11200],
            ['label'=>'April','revenue'=>19300,'expenses'=>10500],
        ]"
        :series="[['dataKey'=>'revenue','label'=>'Revenue'], ['dataKey'=>'expenses','label'=>'Expenses']]"
    >
        <x-slot:tooltip><x-jds::chart-tooltip value-prefix="$" locale="en-US" :maximum-fraction-digits="0" /></x-slot:tooltip>
    </x-jds::line-chart>
</div>
