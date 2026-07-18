// ============================================
// PRESENSI KARYAWAN - APP.JS
// ============================================

document.addEventListener('DOMContentLoaded', function() {

    // === LIVE CLOCK ===
    const clockEl = document.getElementById('liveClock');
    if (clockEl) {
        function updateClock() {
            const now = new Date();
            const h = String(now.getHours()).padStart(2, '0');
            const m = String(now.getMinutes()).padStart(2, '0');
            const s = String(now.getSeconds()).padStart(2, '0');
            clockEl.textContent = h + ':' + m + ':' + s;
        }
        updateClock();
        setInterval(updateClock, 1000);
    }

    // === SIDEBAR TOGGLE (Admin) ===
    const hamburger = document.getElementById('hamburger');
    const sidebar = document.getElementById('sidebar');
    const sidebarClose = document.getElementById('sidebarClose');

    if (hamburger && sidebar) {
        // Create backdrop
        const backdrop = document.createElement('div');
        backdrop.className = 'sidebar-backdrop';
        document.body.appendChild(backdrop);

        hamburger.addEventListener('click', function() {
            sidebar.classList.add('open');
            backdrop.classList.add('show');
        });

        function closeSidebar() {
            sidebar.classList.remove('open');
            backdrop.classList.remove('show');
        }

        if (sidebarClose) {
            sidebarClose.addEventListener('click', closeSidebar);
        }
        backdrop.addEventListener('click', closeSidebar);
    }

    // === AUTO-HIDE ALERTS ===
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(function() {
                alert.remove();
            }, 500);
        }, 5000);
    });

    // === CONFIRM ABSEN ===
    const btnAbsenMasuk = document.getElementById('btnAbsenMasuk');
    if (btnAbsenMasuk) {
        btnAbsenMasuk.addEventListener('click', function(e) {
            if (!confirm('Apakah Anda yakin ingin melakukan Absen Masuk sekarang?')) {
                e.preventDefault();
            }
        });
    }

    const btnAbsenPulang = document.getElementById('btnAbsenPulang');
    if (btnAbsenPulang) {
        btnAbsenPulang.addEventListener('click', function(e) {
            if (!confirm('Apakah Anda yakin ingin melakukan Absen Pulang sekarang?')) {
                e.preventDefault();
            }
        });
    }

});
