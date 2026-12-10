<div style="display: grid; justify-content: start; gap: 12px; font-size: 1.5rem; font-weight: 600; line-height: 2rem;">
    <x-jds::number-value :value="228441"><x-slot:suffix>매출</x-slot:suffix></x-jds::number-value>
    <x-jds::number-value :value="1234000" notation="compact"><x-slot:suffix>명</x-slot:suffix></x-jds::number-value>
    <x-jds::number-value :value="99.99" format="currency" currency="USD"><x-slot:suffix>/월</x-slot:suffix></x-jds::number-value>
</div>
