<div class="loader-gallery">
    @foreach ([
        'ring' => '로딩 중', 'classic' => '불러오는 중', 'dots' => '준비 중', 'pulse' => '연결 중',
        'scan' => '파일 읽는 중', 'grid' => '단계 실행 중', 'shuffle' => '정리 중', 'wave' => '듣는 중',
        'sparkle' => '생각 중', 'atom' => '추론 중', 'morph' => '계획 초안 작성 중', 'helix' => '계획 중',
        'twist' => '문제 푸는 중', 'infinity' => '여러 가능성을 탐색하는 중',
    ] as $variant => $status)
        <div>
            <x-jds::loader :$variant size="lg" :aria-label="$status" />
            <code>{{ $variant }}</code>
        </div>
    @endforeach
</div>
<style>
    .loader-gallery { display:grid; grid-template-columns:repeat(7,minmax(0,1fr)); gap:1.5rem .75rem; width:min(100%,32.5rem); }
    .loader-gallery > div { display:grid; justify-items:center; gap:.5rem; }
    .loader-gallery code { color:var(--jds-muted); font: .75rem/1.25 monospace; }
    @media (width < 30rem) { .loader-gallery { grid-template-columns:repeat(4,minmax(0,1fr)); } }
</style>
