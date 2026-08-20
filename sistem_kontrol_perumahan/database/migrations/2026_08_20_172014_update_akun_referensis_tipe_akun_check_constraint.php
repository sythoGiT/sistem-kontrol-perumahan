<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Drop old constraint (could be tipe_neraca_check or tipe_akun_check depending on how it was created)
        DB::statement('ALTER TABLE akun_referensis DROP CONSTRAINT IF EXISTS akun_referensis_tipe_neraca_check');
        DB::statement('ALTER TABLE akun_referensis DROP CONSTRAINT IF EXISTS akun_referensis_tipe_akun_check');

        // Update data
        DB::table('akun_referensis')->where('tipe_akun', 'beban')->update(['tipe_akun' => 'beban_operasional']);
        DB::table('akun_referensis')->where('tipe_akun', 'pembelian_aset')->update(['tipe_akun' => 'asset_tetap']);
        DB::table('akun_referensis')->where('tipe_akun', 'liabilitas')->update(['tipe_akun' => 'utang_usaha']);

        // Add new constraint
        DB::statement("
            ALTER TABLE akun_referensis ADD CONSTRAINT akun_referensis_tipe_akun_check 
            CHECK (tipe_akun IN (
                'kas_dan_setara_kas', 
                'piutang_usaha', 
                'piutang_karyawan', 
                'persediaan', 
                'asset_lancar', 
                'asset_tetap', 
                'utang_usaha', 
                'utang_karyawan', 
                'modal', 
                'pendapatan', 
                'beban_operasional', 
                'beban_non_operasional'
            ))
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('ALTER TABLE akun_referensis DROP CONSTRAINT IF EXISTS akun_referensis_tipe_akun_check');

        DB::table('akun_referensis')->where('tipe_akun', 'beban_operasional')->update(['tipe_akun' => 'beban']);
        DB::table('akun_referensis')->where('tipe_akun', 'asset_tetap')->update(['tipe_akun' => 'pembelian_aset']);
        DB::table('akun_referensis')->where('tipe_akun', 'utang_usaha')->update(['tipe_akun' => 'liabilitas']);

        DB::statement("
            ALTER TABLE akun_referensis ADD CONSTRAINT akun_referensis_tipe_akun_check 
            CHECK (tipe_akun IN ('modal', 'pendapatan', 'beban', 'pembelian_aset', 'liabilitas'))
        ");
    }
};
