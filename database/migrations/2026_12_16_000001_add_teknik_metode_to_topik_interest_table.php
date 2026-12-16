<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('topik_interest', function (Blueprint $table) {
            // Daftar teknik & metode/skill set (bisa lebih dari satu), pilihan sama
            // dengan portofolio mahasiswa: lihat Project::TEKNIK_OPTIONS & SKILL_SET_OPTIONS
            $table->json('teknik')->nullable()->after('requirement');
            $table->json('metode')->nullable()->after('teknik');
        });
    }

    public function down(): void
    {
        Schema::table('topik_interest', function (Blueprint $table) {
            $table->dropColumn(['teknik', 'metode']);
        });
    }
};
