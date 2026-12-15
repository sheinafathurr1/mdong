<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Galeri foto per proyek portofolio (maks 5 foto, foto pertama jadi sampul)
        Schema::create('project_photos', function (Blueprint $table) {
            $table->id('photo_id');
            $table->unsignedBigInteger('project_id');
            $table->string('path');
            $table->unsignedTinyInteger('urutan')->default(0);
            $table->timestamps();

            $table->foreign('project_id')->references('project_id')->on('project')->onDelete('cascade');
            $table->index(['project_id', 'urutan']);
        });

        // Pindahkan thumbnail lama (1 foto per proyek) ke galeri
        $now = now();
        DB::table('project')->whereNotNull('thumbnail_path')->orderBy('project_id')->get(['project_id', 'thumbnail_path'])
            ->each(function ($project) use ($now) {
                DB::table('project_photos')->insert([
                    'project_id' => $project->project_id,
                    'path' => $project->thumbnail_path,
                    'urutan' => 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            });

        Schema::table('project', function (Blueprint $table) {
            $table->dropColumn('thumbnail_path');
        });
    }

    public function down(): void
    {
        Schema::table('project', function (Blueprint $table) {
            $table->string('thumbnail_path')->nullable()->after('narasi');
        });

        // Kembalikan foto sampul (urutan terkecil) ke kolom thumbnail_path
        DB::table('project_photos')->orderBy('urutan')->orderBy('photo_id')->get()
            ->groupBy('project_id')
            ->each(function ($photos, $projectId) {
                DB::table('project')->where('project_id', $projectId)->update(['thumbnail_path' => $photos->first()->path]);
            });

        Schema::dropIfExists('project_photos');
    }
};
