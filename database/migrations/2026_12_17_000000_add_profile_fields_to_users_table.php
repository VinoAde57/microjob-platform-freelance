<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'avatar_path')) {
                $table->string('avatar_path')->nullable()->after('phone');
            }
            if (! Schema::hasColumn('users', 'bio')) {
                $table->text('bio')->nullable()->after('avatar_path');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {$columns = [];
            if (Schema::hasColumn('users', 'avatar_path')) {
                $columns[] = 'avatar_path';
            }
            if (Schema::hasColumn('users', 'bio')) {
                $columns[] = 'bio';
            }
            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
