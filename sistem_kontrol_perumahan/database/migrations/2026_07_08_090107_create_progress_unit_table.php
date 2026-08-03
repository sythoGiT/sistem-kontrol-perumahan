<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
       DB::table('progress_unit')->update([
            'progress_percent' => DB::raw('ROUND(progress_percent)'),
        ]);
 
        Schema::table('progress_unit', function (Blueprint $table) {
            $table->unsignedTinyInteger('progress_percent')->change();
        });
    }
     
    public function down(): void
    {
        Schema::table('progress_unit', function (Blueprint $table) {
            $table->decimal('progress_percent', 5, 2)->change();
        });
            }
};