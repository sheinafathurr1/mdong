<?php

namespace App\Models;

use App\Support\RichText;
use Illuminate\Database\Eloquent\Model;

class TopikInterest extends Model
{
    protected $table = 'topik_interest';
    protected $primaryKey = 'topik_id';
    protected $fillable = ['dosen_id', 'periode_id', 'nama_topik', 'deskripsi', 'requirement', 'teknik', 'metode', 'file_presentasi', 'limit_bimbingan', 'limit_applied', 'reservasi_applied'];

    // Teknik & metode/skill set bisa lebih dari satu (pilihan dari Project::TEKNIK_OPTIONS & SKILL_SET_OPTIONS)
    protected $casts = [
        'teknik' => 'array',
        'metode' => 'array',
    ];

    // Kuota reservasi (antrean) = 2x kuota bimbingan asli, untuk menampung
    // lebih banyak pendaftar daripada slot bimbingan sebenarnya.
    public function getLimitReservasiAttribute(): int
    {
        return $this->limit_bimbingan * 2;
    }

    // Deskripsi & persyaratan disimpan sebagai HTML terbatas (poin, numbering,
    // paragraf). Selalu tampilkan lewat accessor ini, jangan {!! $topik->deskripsi !!}.
    public function getDeskripsiHtmlAttribute(): string
    {
        return RichText::toHtml($this->deskripsi);
    }

    public function getRequirementHtmlAttribute(): string
    {
        return RichText::toHtml($this->requirement);
    }

    // Versi teks polos untuk cuplikan di kartu daftar topik
    public function getDeskripsiPlainAttribute(): string
    {
        return RichText::toPlain($this->deskripsi);
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'dosen_id', 'dosen_id');
    }

    public function periode()
    {
        return $this->belongsTo(Periode::class, 'periode_id', 'periode_id');
    }

    public function applications()
    {
        return $this->hasMany(Application::class, 'topik_id', 'topik_id');
    }

    // Hitung jumlah peserta diterima & yang masih menunggu review langsung dari
    // tabel application (bukan dari counter), untuk monitoring admin prodi.
    public function scopeWithJumlahPeserta($query)
    {
        return $query->withCount([
            'applications as jumlah_diterima' => fn ($q) => $q->where('status', 'APPROVED'),
            'applications as jumlah_menunggu' => fn ($q) => $q->where('status', 'APPLIED'),
        ]);
    }
}
