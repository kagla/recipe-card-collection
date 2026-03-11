<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    /**
     * 레시피 목록 조회 - 모든 레시피를 최신순으로 가져와 뷰에 전달
     */
    public function index()
    {
        $recipes = Recipe::latest()->get();

        return view('recipes.index', compact('recipes'));
    }

    /**
     * 새 레시피 저장 - 유효성 검사 후 데이터베이스에 저장
     */
    public function store(Request $request)
    {
        // 유효성 검사 - title, ingredients, instructions는 필수
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'ingredients' => 'required|string',
            'instructions' => 'required|string',
            'category' => 'nullable|string|max:255',
            'cooking_time' => 'nullable|integer|min:1',
        ]);

        // 레시피 생성
        Recipe::create($validated);

        // 성공 메시지와 함께 목록 페이지로 리다이렉트
        return redirect('/')->with('success', '레시피가 성공적으로 추가되었습니다!');
    }

    /**
     * 레시피 삭제 - 지정된 레시피를 삭제 후 리다이렉트
     */
    public function destroy(string $id)
    {
        $recipe = Recipe::findOrFail($id);
        $recipe->delete();

        return redirect('/')->with('success', '레시피가 삭제되었습니다.');
    }
}
