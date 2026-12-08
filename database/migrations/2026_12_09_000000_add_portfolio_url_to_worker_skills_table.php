<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('worker_skills', function (Blueprint $table) {
            $table->string('portfolio_url', 2048)->nullable()->after('skill_key');
        });
    }

    public function down(): void
    {
        Schema::table('worker_skills', function (Blueprint $table) {
            $table->dropColumn('portfolio_url');
        });
    }
};
