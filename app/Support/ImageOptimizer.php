<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Mengecilkan & mengompres foto sebelum disimpan supaya penyimpanan server
 * tidak cepat penuh. Foto dari HP (~2-5 MB) biasanya jadi ~100-250 KB.
 * Hanya memakai ekstensi GD bawaan PHP, tanpa dependency tambahan.
 */
class ImageOptimizer
{
    public const MAX_SIDE = 1280;   // sisi terpanjang maksimal (px)
    public const QUALITY = 80;      // kualitas JPEG

    /**
     * Simpan file upload ke disk public sebagai JPEG yang sudah dikompres.
     * Kalau GD tidak bisa membaca gambarnya, file asli disimpan apa adanya.
     */
    public static function store(UploadedFile $file, string $directory): string
    {
        $jpeg = self::compress($file->getRealPath());

        if ($jpeg === null) {
            return $file->store($directory, 'public');
        }

        $path = $directory . '/' . Str::random(40) . '.jpg';
        Storage::disk('public')->put($path, $jpeg);

        return $path;
    }

    /**
     * Kompres ulang file yang sudah ada di disk public (untuk foto lama).
     * Mengembalikan path baru, atau null kalau tidak perlu/tidak bisa dikompres.
     */
    public static function recompressExisting(string $path, string $directory, int $minBytes = 300 * 1024): ?string
    {
        $disk = Storage::disk('public');

        if (! $disk->exists($path)) {
            return null;
        }

        $isJpeg = (bool) preg_match('/\.jpe?g$/i', $path);
        if ($isJpeg && $disk->size($path) < $minBytes) {
            return null; // sudah kecil, biarkan
        }

        $jpeg = self::compress($disk->path($path));
        if ($jpeg === null || strlen($jpeg) >= $disk->size($path)) {
            return null; // gagal dibaca atau hasilnya malah tidak lebih kecil
        }

        $newPath = $directory . '/' . Str::random(40) . '.jpg';
        $disk->put($newPath, $jpeg);
        $disk->delete($path);

        return $newPath;
    }

    /**
     * Ubah file gambar jadi JPEG terkompres (string biner), atau null kalau gagal.
     */
    public static function compress(string $sourcePath): ?string
    {
        if (! function_exists('imagecreatefromstring')) {
            return null;
        }

        // Foto resolusi tinggi butuh memori besar saat diproses
        @ini_set('memory_limit', '512M');

        $data = @file_get_contents($sourcePath);
        $image = $data !== false ? @imagecreatefromstring($data) : false;

        if (! $image) {
            return null;
        }

        $image = self::fixOrientation($image, $sourcePath);

        $width = imagesx($image);
        $height = imagesy($image);
        $scale = min(1, self::MAX_SIDE / max($width, $height));
        $newWidth = max(1, (int) round($width * $scale));
        $newHeight = max(1, (int) round($height * $scale));

        $canvas = imagecreatetruecolor($newWidth, $newHeight);
        // Latar putih untuk PNG/WEBP transparan (JPEG tidak mendukung transparansi)
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
        imagecopyresampled($canvas, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        imageinterlace($canvas, true); // progressive JPEG, tampil bertahap di koneksi lambat

        ob_start();
        imagejpeg($canvas, null, self::QUALITY);
        $jpeg = ob_get_clean();

        imagedestroy($image);
        imagedestroy($canvas);

        return $jpeg !== false && $jpeg !== '' ? $jpeg : null;
    }

    // Foto dari HP sering disimpan miring dengan tag orientasi EXIF; GD mengabaikan tag itu
    private static function fixOrientation(\GdImage $image, string $sourcePath): \GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data($sourcePath);
        $orientation = is_array($exif) ? ($exif['Orientation'] ?? 1) : 1;

        $rotated = match ((int) $orientation) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => null,
        };

        if ($rotated) {
            imagedestroy($image);

            return $rotated;
        }

        return $image;
    }
}
