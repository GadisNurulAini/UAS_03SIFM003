<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('wisata', 'deskripsi')) {
            Schema::table('wisata', function (Blueprint $table) {
                $table->text('deskripsi')->nullable()->after('jam_operasional');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('wisata', 'deskripsi')) {
            Schema::table('wisata', function (Blueprint $table) {
                $table->dropColumn('deskripsi');
            });
        }
    }
};