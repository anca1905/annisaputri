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
        Schema::table('warga', function (Blueprint $table) {
            $table->string('foto_profil')->nullable()->after('agama');
        });

        Schema::table('admin', function (Blueprint $table) {
            $table->string('foto_profil')->nullable()->after('telepon');
        });

        Schema::table('kepala_dinas', function (Blueprint $table) {
            $table->string('foto_profil')->nullable()->after('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('warga', function (Blueprint $table) {
            $table->dropColumn('foto_profil');
        });

        Schema::table('admin', function (Blueprint $table) {
            $table->dropColumn('foto_profil');
        });

        Schema::table('kepala_dinas', function (Blueprint $table) {
            $table->dropColumn('foto_profil');
        });
    }
};
