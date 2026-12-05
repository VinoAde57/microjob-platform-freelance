<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('skill_assessments', function (Blueprint $table) {
            $table->unsignedTinyInteger('score')->nullable()->change();
            $table->enum('level', ['beginner', 'intermediate', 'advanced'])->nullable()->change();
            $table->timestamp('assessed_at')->nullable()->change();
            $table->dropIndex('skill_assessments_user_id_skill_name_index');
            $table->unique(['user_id', 'skill_name']);
        });
    }

    public function down(): void
    {
        DB::table('skill_assessments')
            ->whereNull('score')
            ->update([
                'score' => 0,
                'level' => 'beginner',
                'assessed_at' => now(),
            ]);

        Schema::table('skill_assessments', function (Blueprint $table) {
            $table->dropUnique('skill_assessments_user_id_skill_name_unique');
            $table->index(['user_id', 'skill_name']);
            $table->unsignedTinyInteger('score')->nullable(false)->change();
            $table->enum('level', ['beginner', 'intermediate', 'advanced'])->nullable(false)->change();
            $table->timestamp('assessed_at')->nullable(false)->useCurrent()->change();
        });
    }
};
