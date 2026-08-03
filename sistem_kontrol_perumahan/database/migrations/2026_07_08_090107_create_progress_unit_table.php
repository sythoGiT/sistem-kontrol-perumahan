<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Membuat tabel progress_unit dengan semua kolom dalam kondisi final
     * (termasuk kolom yang sebelumnya ditambahkan via migration terpisah).
     */
    public function up(): void
    {
        Schema::create('progress_unit', function (Blueprint $table) {
            $table->id();

            // Relasi ke unit
            $table->foreignId('unit_id')
                  ->constrained('units')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();

            // Progress dalam persentase (0–100), sudah integer final
            $table->unsignedTinyInteger('progress_percent')->default(0);

            // Tanggal update progress
            $table->date('tanggal_update')->nullable();

            // Status progress (e.g. 'Berjalan', 'Selesai')
            $table->string('status')->nullable();

            // Info material (ditambahkan via migration 2026_07_14, digabung di sini)
            $table->string('status_material')->nullable();
            $table->json('detail_material')->nullable();

            // Relasi ke user yang mengupdate
            $table->foreignId('updated_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('progress_unit');
    }
};