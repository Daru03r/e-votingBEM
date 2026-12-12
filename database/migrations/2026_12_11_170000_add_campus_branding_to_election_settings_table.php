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
        Schema::table('election_settings', function (Blueprint $table) {
            $table->string('institution_name')->default('Sekolah Tinggi Teknologi Informasi NIIT I-Tech')->after('title');
            $table->string('organizer_name')->default('Komisi Pemilihan Umum Mahasiswa (KPUM)')->after('institution_name');
            $table->string('period', 100)->default('Periode 2026/2027')->after('organizer_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('election_settings', function (Blueprint $table) {
            $table->dropColumn(['institution_name', 'organizer_name', 'period']);
        });
    }
};
