{{--
    Umpan balik tombol kirim: saat formulir POST dikirim, tombolnya menampilkan
    "Memproses…" dengan pemintal kecil dan dikunci agar tidak terklik dua kali.
    - Formulir yang dibatalkan (confirmSubmit, validasi JS) tidak tersentuh:
      status dicek setelah semua listener submit selesai.
    - Formulir GET (pencarian/filter) dan target="_blank" dilewati.
    - Kembali via tombol back (bfcache) atau respons tanpa pindah halaman: tombol pulih.
    Matikan per formulir dengan atribut data-tanpa-memuat.
--}}
<script>
    (function () {
        function pulihkan(btn) {
            if (!btn.hasAttribute('data-memuat')) return;
            btn.innerHTML = btn.getAttribute('data-memuat');
            btn.removeAttribute('data-memuat');
            btn.removeAttribute('aria-busy');
            btn.classList.remove('sedang-memuat');
            btn.style.minWidth = '';
            btn.disabled = false;
        }

        function memuat(btn) {
            if (!btn || btn.tagName !== 'BUTTON' || btn.hasAttribute('data-memuat')) return;
            btn.setAttribute('data-memuat', btn.innerHTML);
            btn.style.minWidth = btn.offsetWidth + 'px';
            btn.setAttribute('aria-busy', 'true');
            btn.classList.add('sedang-memuat');
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>'
                + (btn.getAttribute('data-teks-memuat') || 'Memproses…');
            btn.disabled = true;
            setTimeout(function () { pulihkan(btn); }, 15000);
        }

        window.sihirTombolMemuat = memuat;

        document.addEventListener('submit', function (e) {
            var form = e.target;
            if (!(form instanceof HTMLFormElement)) return;
            if (form.hasAttribute('data-tanpa-memuat') || form.target === '_blank') return;
            if ((form.getAttribute('method') || 'get').toLowerCase() !== 'post') return;
            var btn = e.submitter || form.querySelector('button[type="submit"], button:not([type])');
            // Ditunda: daftar isian formulir (termasuk name/value tombol) sudah dibentuk,
            // dan listener lain sempat membatalkan submit.
            setTimeout(function () {
                if (e.defaultPrevented || !btn || btn.disabled) return;
                memuat(btn);
            }, 0);
        });

        window.addEventListener('pageshow', function (e) {
            if (e.persisted) document.querySelectorAll('[data-memuat]').forEach(pulihkan);
        });
    })();
</script>
