<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>나만의 레시피 카드 컬렉션</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-orange-50 to-amber-50 min-h-screen">

    {{-- 페이지 제목 --}}
    <header class="py-10">
        <h1 class="text-4xl font-extrabold text-center text-gray-800 tracking-tight">
            나만의 레시피 카드 컬렉션
        </h1>
        <p class="text-center text-gray-500 mt-2">소중한 레시피를 기록하고 관리하세요</p>
    </header>

    {{-- 성공 메시지 표시 --}}
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 mb-6">
            <div class="bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded-r-lg shadow-sm">
                {{ session('success') }}
            </div>
        </div>
    @endif

    {{-- 유효성 검사 에러 표시 --}}
    @if($errors->any())
        <div class="max-w-7xl mx-auto px-4 mb-6">
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-r-lg shadow-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- 메인 콘텐츠: 왼쪽 폼 + 오른쪽 카드 목록 --}}
    <main class="max-w-7xl mx-auto px-4 pb-16">
        <div class="flex flex-col lg:flex-row gap-8">

            {{-- 왼쪽 영역: 레시피 추가 폼 --}}
            <aside class="w-full lg:w-1/3 lg:flex-shrink-0">
                <div class="bg-white rounded-2xl shadow-lg p-6 sticky top-8">
                    <h2 class="text-xl font-bold text-gray-800 mb-5 flex items-center gap-2">
                        <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        레시피 추가
                    </h2>

                    <form action="/recipes" method="POST" class="space-y-4">
                        @csrf

                        {{-- 레시피 제목 --}}
                        <div>
                            <label for="title" class="block text-sm font-semibold text-gray-700 mb-1">제목 <span class="text-red-500">*</span></label>
                            <input type="text" name="title" id="title" value="{{ old('title') }}"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-transparent transition"
                                   placeholder="예: 김치찌개" required>
                        </div>

                        {{-- 재료 --}}
                        <div>
                            <label for="ingredients" class="block text-sm font-semibold text-gray-700 mb-1">재료 <span class="text-red-500">*</span></label>
                            <textarea name="ingredients" id="ingredients" rows="3"
                                      class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-transparent transition"
                                      placeholder="재료를 쉼표로 구분하여 입력하세요" required>{{ old('ingredients') }}</textarea>
                        </div>

                        {{-- 조리법 --}}
                        <div>
                            <label for="instructions" class="block text-sm font-semibold text-gray-700 mb-1">조리법 <span class="text-red-500">*</span></label>
                            <textarea name="instructions" id="instructions" rows="4"
                                      class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-transparent transition"
                                      placeholder="조리 순서를 작성해주세요" required>{{ old('instructions') }}</textarea>
                        </div>

                        {{-- 카테고리 선택 --}}
                        <div>
                            <label for="category" class="block text-sm font-semibold text-gray-700 mb-1">카테고리</label>
                            <select name="category" id="category"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-transparent transition bg-white">
                                <option value="">선택하세요</option>
                                <option value="한식" {{ old('category') == '한식' ? 'selected' : '' }}>한식</option>
                                <option value="양식" {{ old('category') == '양식' ? 'selected' : '' }}>양식</option>
                                <option value="중식" {{ old('category') == '중식' ? 'selected' : '' }}>중식</option>
                                <option value="일식" {{ old('category') == '일식' ? 'selected' : '' }}>일식</option>
                                <option value="기타" {{ old('category') == '기타' ? 'selected' : '' }}>기타</option>
                            </select>
                        </div>

                        {{-- 조리 시간 --}}
                        <div>
                            <label for="cooking_time" class="block text-sm font-semibold text-gray-700 mb-1">조리 시간 (분)</label>
                            <input type="number" name="cooking_time" id="cooking_time" value="{{ old('cooking_time') }}"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-transparent transition"
                                   placeholder="예: 30" min="1">
                        </div>

                        {{-- 제출 버튼 --}}
                        <button type="submit"
                                class="w-full bg-orange-500 text-white py-2.5 px-4 rounded-lg hover:bg-orange-600 active:bg-orange-700 transition font-semibold shadow-md hover:shadow-lg">
                            레시피 추가
                        </button>
                    </form>
                </div>
            </aside>

            {{-- 오른쪽 영역: 레시피 카드 목록 --}}
            <section class="w-full lg:w-2/3">
                <h2 class="text-xl font-bold text-gray-800 mb-5">
                    전체 레시피
                    <span class="text-sm font-normal text-gray-500 ml-1">({{ $recipes->count() }}개)</span>
                </h2>

                @forelse($recipes as $recipe)
                    <div class="bg-white rounded-2xl shadow-md hover:shadow-lg transition-shadow p-6 mb-5 relative">

                        {{-- 삭제 버튼 (카드 우측 상단) --}}
                        <form action="/recipes/{{ $recipe->id }}" method="POST"
                              onsubmit="return confirm('정말 이 레시피를 삭제하시겠습니까?')"
                              class="absolute top-4 right-4">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="text-gray-300 hover:text-red-500 transition" title="삭제">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>

                        {{-- 카드 상단: 제목 --}}
                        <h3 class="text-lg font-bold text-gray-800 pr-8">{{ $recipe->title }}</h3>

                        {{-- 카테고리 배지 및 조리 시간 --}}
                        <div class="flex flex-wrap items-center gap-2 mt-2">
                            @if($recipe->category)
                                @php
                                    // 카테고리별 배지 색상 지정
                                    $categoryColors = [
                                        '한식' => 'bg-red-100 text-red-700',
                                        '양식' => 'bg-blue-100 text-blue-700',
                                        '중식' => 'bg-yellow-100 text-yellow-700',
                                        '일식' => 'bg-purple-100 text-purple-700',
                                        '기타' => 'bg-gray-100 text-gray-700',
                                    ];
                                    $colorClass = $categoryColors[$recipe->category] ?? 'bg-gray-100 text-gray-700';
                                @endphp
                                <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $colorClass }}">
                                    {{ $recipe->category }}
                                </span>
                            @endif

                            @if($recipe->cooking_time)
                                {{-- 조리 시간 아이콘과 함께 표시 --}}
                                <span class="text-xs text-gray-500 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ $recipe->cooking_time }}분
                                </span>
                            @endif
                        </div>

                        {{-- 재료 목록 (쉼표로 구분된 텍스트를 리스트로 변환) --}}
                        <div class="mt-4">
                            <h4 class="text-sm font-semibold text-gray-600 mb-2">재료</h4>
                            <ul class="flex flex-wrap gap-1.5">
                                @foreach(explode(',', $recipe->ingredients) as $ingredient)
                                    <li class="bg-orange-50 text-orange-700 text-xs px-2 py-1 rounded-md">
                                        {{ trim($ingredient) }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        {{-- 조리법 (줄바꿈 유지) --}}
                        <div class="mt-4">
                            <h4 class="text-sm font-semibold text-gray-600 mb-2">조리법</h4>
                            <p class="text-sm text-gray-700 whitespace-pre-line leading-relaxed">{{ $recipe->instructions }}</p>
                        </div>

                        {{-- 등록일 --}}
                        <p class="text-xs text-gray-400 mt-4 pt-3 border-t border-gray-100">
                            {{ $recipe->created_at->format('Y년 m월 d일 H:i') }} 등록
                        </p>
                    </div>
                @empty
                    {{-- 레시피가 없을 때 빈 상태 메시지 --}}
                    <div class="bg-white rounded-2xl shadow-md p-12 text-center">
                        <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        <p class="text-gray-500 text-lg font-medium">아직 등록된 레시피가 없습니다.</p>
                        <p class="text-gray-400 text-sm mt-1">첫 레시피를 추가해보세요!</p>
                    </div>
                @endforelse
            </section>

        </div>
    </main>

</body>
</html>
