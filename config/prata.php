<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Pendaftaran Akun Mahasiswa
    |--------------------------------------------------------------------------
    |
    | Saklar halaman registrasi mandiri mahasiswa (/register). Set
    | REGISTRASI_MAHASISWA=false di .env untuk menutup pendaftaran, lalu jalankan
    | `php artisan config:clear` (atau config:cache) di server.
    |
    */

    'registrasi_mahasiswa' => (bool) env('REGISTRASI_MAHASISWA', true),

    // Program studi yang otomatis diisikan ke akun mahasiswa hasil registrasi.
    'program_studi' => env('PRATA_PROGRAM_STUDI', 'S1 Kriya'),

];
