{{-- Gaya bersama layout mahasiswa & dosen (desktop + mobile). --}}
<style>
    :root {
        --primary-dark: #0f172a;
        --surface-color: #f8fafc;
        --border-color: #e2e8f0;
        --text-muted: #64748b;
        --accent-color: #3b82f6;
        --sidebar-width: 260px;
        --bottom-nav-height: 64px;
    }

    html { -webkit-text-size-adjust: 100%; }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: var(--surface-color);
        color: var(--primary-dark);
        overflow-x: hidden;
        -webkit-tap-highlight-color: transparent;
    }

    a, button, .btn, [role="button"], label { touch-action: manipulation; }
    img { max-width: 100%; }

    /* Custom Scrollbar */
    ::-webkit-scrollbar { width: 8px; height: 8px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

    /* Sidebar Modern */
    #sidebar {
        width: var(--sidebar-width);
        min-width: var(--sidebar-width);
        max-width: var(--sidebar-width);
        position: fixed;
        top: 0;
        bottom: 0;
        left: 0;
        overflow-y: auto;
        overscroll-behavior: contain;
        background-color: #ffffff;
        border-right: 1px dashed var(--border-color);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        z-index: 1040;
        padding-top: env(safe-area-inset-top);
        padding-bottom: env(safe-area-inset-bottom);
    }

    .sidebar-brand {
        padding: 1.5rem;
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 900;
        font-size: 1.25rem;
        color: var(--primary-dark);
        text-decoration: none;
        border-bottom: 1px solid var(--border-color);
    }

    .brand-icon {
        background: var(--primary-dark);
        color: white;
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    .sidebar-close {
        display: none;
        margin-left: auto;
        width: 36px;
        height: 36px;
        border-radius: 10px;
        border: 1px solid var(--border-color);
        background: #ffffff;
        color: var(--text-muted);
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
    }

    .nav-pills .nav-item { margin-bottom: 4px; }

    .nav-pills .nav-link {
        color: var(--text-muted);
        font-weight: 600;
        padding: 0.8rem 1.25rem;
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: all 0.2s ease;
        font-size: 0.95rem;
    }

    .nav-pills .nav-link i { font-size: 1.2rem; transition: transform 0.2s; }
    .nav-pills .nav-link:hover { background-color: #f1f5f9; color: var(--primary-dark); }
    .nav-pills .nav-link:hover i { transform: scale(1.1); }

    .nav-pills .nav-link.active {
        background-color: var(--primary-dark);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15);
    }

    /* Glassmorphism Navbar */
    .navbar-glass {
        background: rgba(248, 250, 252, 0.85) !important;
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        position: sticky;
        top: 0;
        z-index: 1030;
    }

    .topbar-title { min-width: 0; }
    .topbar-title h5 { font-size: 1.25rem; }
    .sidebar-brand > a { gap: 12px; }

    /* Main Content Wrapper */
    #content-wrapper {
        margin-left: var(--sidebar-width);
        min-width: 0;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .main-content {
        padding: 2rem;
        flex-grow: 1;
        min-width: 0;
    }

    /* User Dropdown Profile */
    .user-profile-btn {
        background: #ffffff;
        border: 1px solid var(--border-color);
        padding: 6px 16px 6px 6px;
        border-radius: 50px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 700;
        color: var(--primary-dark);
        transition: all 0.2s;
    }
    .user-profile-btn:hover { background: #f1f5f9; border-color: #cbd5e1; }
    .user-avatar { width: 32px; height: 32px; border-radius: 50%; background: var(--primary-dark); color: white; display: flex; align-items: center; justify-content: center; font-size: 0.85rem; font-weight: 800; flex-shrink: 0; }

    /* Backdrop & navigasi bawah (hanya tampil di layar kecil) */
    .sidebar-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.45);
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.3s ease, visibility 0.3s ease;
        z-index: 1038;
    }
    .sidebar-backdrop.show { opacity: 1; visibility: visible; }

    .bottom-nav { display: none; }

    /* Konten teks berformat (deskripsi/persyaratan topik dari editor) */
    .rich-content p { margin-bottom: 0.6rem; }
    .rich-content p:last-child { margin-bottom: 0; }
    .rich-content ul, .rich-content ol { padding-left: 1.4rem; margin-bottom: 0.6rem; }
    .rich-content li { margin-bottom: 0.2rem; }
    .rich-content { overflow-wrap: anywhere; }

    /* ===================== TABLET & HP ===================== */
    @media (max-width: 767.98px) {
        #sidebar { transform: translateX(-100%); box-shadow: none; z-index: 1045; }
        #sidebar.active { transform: translateX(0); box-shadow: 10px 0 30px rgba(15, 23, 42, 0.18); }
        .sidebar-close { display: inline-flex; }
        body.sidebar-open { overflow: hidden; }

        #content-wrapper {
            margin-left: 0;
            padding-bottom: calc(var(--bottom-nav-height) + env(safe-area-inset-bottom));
        }

        .navbar-glass {
            padding: calc(0.6rem + env(safe-area-inset-top)) max(1rem, env(safe-area-inset-right)) 0.6rem max(1rem, env(safe-area-inset-left)) !important;
        }

        .main-content {
            padding: 1.25rem max(1rem, env(safe-area-inset-right)) 1.5rem max(1rem, env(safe-area-inset-left));
        }

        .user-profile-btn { padding: 4px; }
        .topbar-title h5 { font-size: 1rem; }

        .bottom-nav {
            display: flex;
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 1035;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-top: 1px solid var(--border-color);
            box-shadow: 0 -6px 20px rgba(15, 23, 42, 0.06);
            padding: 0 env(safe-area-inset-right) env(safe-area-inset-bottom) env(safe-area-inset-left);
        }
        .bottom-nav-link {
            flex: 1 1 0;
            min-width: 0;
            height: var(--bottom-nav-height);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 3px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.68rem;
            font-weight: 700;
            position: relative;
            background: none;
            border: 0;
        }
        .bottom-nav-link span { max-width: 100%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; padding: 0 2px; }
        .bottom-nav-link i { font-size: 1.3rem; line-height: 1; }
        .bottom-nav-link.active { color: var(--primary-dark); }
        .bottom-nav-link.active::before {
            content: '';
            position: absolute;
            top: 0;
            left: 28%;
            right: 28%;
            height: 3px;
            border-radius: 0 0 4px 4px;
            background: var(--primary-dark);
        }

        /* Footer lebih ringkas di HP */
        .app-footer { padding: 1rem !important; font-size: 0.75rem; }

        /* Modal: beri jarak aman dari tepi layar */
        .modal-dialog { margin: 0.75rem; }
    }

    /* ===================== HP ===================== */
    @media (max-width: 575.98px) {
        /* Cegah zoom otomatis iOS saat fokus ke input (font < 16px) */
        .form-control:not(.form-control-lg), .form-select:not(.form-select-lg) { font-size: 16px; }

        /* Tombol besar tidak terlalu raksasa di HP */
        .btn-lg { padding: 0.7rem 1.25rem !important; font-size: 1rem; }

        /* Tab pill bisa digeser horizontal, tidak turun ke bawah */
        .nav-scroll-x { flex-wrap: nowrap; overflow-x: auto; -webkit-overflow-scrolling: touch; scrollbar-width: none; }
        .nav-scroll-x::-webkit-scrollbar { display: none; }
        .nav-scroll-x .nav-link { white-space: nowrap; }

        /* Tabel bertumpuk: tiap baris jadi kartu, label kolom dari data-label */
        .table-stack thead { display: none; }
        .table-stack, .table-stack tbody, .table-stack tfoot, .table-stack tr, .table-stack td { display: block; width: 100%; }
        .table-stack tr { padding: 0.9rem 1rem; border-bottom: 1px solid var(--border-color); }
        .table-stack tr:last-child { border-bottom: 0; }
        .table-stack td { border: 0 !important; padding: 0.2rem 0 !important; text-align: left !important; max-width: none !important; white-space: normal; }
        .table-stack td[data-label]::before {
            content: attr(data-label);
            display: block;
            font-size: 0.68rem;
            font-weight: 800;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 2px;
        }
        .table-stack td.stack-inline { display: flex; justify-content: space-between; align-items: center; gap: 1rem; }
        .table-stack td.stack-inline[data-label]::before { margin-bottom: 0; }
        .table-stack td.stack-actions { padding-top: 0.6rem !important; }
        .table-stack td.stack-actions form { display: block; width: 100%; }
        .table-stack td.stack-actions .btn { width: 100%; }
        .table-stack tbody td[colspan] { text-align: center !important; }
        .table-stack tfoot tr { border-top: 1px solid var(--border-color); }
        .table-stack tfoot td { background-color: transparent !important; box-shadow: none !important; }
    }
</style>
