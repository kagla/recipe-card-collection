<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 마이그레이션 실행 - recipes 테이블 생성
     */
    public function up(): void
    {
        Schema::create('recipes', function (Blueprint $table) {
            $table->id(); // 기본 키
            $table->string('title'); // 레시피 제목
            $table->text('ingredients'); // 재료
            $table->text('instructions'); // 조리법
            $table->string('category')->nullable(); // 카테고리
            $table->integer('cooking_time')->nullable(); // 조리 시간(분)
            $table->timestamps(); // 생성일시, 수정일시
        });
    }

    /**
     * 마이그레이션 롤백 - recipes 테이블 삭제
     */
    public function down(): void
    {
        Schema::dropIfExists('recipes');
    }
};
