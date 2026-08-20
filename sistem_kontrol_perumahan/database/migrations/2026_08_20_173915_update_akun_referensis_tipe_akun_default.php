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
        DB::statement("ALTER TABLE akun_referensis ALTER COLUMN tipe_akun SET DEFAULT 'beban_operasional'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE akun_referensis ALTER COLUMN tipe_akun SET DEFAULT 'beban'");
    }
};
