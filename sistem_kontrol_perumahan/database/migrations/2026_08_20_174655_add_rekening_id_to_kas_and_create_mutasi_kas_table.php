<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Models\AkunReferensi;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Pastikan ada minimal 1 Kas Utama
        $kasUtama = DB::table('akun_referensis')->where('tipe_akun', 'kas_dan_setara_kas')->first();
        if (!$kasUtama) {
            $kasUtamaId = DB::table('akun_referensis')->insertGetId([
                'kode_akun' => '1000',
                'nama_akun' => 'Kas Utama',
                'kategori' => 'HPP',
                'level_akun' => 'induk',
                'tipe_akun' => 'kas_dan_setara_kas',
                'jenis' => 'keluar', // aset
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $kasUtamaId = $kasUtama->id;
        }

        // 2. Tambah rekening_id ke kas_masuks
        Schema::table('kas_masuks', function (Blueprint $table) {
            $table->foreignId('rekening_id')->nullable()->constrained('akun_referensis')->nullOnDelete();
        });
        DB::table('kas_masuks')->update(['rekening_id' => $kasUtamaId]);
        Schema::table('kas_masuks', function (Blueprint $table) {
            $table->foreignId('rekening_id')->nullable(false)->change();
        });

        // 3. Tambah rekening_id ke kas_keluars
        Schema::table('kas_keluars', function (Blueprint $table) {
            $table->foreignId('rekening_id')->nullable()->constrained('akun_referensis')->nullOnDelete();
        });
        DB::table('kas_keluars')->update(['rekening_id' => $kasUtamaId]);
        Schema::table('kas_keluars', function (Blueprint $table) {
            $table->foreignId('rekening_id')->nullable(false)->change();
        });

        // 4. Buat tabel mutasi_kas
        Schema::create('mutasi_kas', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->foreignId('rekening_asal_id')->constrained('akun_referensis');
            $table->foreignId('rekening_tujuan_id')->constrained('akun_referensis');
            $table->decimal('nominal', 15, 2);
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mutasi_kas');

        Schema::table('kas_keluars', function (Blueprint $table) {
            $table->dropForeign(['rekening_id']);
            $table->dropColumn('rekening_id');
        });

        Schema::table('kas_masuks', function (Blueprint $table) {
            $table->dropForeign(['rekening_id']);
            $table->dropColumn('rekening_id');
        });
    }
};
