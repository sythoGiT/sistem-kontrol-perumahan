<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('akun_referensis', function (Blueprint $table) {
            $table->renameColumn('tipe_akun', 'level_akun');
        });
        
        Schema::table('akun_referensis', function (Blueprint $table) {
            $table->renameColumn('tipe_neraca', 'tipe_akun');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('akun_referensis', function (Blueprint $table) {
            $table->renameColumn('tipe_akun', 'tipe_neraca');
        });
        
        Schema::table('akun_referensis', function (Blueprint $table) {
            $table->renameColumn('level_akun', 'tipe_akun');
        });
    }
};
