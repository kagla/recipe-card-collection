# 나만의 레시피 카드 컬렉션

레시피를 카드 형태로 등록, 조회, 삭제할 수 있는 웹 애플리케이션입니다.

## 기술 스택

- PHP 8.4 / Laravel 12
- SQLite
- Tailwind CSS 4
- Vite 7

## 설치 방법

### 1. 프로젝트 클론

```bash
git clone https://github.com/kagla/recipe-card-collection.git
cd recipe-card-collection
```

### 2. PHP 의존성 설치

```bash
composer install
```

### 3. 환경 설정

```bash
cp .env.example .env
php artisan key:generate
```

### 4. 데이터베이스 설정

SQLite 파일을 생성하고 마이그레이션을 실행합니다.

```bash
touch database/database.sqlite
php artisan migrate
```

### 5. 프론트엔드 빌드

```bash
npm install
npm run build
```

## 실행

```bash
php artisan serve
```

브라우저에서 `http://localhost:8000` 에 접속합니다.

## 주요 기능

- **레시피 등록**: 제목, 재료, 조리법, 카테고리(한식/양식/중식/일식/기타), 조리 시간 입력
- **레시피 목록**: 최신순 카드 레이아웃으로 표시
- **레시피 삭제**: 카드 우측 상단 삭제 버튼

## 프로젝트 구조

```
app/
├── Http/Controllers/RecipeController.php   # CRUD 컨트롤러
├── Models/Recipe.php                       # 레시피 모델
database/
├── migrations/                             # 마이그레이션 파일
resources/
├── views/recipes/index.blade.php           # 메인 페이지 뷰
routes/
├── web.php                                 # 라우트 정의
```
