<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    /**
     * 대량 할당이 가능한 속성 목록
     */
    protected $fillable = [
        'title',       // 레시피 제목
        'ingredients', // 재료
        'instructions', // 조리법
        'category',    // 카테고리
        'cooking_time', // 조리 시간(분)
    ];
}
