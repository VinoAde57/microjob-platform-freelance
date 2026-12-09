<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('worker_skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 50);
            $table->string('skill_key', 50);
            $table->timestamps();

            $table->unique(['user_id', 'skill_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('worker_skills');
    }
};
