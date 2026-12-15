<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contracts', function (Blueprint $table) {
            if (! Schema::hasColumn('contracts', 'deliverable_file_path')) {
                $table->string('deliverable_file_path')->nullable();
            }
            if (! Schema::hasColumn('contracts', 'deliverable_file_name')) {
                $table->string('deliverable_file_name')->nullable();
            }
            if (! Schema::hasColumn('contracts', 'deliverable_url')) {
                $table->string('deliverable_url')->nullable();
            }
            if (! Schema::hasColumn('contracts', 'deliverable_notes')) {
                $table->text('deliverable_notes')->nullable();
            }
            if (! Schema::hasColumn('contracts', 'submitted_at')) {
                $table->timestamp('submitted_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->dropColumn([
                'deliverable_file_path',
                'deliverable_file_name',
                'deliverable_url',
                'deliverable_notes',
                'submitted_at',
            ]);
        });
    }
};