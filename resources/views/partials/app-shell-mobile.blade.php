{{--
    Navigasi mobile bersama: backdrop sidebar, navigasi bawah, dan skrip buka/tutup sidebar.
    Parameter: $bottomNav = [['route' => ..., 'active' => pola routeIs, 'icon' => kelas bi, 'label' => ...], ...]
--}}
<div id="sidebarBackdrop" class="sidebar-backdrop" aria-hidden="true"></div>

<nav class="bottom-nav" aria-label="Navigasi utama">
    @foreach($bottomNav as $item)
        @php $aktif = request()->routeIs($item['active']); @endphp
        <a href="{{ route($item['route']) }}" class="bottom-nav-link {{ $aktif ? 'active' : '' }}" @if($aktif) aria-current="page" @endif>
            <i class="bi {{ $aktif ? $item['icon'] . '-fill' : $item['icon'] }}"></i>
            <span>{{ $item['label'] }}</span>
        </a>
    @endforeach
    <button type="button" class="bottom-nav-link" data-sidebar-open aria-controls="sidebar" aria-label="Buka menu lengkap">
        <i class="bi bi-list"></i>
        <span>Menu</span>
    </button>
</nav>

<script>
    (function () {
        var sidebar = document.getElementById('sidebar');
        var backdrop = document.getElementById('sidebarBackdrop');
        if (!sidebar || !backdrop) return;

        var toggles = document.querySelectorAll('#sidebarToggle, [data-sidebar-open]');
        var mq = window.matchMedia('(max-width: 767.98px)');

        function setOpen(open) {
            sidebar.classList.toggle('active', open);
            backdrop.classList.toggle('show', open);
            document.body.classList.toggle('sidebar-open', open);
            toggles.forEach(function (btn) { btn.setAttribute('aria-expanded', open ? 'true' : 'false'); });
            if (open) {
                var first = sidebar.querySelector('.sidebar-close, a');
                if (first) first.focus({ preventScroll: true });
            }
        }

        toggles.forEach(function (btn) {
            btn.setAttribute('aria-expanded', 'false');
            btn.addEventListener('click', function () { setOpen(!sidebar.classList.contains('active')); });
        });
        backdrop.addEventListener('click', function () { setOpen(false); });
        sidebar.querySelectorAll('.sidebar-close, .nav-link').forEach(function (el) {
            el.addEventListener('click', function () { if (mq.matches) setOpen(false); });
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && sidebar.classList.contains('active')) setOpen(false);
        });
        var onChange = function (e) { if (!e.matches) setOpen(false); };
        if (mq.addEventListener) mq.addEventListener('change', onChange); else mq.addListener(onChange);

        // Geser ke kiri untuk menutup sidebar di HP
        var startX = null, startY = null;
        sidebar.addEventListener('touchstart', function (e) {
            startX = e.touches[0].clientX; startY = e.touches[0].clientY;
        }, { passive: true });
        sidebar.addEventListener('touchend', function (e) {
            if (startX === null) return;
            var dx = e.changedTouches[0].clientX - startX;
            var dy = e.changedTouches[0].clientY - startY;
            if (dx < -60 && Math.abs(dx) > Math.abs(dy)) setOpen(false);
            startX = startY = null;
        }, { passive: true });
    })();
</script>
