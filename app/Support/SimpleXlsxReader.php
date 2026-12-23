<?php

namespace App\Support;

use RuntimeException;
use SimpleXMLElement;
use ZipArchive;

/**
 * Pembaca .xlsx minimal (tanpa library tambahan): mengambil isi sheet pertama
 * sebagai array baris berisi nilai teks. Cukup untuk impor daftar mahasiswa
 * dari file rekap prodi; rumus dibaca dari nilai tersimpan (cached value).
 */
class SimpleXlsxReader
{
    /**
     * @return array<int, array<int, string>> baris => [indeks kolom => nilai]
     */
    public static function bacaSheetPertama(string $path): array
    {
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw new RuntimeException('File bukan Excel (.xlsx) yang valid.');
        }

        try {
            $sharedStrings = self::bacaSharedStrings($zip);
            $sheetXml = $zip->getFromName(self::pathSheetPertama($zip));

            if ($sheetXml === false) {
                throw new RuntimeException('Sheet pertama tidak ditemukan di file Excel.');
            }

            return self::bacaBaris(self::xml($sheetXml), $sharedStrings);
        } finally {
            $zip->close();
        }
    }

    private static function xml(string $isi): SimpleXMLElement
    {
        // LIBXML_NONET: jangan pernah mengambil entitas dari jaringan
        $xml = simplexml_load_string($isi, SimpleXMLElement::class, LIBXML_NONET | LIBXML_NOCDATA);
        if ($xml === false) {
            throw new RuntimeException('Isi file Excel rusak atau tidak bisa dibaca.');
        }

        return $xml;
    }

    private static function bacaSharedStrings(ZipArchive $zip): array
    {
        $isi = $zip->getFromName('xl/sharedStrings.xml');
        if ($isi === false) {
            return [];
        }

        $hasil = [];
        foreach (self::xml($isi)->si as $si) {
            if (isset($si->t)) {
                $hasil[] = (string) $si->t;
                continue;
            }
            // Teks berformat (rich text) terpecah menjadi beberapa <r><t>
            $teks = '';
            foreach ($si->r as $r) {
                $teks .= (string) $r->t;
            }
            $hasil[] = $teks;
        }

        return $hasil;
    }

    private static function pathSheetPertama(ZipArchive $zip): string
    {
        $workbook = $zip->getFromName('xl/workbook.xml');
        $rels = $zip->getFromName('xl/_rels/workbook.xml.rels');

        if ($workbook !== false && $rels !== false) {
            $wb = self::xml($workbook);
            $sheet = $wb->sheets->sheet[0] ?? null;
            $rid = $sheet ? (string) $sheet->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships')['id'] : '';

            foreach (self::xml($rels)->Relationship as $rel) {
                if ((string) $rel['Id'] === $rid) {
                    $target = ltrim((string) $rel['Target'], '/');

                    return str_starts_with($target, 'xl/') ? $target : 'xl/' . $target;
                }
            }
        }

        return 'xl/worksheets/sheet1.xml';
    }

    private static function bacaBaris(SimpleXMLElement $sheet, array $sharedStrings): array
    {
        $baris = [];

        foreach ($sheet->sheetData->row as $row) {
            $nilai = [];

            foreach ($row->c as $c) {
                $referensi = (string) $c['r'];
                $kolom = $referensi !== '' ? self::indeksKolom($referensi) : count($nilai);
                $tipe = (string) $c['t'];

                if ($tipe === 's') {
                    $teks = $sharedStrings[(int) $c->v] ?? '';
                } elseif ($tipe === 'inlineStr') {
                    $teks = (string) ($c->is->t ?? '');
                } else {
                    $teks = (string) $c->v;
                    // Angka besar (mis. NIM) kadang tersimpan sebagai 1.06052400001E+11
                    if ($teks !== '' && is_numeric($teks) && stripos($teks, 'e') !== false) {
                        $teks = sprintf('%.0f', (float) $teks);
                    }
                }

                $nilai[$kolom] = trim($teks);
            }

            if (array_filter($nilai, fn ($v) => $v !== '')) {
                $baris[] = $nilai;
            }
        }

        return $baris;
    }

    // "C12" -> 2 (kolom A = 0)
    private static function indeksKolom(string $referensi): int
    {
        $huruf = preg_replace('/[^A-Z]/', '', strtoupper($referensi));
        $indeks = 0;
        foreach (str_split($huruf) as $h) {
            $indeks = $indeks * 26 + (ord($h) - 64);
        }

        return max($indeks - 1, 0);
    }
}
