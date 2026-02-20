<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penyakits', function (Blueprint $table) {
            $table->enum('tingkat', ['Rendah','Sedang','Tinggi'])
                  ->default('Rendah');
        });
    }

    public function down(): void
    {
        Schema::table('penyakits', function (Blueprint $table) {
            $table->dropColumn('tingkat');
        });
    }
};