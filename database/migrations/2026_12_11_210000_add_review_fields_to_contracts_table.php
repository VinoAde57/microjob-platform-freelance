<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contracts', function (Blueprint $table) {
            if (! Schema::hasColumn('contracts', 'review_status')) {
                // Nilai yang dipakai: pending_review, approved, revision_requested
                $table->string('review_status')->nullable();
            }
            if (! Schema::hasColumn('contracts', 'revision_notes')) {
                $table->text('revision_notes')->nullable();
            }
            if (! Schema::hasColumn('contracts', 'reviewed_at')) {
                $table->timestamp('reviewed_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->dropColumn([
                'review_status',
                'revision_notes',
                'reviewed_at',
            ]);
        });
    }
};