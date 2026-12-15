<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();

            // Satu lamaran yang diterima menghasilkan tepat satu kontrak.
            // Kontrak adalah catatan kesepakatan, jadi semua relasi memakai restrictOnDelete
            // agar kontrak tidak ikut terhapus diam-diam saat lowongan/lamaran/user dihapus.
            $table->foreignId('application_id')->unique()->constrained()->restrictOnDelete();
            $table->foreignId('job_listing_id')->constrained('job_listings')->restrictOnDelete();
            $table->foreignId('owner_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('worker_id')->constrained('users')->restrictOnDelete();

            // Snapshot kesepakatan: budget lowongan bisa berubah setelah kontrak dibuat.
            $table->decimal('amount', 15, 2);
            $table->date('deadline');

            // Alur status mengikuti DESIGN.md §8.6.
            $table->enum('status', [
                'active',
                'submitted',
                'revision_requested',
                'approved',
                'awaiting_payment',
                'paid',
            ])->default('active');

            // Hasil pekerjaan dan revisi.
            $table->unsignedTinyInteger('revision_count')->default(0);
            $table->text('submission_note')->nullable();
            $table->string('submission_url', 2048)->nullable();
            $table->text('revision_note')->nullable();

            // Jejak waktu per tahap.
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('paid_at')->nullable();

            $table->timestamps();

            $table->index(['owner_id', 'status']);
            $table->index(['worker_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};