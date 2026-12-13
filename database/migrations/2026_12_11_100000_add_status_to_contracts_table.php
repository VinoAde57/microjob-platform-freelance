<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contracts', function (Blueprint $table) {
            if (! Schema::hasColumn('contracts', 'status')) {
                $table->string('status', 20)->default('active')->after('deadline');
            }
            if (! Schema::hasColumn('contracts', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('contracts', function (Blueprint $table) {
            $columns = array_values(array_filter([
                Schema::hasColumn('contracts', 'status') ? 'status' : null,
                Schema::hasColumn('contracts', 'completed_at') ? 'completed_at' : null,
            ]));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
