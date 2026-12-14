# Frame

Frame은 Laravel 앱에서 사용하는 Blade 컴포넌트 라이브러리입니다.

## Laravel 앱에서 사용하기

Laravel 12 또는 13 앱의 루트에서 설치합니다.

```sh
composer require jetcar/frame
```

Frame은 페이지에 렌더링된 Blade 컴포넌트에 필요한 CSS와 JavaScript를 각각 한 파일로 묶어 `<head>`에 연결합니다. JavaScript가 필요 없는 페이지에는 CSS만 연결합니다.

```blade
<x-jds::button type="submit">저장</x-jds::button>
```

특정 페이지의 자동 자산 연결을 끄려면 해당 Blade 뷰에 `@frameAssets(false)`를 지정합니다. [설치 문서](https://frame.jetcar.co.kr/docs/getting-started/installation)

## Frame 저장소 개발하기

```text
apps/docs/
  content/docs/       한국어 MDX 문서
  src/app/           Next.js 페이지와 검색, 문서 내보내기 경로
  src/components/    문서용 UI를 둘 위치
  src/demos/         문서에서 렌더링하는 Blade 예제
  blade/             Laravel 예제 렌더러
packages/blade/      Blade 컴포넌트와 브라우저 스크립트
packages/styles/     일반 CSS 스타일과 테마
```

문서 개발과 빌드에는 Node.js 22 이상, pnpm, PHP 8.3 이상, Composer가 필요합니다. 저장소 루트에서 실행하세요. Corepack을 사용하면 `package.json`에 지정한 pnpm 버전이 선택됩니다.

```sh
pnpm install --frozen-lockfile
composer install --working-dir=apps/docs/blade
pnpm dev
```

문서는 `http://localhost:3803/docs`에서 열립니다. 프로덕션 빌드는 `pnpm build`로 만들고 `pnpm start`로 실행합니다.
