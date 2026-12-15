<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMText;

/**
 * Helper untuk teks berformat (poin, numbering, paragraf, tebal/miring/garis bawah)
 * yang diketik lewat editor WYSIWYG. HTML dari browser TIDAK boleh dipercaya,
 * jadi semua yang masuk & keluar dilewatkan whitelist di bawah ini supaya
 * tidak bisa dipakai menyisipkan script (XSS).
 */
class RichText
{
    // Tag yang boleh tetap ada (semua atribut tetap dibuang)
    private const ALLOWED = ['p', 'br', 'ul', 'ol', 'li', 'strong', 'em', 'u'];

    // Tag yang diganti nama supaya tetap rapi, mis. hasil paste dari Word/website
    private const RENAME = [
        'b' => 'strong', 'i' => 'em',
        'div' => 'p', 'h1' => 'p', 'h2' => 'p', 'h3' => 'p', 'h4' => 'p', 'h5' => 'p', 'h6' => 'p', 'blockquote' => 'p',
    ];

    // Tag yang dibuang beserta seluruh isinya
    private const DROP = [
        'script', 'style', 'iframe', 'object', 'embed', 'head', 'title', 'meta', 'link', 'svg', 'math',
        'template', 'form', 'input', 'button', 'textarea', 'select', 'noscript', 'img', 'video', 'audio',
    ];

    /**
     * Bersihkan HTML dari editor sebelum disimpan. Mengembalikan null kalau
     * isinya kosong (mis. editor hanya berisi "<p><br></p>").
     */
    public static function sanitize(?string $html): ?string
    {
        if ($html === null || trim($html) === '') {
            return null;
        }

        $dom = new DOMDocument();
        $dom->loadHTML(
            '<?xml encoding="utf-8" ?><div>' . $html . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NOERROR | LIBXML_NOWARNING
        );

        $root = null;
        foreach ($dom->childNodes as $node) {
            if ($node instanceof DOMElement) {
                $root = $node;
                break;
            }
        }

        if (! $root) {
            return null;
        }

        self::clean($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        $output = trim($output);

        return trim(self::toPlain($output)) === '' ? null : $output;
    }

    /**
     * HTML aman untuk ditampilkan dengan {!! !!}. Data lama (teks biasa tanpa tag)
     * tetap ditampilkan rapi dengan baris baru dipertahankan.
     */
    public static function toHtml(?string $value): string
    {
        if ($value === null || trim($value) === '') {
            return '';
        }

        // Hasil editor selalu dibungkus tag blok (<p>, <ul>, ...). Kalau tidak ada,
        // berarti teks polos lama -- escape semuanya & pertahankan baris barunya.
        if (! preg_match('/<\s*(p|br|ul|ol|li|strong|em|u|b|i|div)[\s>\/]/i', $value)) {
            return nl2br(e($value), false);
        }

        return self::sanitize($value) ?? '';
    }

    /**
     * Versi teks polos, untuk cuplikan singkat (kartu daftar topik, dsb).
     */
    public static function toPlain(?string $value): string
    {
        if ($value === null) {
            return '';
        }

        // Beri spasi di batas elemen blok supaya kata tidak menempel saat tag dibuang
        $value = preg_replace('/<(br|\/p|\/li|\/ul|\/ol|\/div)[^>]*>/i', ' ', $value);
        $text = html_entity_decode(strip_tags($value), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\s+/u', ' ', $text));
    }

    private static function clean(DOMNode $node): void
    {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child instanceof DOMText) {
                continue;
            }

            if (! $child instanceof DOMElement) {
                // komentar, CDATA, processing instruction, dll
                $node->removeChild($child);
                continue;
            }

            $tag = strtolower($child->tagName);

            if (in_array($tag, self::DROP, true)) {
                $node->removeChild($child);
                continue;
            }

            if (isset(self::RENAME[$tag])) {
                $renamed = $child->ownerDocument->createElement(self::RENAME[$tag]);
                while ($child->firstChild) {
                    $renamed->appendChild($child->firstChild);
                }
                $node->replaceChild($renamed, $child);
                $child = $renamed;
                $tag = $renamed->tagName;
            }

            self::clean($child);

            if (in_array($tag, self::ALLOWED, true)) {
                while ($child->attributes->length > 0) {
                    $child->removeAttribute($child->attributes->item(0)->nodeName);
                }
            } else {
                // Tag tidak dikenal: buang tag-nya, pertahankan isinya
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);
            }
        }
    }
}
