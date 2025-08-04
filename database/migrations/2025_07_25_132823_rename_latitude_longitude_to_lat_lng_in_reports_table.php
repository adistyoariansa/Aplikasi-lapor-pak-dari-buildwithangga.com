<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            // Pastikan kolom latitude dan longitude ada sebelum mencoba merubahnya
            // Anda mungkin perlu menyesuaikan tipe data jika sebelumnya bukan double
            if (Schema::hasColumn('reports', 'latitude')) {
                $table->renameColumn('latitude', 'lat');
            }
            if (Schema::hasColumn('reports', 'longitude')) {
                $table->renameColumn('longitude', 'lng');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            // Mengembalikan nama kolom jika migrasi di-rollback
            if (Schema::hasColumn('reports', 'lat')) {
                $table->renameColumn('lat', 'latitude');
            }
            if (Schema::hasColumn('reports', 'lng')) {
                $table->renameColumn('lng', 'longitude');
            }
        });
    }
};
