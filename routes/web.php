<?php

use App\Http\Controllers\RecipeController;
use Illuminate\Support\Facades\Route;

// 레시피 목록 및 추가 폼 표시
Route::get('/', [RecipeController::class, 'index']);

// 레시피 저장
Route::post('/recipes', [RecipeController::class, 'store']);

// 레시피 삭제
Route::delete('/recipes/{id}', [RecipeController::class, 'destroy']);
