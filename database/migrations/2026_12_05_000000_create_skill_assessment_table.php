<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skill_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('skill_name');
            $table->unsignedTinyInteger('score');
            $table->enum('level', ['beginner', 'intermediate', 'advanced']);
            $table->timestamp('assessed_at')->useCurrent();
            $table->timestamps();

            $table->index(['user_id', 'skill_name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skill_assessments');
    }
};
