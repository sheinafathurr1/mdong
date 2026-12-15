<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('topik_interest', function (Blueprint $table) {
            // Path file slide presentasi topik (PDF/PPT/PPTX) di disk public
            $table->string('file_presentasi')->nullable()->after('requirement');
        });
    }

    public function down(): void
    {
        Schema::table('topik_interest', function (Blueprint $table) {
            $table->dropColumn('file_presentasi');
        });
    }
};
