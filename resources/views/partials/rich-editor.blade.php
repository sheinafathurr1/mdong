{{--
    Editor teks berformat (poin, numbering, paragraf, tebal/miring/garis bawah).
    Pakai di form: <textarea name="..." data-rich-text data-required="1" data-placeholder="..."></textarea>
    lalu @push('scripts') @include('partials.rich-editor') @endpush.
    HTML hasil editor tetap dibersihkan lagi di server (App\Support\RichText).
--}}
<link href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.snow.css" rel="stylesheet">
<style>
    .rich-editor-wrap .ql-toolbar.ql-snow { border: 0; border-bottom: 1px solid var(--border); border-radius: 10px 10px 0 0; background: var(--surface-2); }
    .rich-editor-wrap .ql-container.ql-snow { border: 0; border-radius: 0 0 10px 10px; background: var(--surface); font-family: inherit; font-size: 0.95rem; }
    .rich-editor-wrap { border: 1px solid var(--border-strong); border-radius: 11px; transition: border-color .15s, box-shadow .15s; }
    .rich-editor-wrap:focus-within { border-color: var(--green); box-shadow: var(--ring); }
    .rich-editor-wrap .ql-editor { min-height: 160px; line-height: 1.7; }
    .rich-editor-wrap.is-invalid { border-color: var(--danger); }
    .rich-editor-wrap .ql-editor.ql-blank::before { color: #9a92a3; font-style: normal; }
</style>
<script src="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('textarea[data-rich-text]').forEach(function (textarea) {
            const wrap = document.createElement('div');
            wrap.className = 'rich-editor-wrap';
            const editorEl = document.createElement('div');
            wrap.appendChild(editorEl);
            textarea.parentNode.insertBefore(wrap, textarea);
            textarea.style.display = 'none';
            textarea.removeAttribute('required'); // validasi wajib diisi ditangani di bawah

            const quill = new Quill(editorEl, {
                theme: 'snow',
                placeholder: textarea.dataset.placeholder || '',
                modules: {
                    toolbar: [
                        ['bold', 'italic', 'underline'],
                        [{ list: 'ordered' }, { list: 'bullet' }],
                        ['clean'],
                    ],
                },
            });

            const initial = textarea.value.trim();
            if (initial !== '') {
                if (/<\s*(p|br|ul|ol|li|strong|em|u)[\s>\/]/i.test(initial)) {
                    // setContents tidak memindahkan fokus/kursor, jadi halaman tidak ikut menggulir saat dibuka.
                    quill.setContents(quill.clipboard.convert(initial), 'silent'); // sudah disanitasi server
                } else {
                    quill.setText(initial); // data lama berupa teks polos
                }
            }

            const sync = function () {
                textarea.value = quill.getText().trim() === '' ? '' : quill.root.innerHTML;
            };
            quill.on('text-change', function () {
                sync();
                wrap.classList.remove('is-invalid');
            });
            sync();

            textarea.form.addEventListener('submit', function (event) {
                sync();
                if (textarea.dataset.required && textarea.value === '') {
                    event.preventDefault();
                    event.stopImmediatePropagation();
                    wrap.classList.add('is-invalid');
                    quill.focus();
                }
            });
        });
    });
</script>
