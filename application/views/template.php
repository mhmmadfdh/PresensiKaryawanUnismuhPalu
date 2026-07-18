<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title . ' - ' : '' ?>Presensi Universitas Muhammadiyah Palu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css?v=' . filemtime(FCPATH . 'assets/css/style.css')) ?>">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body>
    <?php
    $role = $this->session->userdata('role');
    $current_page = isset($page) ? $page : '';

    // Compute notification counts via unified model
    $CI =& get_instance();
    $CI->load->model('Notification_model');
    $_notif_total = $CI->Notification_model->count_unread($this->session->userdata('user_id'));
    ?>

    <!-- SIDEBAR (Admin) / TOPBAR (Karyawan) -->
    <?php if ($role === 'admin' || $role === 'admin_unit'): ?>
    <div class="layout-admin">
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo UMP" style="width: 30px; height: 30px; object-fit: contain; border-radius: 4px;">
                    <span style="font-size: 14px; white-space: normal; line-height: 1.2;">Presensi<br>Univ. Muhammadiyah Palu</span>
                </div>
                <button class="sidebar-close" id="sidebarClose">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <nav class="sidebar-nav">
                <a href="<?= base_url('admin') ?>" class="nav-item <?= $current_page === 'admin/dashboard' ? 'active' : '' ?>">
                    <i class="fas fa-chart-pie"></i>
                    <span>Dashboard</span>
                </a>
                <?php 
                    $is_manajemen_active = strpos($current_page, 'admin/karyawan') !== false || strpos($current_page, 'admin/tambah') !== false || strpos($current_page, 'admin/edit') !== false || $current_page === 'admin/rekap' || $current_page === 'admin/rekap_shalat' || $current_page === 'admin/rekap_aktivitas' || $current_page === 'admin/pengajuan' || $current_page === 'admin/pengajuan_cuti' || $current_page === 'admin/pengajuan_dinas' || strpos($current_page, 'admin/shift') !== false;
                ?>
                <div class="nav-item nav-item-dropdown <?= $is_manajemen_active ? 'open' : '' ?>" onclick="toggleDropdown('manajemenDataDropdown')">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <i class="fas fa-database" style="width: 20px; text-align: center;"></i>
                        <span>Manajemen Data</span>
                    </div>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="nav-dropdown <?= $is_manajemen_active ? 'show' : '' ?>" id="manajemenDataDropdown">
                    <a href="<?= base_url('admin/karyawan') ?>" class="nav-item <?= strpos($current_page, 'admin/karyawan') !== false || strpos($current_page, 'admin/tambah') !== false || strpos($current_page, 'admin/edit') !== false ? 'active' : '' ?>">
                        <i class="fas fa-users"></i>
                        <span>Karyawan</span>
                    </a>
                    <a href="<?= base_url('admin/rekap') ?>" class="nav-item <?= $current_page === 'admin/rekap' ? 'active' : '' ?>">
                        <i class="fas fa-file-alt"></i>
                        <span>Rekap Presensi</span>
                    </a>
                    <a href="<?= base_url('admin/rekap_shalat') ?>" class="nav-item <?= $current_page === 'admin/rekap_shalat' ? 'active' : '' ?>">
                        <i class="fas fa-mosque"></i>
                        <span>Rekap Shalat</span>
                    </a>
                    <a href="<?= base_url('admin/rekap_aktivitas') ?>" class="nav-item <?= $current_page === 'admin/rekap_aktivitas' ? 'active' : '' ?>">
                        <i class="fas fa-tasks"></i>
                        <span>Rekap Aktivitas</span>
                    </a>
                    <a href="<?= base_url('admin/pengajuan') ?>" class="nav-item <?= $current_page === 'admin/pengajuan' ? 'active' : '' ?>">
                        <i class="fas fa-hand-paper"></i>
                        <span>Pengajuan Pegawai</span>
                    </a>

                    <?php if ($role === 'admin'): ?>
                    <a href="<?= base_url('admin/shift') ?>" class="nav-item <?= strpos($current_page, 'admin/shift') !== false ? 'active' : '' ?>">
                        <i class="fas fa-clock"></i>
                        <span>Manajemen Shift</span>
                    </a>
                    <?php else: ?>
                    <a href="<?= base_url('admin/assign_shift') ?>" class="nav-item <?= strpos($current_page, 'admin/assign_shift') !== false || strpos($current_page, 'admin/edit_jadwal_shift') !== false ? 'active' : '' ?>">
                        <i class="fas fa-clock"></i>
                        <span>Jadwal Shift Unit</span>
                    </a>
                    <?php endif; ?>
                    
                    <!-- Tombol Pindah ke Panel Karyawan (Presensi Pribadi) -->
                    <div class="nav-divider" style="height: 1px; background: rgba(255,255,255,0.1); margin: 15px 20px;"></div>
                    <a href="<?= base_url('karyawan') ?>" class="nav-item">
                        <i class="fas fa-user-circle"></i>
                        <span>Akses Mode Karyawan</span>
                    </a>
                </div>
                <?php if ($role === 'admin'): ?>
                <a href="<?= base_url('admin/pengaturan') ?>" class="nav-item <?= $current_page === 'admin/pengaturan' ? 'active' : '' ?>">
                    <i class="fas fa-cog"></i>
                    <span>Pengaturan</span>
                </a>
                <a href="<?= base_url('admin/unit_kerja') ?>" class="nav-item <?= $current_page === 'admin/unit_kerja' ? 'active' : '' ?>">
                    <i class="fas fa-building"></i>
                    <span>Unit Kerja</span>
                </a>
                <a href="<?= base_url('admin/kalender') ?>" class="nav-item <?= $current_page === 'admin/kalender' ? 'active' : '' ?>">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Kalender</span>
                </a>
                <a href="<?= base_url('admin/manajemen_admin') ?>" class="nav-item <?= strpos($current_page, 'admin/manajemen_admin') !== false || strpos($current_page, 'admin/tambah_admin') !== false || strpos($current_page, 'admin/edit_admin') !== false ? 'active' : '' ?>">
                    <i class="fas fa-user-shield"></i>
                    <span>Manajemen Admin</span>
                </a>
                
                <div class="nav-divider" style="height: 1px; background: rgba(255,255,255,0.1); margin: 15px 20px;"></div>
                <div style="padding: 0 20px; margin-bottom: 8px; font-size: 11px; text-transform: uppercase; color: #94a3b8; font-weight: 600; letter-spacing: 0.5px;">Sistem & Keamanan</div>
                
                <a href="<?= base_url('admin/log_aktivitas') ?>" class="nav-item <?= $current_page === 'admin/log_aktivitas' ? 'active' : '' ?>">
                    <i class="fas fa-list-alt"></i>
                    <span>Log Aktivitas</span>
                </a>
                <a href="<?= base_url('admin/backup_manager') ?>" class="nav-item <?= $current_page === 'admin/backup_manager' ? 'active' : '' ?>">
                    <i class="fas fa-hdd"></i>
                    <span>Manajemen Backup</span>
                </a>
                <?php endif; ?>
            </nav>
            <div class="sidebar-footer">
                <div class="user-info">
                    <div class="user-avatar">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div class="user-detail">
                        <span class="user-name"><?= $this->session->userdata('nama') ?></span>
                        <span class="user-role"><?= $role === 'admin' ? 'Superadmin' : 'Admin Unit (' . $this->User_model->get_by_id($this->session->userdata('user_id'))->unit_kerja . ')' ?></span>
                    </div>
                </div>
                <a href="<?= base_url('auth/logout') ?>" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </aside>
        <main class="main-content">
            <header class="topbar">
                <button class="hamburger" id="hamburger">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="page-title"><?= $title ?></h1>
                <div class="topbar-right">
                    <a href="<?= base_url('admin/notifikasi') ?>" class="notif-bell" title="Notifikasi">
                        <i class="fas fa-bell"></i>
                        <?php if ($_notif_total > 0): ?>
                        <span class="notif-badge"><?= $_notif_total ?></span>
                        <?php endif; ?>
                    </a>
                    <span class="today-date">
                        <i class="fas fa-calendar-alt"></i>
                        <?php
                        $hari_en = date('l');
                        $hari_id = [
                            'Sunday' => 'Minggu',
                            'Monday' => 'Senin',
                            'Tuesday' => 'Selasa',
                            'Wednesday' => 'Rabu',
                            'Thursday' => 'Kamis',
                            'Friday' => 'Jumat',
                            'Saturday' => 'Sabtu'
                        ];
                        $bulan_en = date('F');
                        $bulan_id = [
                            'January' => 'Januari',
                            'February' => 'Februari',
                            'March' => 'Maret',
                            'April' => 'April',
                            'May' => 'Mei',
                            'June' => 'Juni',
                            'July' => 'Juli',
                            'August' => 'Agustus',
                            'September' => 'September',
                            'October' => 'Oktober',
                            'November' => 'November',
                            'December' => 'Desember'
                        ];
                        echo $hari_id[$hari_en] . ', ' . date('d') . ' ' . $bulan_id[$bulan_en] . ' ' . date('Y');
                        ?>
                    </span>
                </div>
            </header>
            <div class="content-wrapper">
                <?php if ($this->session->flashdata('success')): ?>
                    <script>document.addEventListener('DOMContentLoaded',()=>showPopup('success','<?= addslashes($this->session->flashdata("success")) ?>'));</script>
                <?php endif; ?>
                <?php if ($this->session->flashdata('error')): ?>
                    <script>document.addEventListener('DOMContentLoaded',()=>showPopup('error','<?= addslashes($this->session->flashdata("error")) ?>'));</script>
                <?php endif; ?>
                <?php $this->load->view($page); ?>
            </div>
        </main>
    </div>

    <?php else: ?>
    <!-- KARYAWAN LAYOUT -->
    <div class="layout-karyawan">
        <header class="karyawan-header">
            <div class="karyawan-header-left">
                <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo UMP" style="width: 32px; height: 32px; object-fit: contain; border-radius: 4px; margin-right: 12px;">
                <span class="header-brand" style="font-size: 16px;">Presensi Universitas Muhammadiyah Palu</span>
            </div>
            <nav class="karyawan-nav">
                <a href="<?= base_url('karyawan') ?>" class="nav-pill <?= $current_page === 'karyawan/dashboard' ? 'active' : '' ?>">
                    <i class="fas fa-home"></i>
                    <span>Beranda</span>
                </a>
                <?php if (in_array($this->session->userdata('role'), ['admin', 'admin_unit'])): ?>
                <a href="<?= base_url('admin') ?>" class="nav-pill" style="background: #1e88e5; color: white;">
                    <i class="fas fa-user-shield"></i>
                    <span>Panel Admin</span>
                </a>
                <?php endif; ?>
            </nav>
            <div class="karyawan-header-right">
                <a href="<?= base_url('karyawan/notifikasi') ?>" class="notif-bell" title="Notifikasi">
                    <i class="fas fa-bell"></i>
                    <?php if ($_notif_total > 0): ?>
                    <span class="notif-badge"><?= $_notif_total ?></span>
                    <?php endif; ?>
                </a>
                <div class="user-pill">
                    <i class="fas fa-user-circle"></i>
                    <span><?= $this->session->userdata('nama') ?></span>
                </div>
                <a href="<?= base_url('auth/logout') ?>" class="btn-logout-sm" title="Logout">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </header>
        <main class="karyawan-content">
            <?php if ($this->session->flashdata('success')): ?>
                <script>document.addEventListener('DOMContentLoaded',()=>showPopup('success','<?= addslashes($this->session->flashdata("success")) ?>'));</script>
            <?php endif; ?>
            <?php if ($this->session->flashdata('error')): ?>
                <script>document.addEventListener('DOMContentLoaded',()=>showPopup('error','<?= addslashes($this->session->flashdata("error")) ?>'));</script>
            <?php endif; ?>
            <?php $this->load->view($page); ?>
        </main>
    </div>
    <?php endif; ?>

    <!-- Custom Popup Modal -->
    <div class="popup-overlay" id="popupOverlay">
        <div class="popup-box" id="popupBox">
            <button class="popup-close-btn" onclick="closePopup()"><i class="fas fa-times"></i></button>
            <div class="popup-icon" id="popupIcon"></div>
            <h3 class="popup-title" id="popupTitle"></h3>
            <p class="popup-message" id="popupMessage"></p>
            <div class="popup-actions" id="popupActions">
                <button class="btn btn-primary popup-btn-ok" id="popupBtnOk">OK</button>
            </div>
            <div class="popup-progress" id="popupProgress"></div>
        </div>
    </div>

    <script src="<?= base_url('assets/js/app.js?v=' . filemtime(FCPATH . 'assets/js/app.js')) ?>"></script>
    <script>
    // === MODERN POPUP NOTIFICATION SYSTEM ===
    let popupAutoCloseTimer = null;

    function showPopup(type, message) {
        const overlay = document.getElementById('popupOverlay');
        const box = document.getElementById('popupBox');
        const icon = document.getElementById('popupIcon');
        const title = document.getElementById('popupTitle');
        const msg = document.getElementById('popupMessage');
        const actions = document.getElementById('popupActions');
        const progress = document.getElementById('popupProgress');

        // Reset progress bar animation
        progress.style.animation = 'none';
        void progress.offsetWidth; // trigger reflow
        progress.style.animation = 'popupProgress 4s linear forwards';

        box.className = 'popup-box popup-' + type;

        if (type === 'success') {
            icon.innerHTML = '<i class="fas fa-check-circle"></i>';
            title.textContent = 'Berhasil!';
        } else if (type === 'error') {
            icon.innerHTML = '<i class="fas fa-times-circle"></i>';
            title.textContent = 'Oops, Gagal!';
        } else if (type === 'warning') {
            icon.innerHTML = '<i class="fas fa-exclamation-triangle"></i>';
            title.textContent = 'Peringatan';
        } else {
            icon.innerHTML = '<i class="fas fa-question-circle"></i>';
            title.textContent = 'Konfirmasi';
        }

        msg.innerHTML = message;
        actions.innerHTML = '<button class="btn btn-primary popup-btn-ok" onclick="closePopup()">Mengerti</button>';
        overlay.classList.add('show');

        // Auto-close after 4 seconds (only for success/error, not confirm)
        if (type !== 'confirm') {
            if (popupAutoCloseTimer) clearTimeout(popupAutoCloseTimer);
            popupAutoCloseTimer = setTimeout(() => closePopup(), 4000);
        }
    }

    function closePopup() {
        document.getElementById('popupOverlay').classList.remove('show');
        if (popupAutoCloseTimer) {
            clearTimeout(popupAutoCloseTimer);
            popupAutoCloseTimer = null;
        }
    }

    function toggleDropdown(id) {
        var el = document.getElementById(id);
        var prev = el.previousElementSibling;
        if (el.classList.contains('show')) {
            el.classList.remove('show');
            prev.classList.remove('open');
        } else {
            el.classList.add('show');
            prev.classList.add('open');
        }
    }

    // Custom confirm replacement
    function showConfirm(message, onYes) {
        const overlay = document.getElementById('popupOverlay');
        const box = document.getElementById('popupBox');
        const icon = document.getElementById('popupIcon');
        const title = document.getElementById('popupTitle');
        const msg = document.getElementById('popupMessage');
        const actions = document.getElementById('popupActions');
        const progress = document.getElementById('popupProgress');

        // No auto-close for confirm dialogs
        progress.style.animation = 'none';

        box.className = 'popup-box popup-confirm';
        icon.innerHTML = '<i class="fas fa-question-circle"></i>';
        title.textContent = 'Konfirmasi';
        msg.textContent = message;

        actions.innerHTML =
            '<button class="btn btn-secondary popup-btn-cancel" onclick="closePopup()">Batal</button>' +
            '<button class="btn btn-primary popup-btn-ok" id="popupConfirmYes">Ya, Lanjutkan</button>';

        document.getElementById('popupConfirmYes').onclick = function() {
            closePopup();
            onYes();
        };

        overlay.classList.add('show');
    }

    // Close on overlay click
    document.getElementById('popupOverlay').addEventListener('click', function(e) {
        if (e.target === this) closePopup();
    });
    </script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- CSRF Auto-Injection Security Layer -->
    <script>
    (function() {
        var csrfName = '<?= $this->security->get_csrf_token_name() ?>';
        var csrfHash = '<?= $this->security->get_csrf_hash() ?>';

        function injectCsrf(form) {
            if (form && form.method && form.method.toUpperCase() === 'POST') {
                if (!form.querySelector('input[name="' + csrfName + '"]')) {
                    var input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = csrfName;
                    input.value = csrfHash;
                    form.appendChild(input);
                }
            }
        }

        // 1. Intercept standard submit event (delegated)
        document.addEventListener('submit', function(e) {
            var form = e.target;
            if (form && form.tagName === 'FORM') {
                injectCsrf(form);
            }
        });

        // 2. Intercept programmatic submit() calls
        var originalSubmit = HTMLFormElement.prototype.submit;
        HTMLFormElement.prototype.submit = function() {
            injectCsrf(this);
            originalSubmit.apply(this, arguments);
        };

        // 3. Inject into existing forms immediately
        function injectAll() {
            document.querySelectorAll('form[method="POST"], form[method="post"]').forEach(injectCsrf);
        }
        
        document.addEventListener('DOMContentLoaded', injectAll);
        injectAll(); // Also run immediately
    })();
    </script>
    <script>
        $(document).ready(function() {
            if ($('.select2').length > 0) {
                $('.select2').select2({
                    width: '100%'
                });
            }

            // Global AJAX CSRF injector for jQuery just in case
            $.ajaxPrefilter(function(options, originalOptions, jqXHR) {
                if (options.type && options.type.toUpperCase() === 'POST') {
                    var csrfName = '<?= $this->security->get_csrf_token_name() ?>';
                    var csrfHash = '<?= $this->security->get_csrf_hash() ?>';
                    
                    if (typeof options.data === 'string') {
                        if (options.data.indexOf(csrfName + '=') === -1) {
                            options.data += (options.data.length > 0 ? '&' : '') + csrfName + '=' + encodeURIComponent(csrfHash);
                        }
                    } else if (options.data instanceof FormData) {
                        if (!options.data.has(csrfName)) {
                            options.data.append(csrfName, csrfHash);
                        }
                    } else if (typeof options.data === 'object' && options.data !== null) {
                        options.data[csrfName] = csrfHash;
                    }
                }
            });
        });
    </script>
</body>
</html>
