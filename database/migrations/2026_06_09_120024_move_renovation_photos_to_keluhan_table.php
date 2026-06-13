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
        Schema::table('unit_rumah', function (Blueprint $table) {
            $table->dropColumn(['foto_sebelum_renovasi', 'foto_sesudah_renovasi']);
        });

        Schema::table('keluhan', function (Blueprint $table) {
            $table->string('foto_sebelum_renovasi')->nullable()->after('isi');
            $table->string('foto_sesudah_renovasi')->nullable()->after('foto_sebelum_renovasi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('keluhan', function (Blueprint $table) {
            $table->dropColumn(['foto_sebelum_renovasi', 'foto_sesudah_renovasi']);
        });

        Schema::table('unit_rumah', function (Blueprint $table) {
            $table->string('foto_sebelum_renovasi')->nullable()->after('status_ketersediaan');
            $table->string('foto_sesudah_renovasi')->nullable()->after('foto_sebelum_renovasi');
        });
    }
};
