<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->morphs('reviewable'); // reviewable_id + reviewable_type + índice
            $table->tinyInteger('rating')->unsigned()->nullable(); // 1-5, opcional
            $table->text('comment')->nullable();
            $table->string('status')->default('approved'); // approved, pending, rejected
            $table->timestamps();

            // Un usuario solo puede dejar una reseña por entidad
            $table->unique(['user_id', 'reviewable_id', 'reviewable_type'], 'unique_user_reviewable');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};