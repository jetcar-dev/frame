<div class="loader-labels">
    @foreach ([
        'classic' => '결과를 불러오는 중', 'scan' => 'report.pdf 읽는 중',
        'grid' => '5단계 중 3단계 실행 중', 'shuffle' => '메모 정리 중',
        'wave' => '음성을 듣는 중', 'sparkle' => '아이디어를 모으는 중',
        'atom' => '선택지 검토 중', 'morph' => '계획 초안 작성 중',
        'helix' => '다음 단계 계획 중', 'twist' => '수식 계산 중',
    ] as $variant => $label)
        <x-jds::loader :$variant :$label size="sm" />
    @endforeach
</div>
<style>.loader-labels { display:grid; grid-template-columns:repeat(auto-fit,minmax(11rem,1fr)); gap:1rem; width:min(100%,30rem); }</style>
