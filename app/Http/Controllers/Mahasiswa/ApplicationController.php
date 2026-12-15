<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Application;

class ApplicationController extends Controller
{
    public function status()
    {
        $mahasiswaId = Auth::guard('mahasiswa')->id();
        
        // Ambil aplikasi terbaru milik mahasiswa ini beserta relasinya
        // Utamakan aplikasi yang masih aktif (APPROVED/APPLIED) supaya hasil assign
        // admin tidak tertutup oleh aplikasi lama yang ditolak
        $aplikasi = Application::with(['topik.dosen'])
                               ->where('mahasiswa_id', $mahasiswaId)
                               ->orderByRaw("CASE status WHEN 'APPROVED' THEN 0 WHEN 'APPLIED' THEN 1 ELSE 2 END")
                               ->latest('tanggal_submit')
                               ->first();

        return view('mahasiswa.application.status', compact('aplikasi'));
    }
}