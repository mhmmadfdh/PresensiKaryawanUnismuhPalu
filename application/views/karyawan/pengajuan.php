<!-- Unified Pengajuan Page -->
<!-- Unified Pengajuan Page -->
<style>
:root {
    --primary-color: #2e7d32;
    --primary-light: #e8f5e9;
    --secondary-color: #64748b;
    --bg-light: #f8fafc;
    --card-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    --border-radius: 16px;
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

body {
    background-color: var(--bg-light);
}

.pengajuan-page {
    max-width: 600px;
    margin: 0 auto;
    background: #fff;
    min-height: 100vh;
}

.status-tabs {
    display: flex;
    gap: 8px;
    padding: 12px 16px;
    background: #fff;
    overflow-x: auto;
    scrollbar-width: none;
    -ms-overflow-style: none;
}

.status-tabs::-webkit-scrollbar {
    display: none;
}

.nav-pill {
    flex: 0 0 auto;
    border: none;
    outline: none;
    padding: 10px 20px;
    border-radius: 25px;
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
    color: var(--secondary-color);
    background: #f1f5f9;
    transition: var(--transition);
}

.nav-pill.active {
    background: var(--primary-color);
    color: #fff;
    box-shadow: 0 4px 10px rgba(46, 125, 50, 0.2);
}

.status-sub-tabs {
    display: flex;
    overflow-x: auto;
    border-bottom: 1px solid #f1f5f9;
    background: #fff;
    white-space: nowrap;
    position: sticky;
    top: 55px;
    z-index: 10;
    scrollbar-width: none;
}

.status-sub-tabs::-webkit-scrollbar {
    display: none;
}

.sub-tab {
    background: none;
    border: none;
    padding: 16px 20px;
    font-weight: 700;
    color: #94a3b8;
    border-bottom: 3px solid transparent;
    cursor: pointer;
    font-size: 12px;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    transition: var(--transition);
}

.sub-tab.active {
    color: var(--primary-color);
    border-bottom-color: var(--primary-color);
}

/* Filter Section */
.filter-card {
    padding: 20px 16px;
    background: #fff;
    border-bottom: 1px solid #f1f5f9;
}

.filter-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-bottom: 16px;
}

@media (max-width: 380px) {
    .filter-grid {
        grid-template-columns: 1fr;
    }
}

.filter-item {
    position: relative;
}

.filter-item label {
    font-size: 10px;
    color: var(--secondary-color);
    font-weight: 800;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.filter-input {
    width: 100%;
    padding: 12px 12px 12px 40px;
    border: 1.5px solid #e2e8f0;
    border-radius: 14px;
    font-size: 13px;
    font-weight: 600;
    color: #1e293b;
    outline: none;
    background: #f8fafc;
    transition: var(--transition);
    appearance: none;
    -webkit-appearance: none;
}

.filter-input:focus {
    border-color: var(--primary-color);
    background: var(--primary-light);
    box-shadow: 0 0 0 4px var(--primary-light);
}

.filter-item-icon {
    position: absolute;
    left: 14px;
    top: 35px;
    color: var(--primary-color);
    font-size: 14px;
    pointer-events: none;
    z-index: 1;
}

/* Cards */
.resume-card {
    background: #fff;
    padding: 16px;
    border-radius: var(--border-radius);
    border: 1px solid #f1f5f9;
    box-shadow: var(--card-shadow);
    transition: var(--transition);
}

.pengajuan-item {
    background: #fff;
    border-radius: var(--border-radius);
    padding: 20px;
    margin-bottom: 16px;
    border: 1px solid #f1f5f9;
    box-shadow: var(--card-shadow);
    position: relative;
    overflow: hidden;
}

.pengajuan-item::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 4px;
    background: var(--primary-color);
    opacity: 0.5;
}

.resume-empty-state {
    text-align: center;
    padding: 80px 40px;
}

.resume-empty-state i {
    font-size: 90px;
    background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 24px;
}

.resume-empty-state p {
    color: var(--secondary-color);
    font-size: 15px;
    font-weight: 500;
}

/* FAB */
.fab-container {
    position: fixed;
    bottom: 40px;
    right: 25px;
    z-index: 999;
}

.fab-button {
    background: var(--primary-color);
    color: white;
    border: none;
    border-radius: 50%;
    width: 60px;
    height: 60px;
    font-size: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 25px rgba(46, 125, 50, 0.4);
    cursor: pointer;
    transition: var(--transition);
}

.fab-button:active {
    transform: scale(0.9);
}

/* Modal Styling */
.modal-overlay {
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(4px);
    display: none;
    align-items: flex-end; /* Mobile style: slide from bottom */
    justify-content: center;
    z-index: 1000;
}

@media (min-width: 600px) {
    .modal-overlay {
        align-items: center;
    }
}

.modal-overlay.show {
    display: flex;
}

.modal-card {
    background: #fff;
    width: 100%;
    max-width: 500px;
    border-radius: 24px 24px 0 0;
    overflow: hidden;
    animation: slideUp 0.4s cubic-bezier(0.16, 1, 0.3, 1);
}

@media (min-width: 600px) {
    .modal-card {
        border-radius: 24px;
    }
}

@keyframes slideUp {
    from { transform: translateY(100%); }
    to { transform: translateY(0); }
}

.modal-header {
    padding: 24px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-body {
    padding: 24px;
}

.type-selector {
    display: grid;
    grid-template-columns: 1fr;
    gap: 16px;
}

.type-btn {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 20px;
    border: 1.5px solid #f1f5f9;
    border-radius: 20px;
    cursor: pointer;
    background: #fff;
    transition: var(--transition);
}

.type-btn:active {
    background: var(--primary-light);
    border-color: var(--primary-color);
}

.type-btn i {
    font-size: 28px;
    color: var(--primary-color);
    background: var(--primary-light);
    padding: 12px;
    border-radius: 14px;
}

.type-btn div h4 {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
    color: #1e293b;
}

.type-btn div p {
    margin: 4px 0 0 0;
    font-size: 13px;
    color: var(--secondary-color);
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 700;
    font-size: 12px;
    color: #1e293b;
    text-transform: uppercase;
}

.form-control {
    width: 100%;
    padding: 14px;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    font-size: 14px;
    transition: var(--transition);
}

.form-control:focus {
    border-color: var(--primary-color);
    outline: none;
    box-shadow: 0 0 0 4px var(--primary-light);
}
</style>


<div class="pengajuan-page">
    <div class="page-header-card" style="display:flex; align-items:center; gap: 15px; margin-bottom: 16px;">
        <a href="<?= base_url('karyawan') ?>" class="btn-back"><i class="fas fa-arrow-left"></i></a>
        <h2 style="margin: 0; font-size: 18px; font-weight: 700; color: #0f172a;">Menu Pengajuan</h2>
    </div>

    <!-- Filter Tanggal -->
    <div class="filter-card">
        <form method="GET" action="<?= base_url('karyawan/pengajuan') ?>">
            <div class="filter-grid">
                <div class="filter-item">
                    <label><i class="far fa-calendar-alt"></i> Dari Tanggal</label>
                    <i class="fas fa-calendar-day filter-item-icon"></i>
                    <input type="date" name="dari" value="<?= isset($filter_dari) ? $filter_dari : '' ?>" class="filter-input">
                </div>
                <div class="filter-item">
                    <label><i class="far fa-calendar-check"></i> Sampai Tanggal</label>
                    <i class="fas fa-calendar-check filter-item-icon"></i>
                    <input type="date" name="sampai" value="<?= isset($filter_sampai) ? $filter_sampai : '' ?>" class="filter-input">
                </div>
            </div>
            <div style="display: flex; gap: 8px;">
                <button type="submit" class="btn btn-primary" style="flex: 1; padding: 14px; border-radius: 14px; font-size: 13px; font-weight: 800; background: var(--primary-color); border: none; color: #fff; box-shadow: 0 4px 12px rgba(46, 125, 50, 0.2); transition: var(--transition); display: flex; align-items: center; justify-content: center; gap: 8px;">
                    <i class="fas fa-filter"></i> Terapkan Filter
                </button>
                <?php if (!empty($filter_dari) || !empty($filter_sampai)): ?>
                    <a href="<?= base_url('karyawan/pengajuan') ?>" class="btn btn-secondary" style="padding: 14px 18px; border-radius: 14px; background: #f1f5f9; color: #475569; font-size: 13px; border: none; display: flex; align-items: center; transition: var(--transition);">
                        <i class="fas fa-times"></i>
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Main Tabs (Type Filter) -->
    <div class="status-tabs">
        <button class="nav-pill active" id="mainTabAll" onclick="filterByTipe('all')">SEMUA</button>
        <button class="nav-pill" id="mainTabCuti" onclick="filterByTipe('Cuti')">CUTI</button>
        <button class="nav-pill" id="mainTabDinas" onclick="filterByTipe('Dinas Luar')">DINAS</button>
    </div>

    <div class="status-sub-tabs">
        <button class="sub-tab active" onclick="switchSubTab('resume')" id="subResume">RINGKASAN</button>
        <button class="sub-tab" onclick="switchSubTab('menunggu')" id="subMenunggu">MENUNGGU (<?= $counts['menunggu'] ?>)</button>
        <button class="sub-tab" onclick="switchSubTab('disetujui')" id="subDisetujui">DISETUJUI (<?= $counts['disetujui'] ?>)</button>
        <button class="sub-tab" onclick="switchSubTab('ditolak')" id="subDitolak">DITOLAK (<?= $counts['ditolak'] ?>)</button>
    </div>

    <div class="content-container" style="padding-bottom: 100px;">
        <!-- Resume Content -->
        <div class="sub-content active" id="contentResume" style="padding: 16px;">
            <?php if (empty($resume)): ?>
                <div class="resume-empty-state">
                    <div style="background: #f8fafc; width: 120px; height: 120px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="fas fa-file-signature" style="font-size: 50px; margin-bottom: 0;"></i>
                    </div>
                    <p>Belum ada ringkasan pengajuan.</p>
                </div>
            <?php else: ?>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px;">
                    <?php 
                    $type_icons = [
                        'Cuti' => 'fas fa-calendar-times',
                        'Dinas Luar' => 'fas fa-briefcase',
                        'Koreksi Presensi' => 'fas fa-edit'
                    ];
                    foreach ($resume as $r): ?>
                        <div class="resume-card" style="border-left: 4px solid <?= $r->status === 'Disetujui' ? '#4caf50' : ($r->status === 'Ditolak' ? '#f44336' : '#ff9800') ?>;">
                            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px;">
                                <div style="color: var(--primary-color); background: var(--primary-light); padding: 8px; border-radius: 10px; font-size: 14px;">
                                    <i class="<?= $type_icons[$r->tipe] ?? 'fas fa-file' ?>"></i>
                                </div>
                                <span style="font-size: 10px; font-weight: 800; color: <?= $r->status === 'Disetujui' ? '#2e7d32' : ($r->status === 'Ditolak' ? '#d32f2f' : '#ed6c02') ?>; background: <?= $r->status === 'Disetujui' ? '#e8f5e9' : ($r->status === 'Ditolak' ? '#ffebee' : '#fff3e0') ?>; padding: 2px 6px; border-radius: 4px; text-transform: uppercase;">
                                    <?= $r->status ?>
                                </span>
                            </div>
                            <h4 style="margin: 0; font-size: 13px; color: #64748b; font-weight: 600;"><?= $r->tipe ?></h4>
                            <p style="margin: 4px 0 0 0; font-size: 18px; font-weight: 800; color: #1e293b;"><?= $r->total ?> <small style="font-weight: 500; font-size: 12px; color: #94a3b8;">Berkas</small></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- List Content (Menunggu, Disetujui, Ditolak) -->
        <?php foreach (['menunggu', 'disetujui', 'ditolak'] as $st): ?>
            <div class="sub-content" id="content<?= ucfirst($st) ?>" style="display: none; padding: 16px;">
                <?php if (empty($$st)): ?>
                    <div class="resume-empty-state">
                        <i class="fas fa-folder-open"></i>
                        <p>Tidak ada data pengajuan <?= $st ?>.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($$st as $p): ?>
                        <div class="pengajuan-item" data-tipe="<?= $p->tipe ?>" style="border-left: 4px solid <?= $st === 'disetujui' ? '#4caf50' : ($st === 'ditolak' ? '#f44336' : '#ff9800') ?>;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <span style="background: var(--primary-light); color: var(--primary-color); padding: 6px 12px; border-radius: 8px; font-size: 10px; font-weight: 800; text-transform: uppercase;">
                                        <?= $p->tipe ?>
                                    </span>
                                </div>
                                <span style="font-size: 11px; color: #94a3b8; font-weight: 600;">
                                    <i class="far fa-clock"></i> <?= date('d M Y', strtotime($p->created_at)) ?>
                                </span>
                            </div>
                            <div style="margin-bottom: 15px;">
                                <h4 style="margin: 0 0 6px 0; font-size: 16px; font-weight: 700; color: #1e293b;"><?= $p->jenis_sub_tipe ?></h4>
                                <div style="display: flex; flex-wrap: wrap; gap: 12px;">
                                    <div style="font-size: 13px; color: #64748b; display: flex; align-items: center; gap: 6px;">
                                        <i class="far fa-calendar-alt" style="color: var(--primary-color);"></i>
                                        <span><?= date('d M', strtotime($p->tanggal_mulai)) ?> <?= $p->tanggal_selesai ? ' - '.date('d M Y', strtotime($p->tanggal_selesai)) : '' ?></span>
                                    </div>
                                    <?php if ($p->lokasi): ?>
                                        <div style="font-size: 13px;">
                                            <a href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($p->lokasi) ?>" target="_blank" style="color: var(--primary-color); text-decoration: none; display: flex; align-items: center; gap: 6px;">
                                                <i class="fas fa-map-marker-alt"></i>
                                                <span><?= htmlspecialchars($p->lokasi) ?></span>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div style="margin-top: 12px; padding: 10px; background: #f8fafc; border-radius: 8px;">
                                    <p style="margin: 0; font-size: 13px; color: #475569; line-height: 1.5;">"<?= htmlspecialchars($p->alasan) ?>"</p>
                                </div>
                            </div>
                            <?php if ($p->keterangan_admin): ?>
                                <?php
                                    $note_bg = '#fff8e1';
                                    $note_border = '1px solid #ffe082';
                                    $note_accent = '4px solid #ffb300';
                                    $note_color = '#b78103';
                                    $note_icon = 'fa-comment-dots';
                                    
                                    if ($p->status === 'Disetujui') {
                                        $note_bg = '#e8f5e9';
                                        $note_border = '1px solid #c8e6c9';
                                        $note_accent = '4px solid #2e7d32';
                                        $note_color = '#1b5e20';
                                        $note_icon = 'fa-check-circle';
                                    } else if ($p->status === 'Ditolak') {
                                        $note_bg = '#ffebee';
                                        $note_border = '1px solid #ffcdd2';
                                        $note_accent = '4px solid #c62828';
                                        $note_color = '#b71c1c';
                                        $note_icon = 'fa-times-circle';
                                    }
                                ?>
                                <div style="background: <?= $note_bg ?>; padding: 12px 14px; border-radius: 8px; font-size: 13px; color: <?= $note_color ?>; border: <?= $note_border ?>; border-left: <?= $note_accent ?>; margin-top: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                                    <div style="font-weight: 700; margin-bottom: 4px; display: flex; align-items: center; gap: 6px;">
                                        <i class="fas <?= $note_icon ?>"></i> Catatan Admin:
                                    </div>
                                    <?= htmlspecialchars($p->keterangan_admin) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>


    <!-- FAB -->
    <div class="fab-container">
        <button class="fab-button" onclick="openModalSelection()">
            <i class="fas fa-plus"></i>
        </button>
    </div>
</div>

<!-- Modal Selection -->
<div class="modal-overlay" id="modalSelection">
    <div class="modal-card">
        <div class="modal-header">
            <h3 style="margin: 0; font-size: 18px;">Pilih Jenis Pengajuan</h3>
            <button onclick="closeModal('modalSelection')" style="background: none; border: none; font-size: 20px; color: #999; cursor: pointer;">&times;</button>
        </div>
        <div class="modal-body">
            <div class="type-selector">
                <div class="type-btn" onclick="openForm('Cuti')">
                    <i class="fas fa-calendar-times"></i>
                    <div>
                        <h4>Pengajuan Cuti</h4>
                        <p>Izin tidak bekerja (Tahunan, Sakit, dsb)</p>
                    </div>
                </div>
                <div class="type-btn" onclick="openForm('Dinas Luar')">
                    <i class="fas fa-briefcase"></i>
                    <div>
                        <h4>Dinas Luar</h4>
                        <p>Tugas di luar kantor / WFH</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Unified Form Modal -->
<div class="modal-overlay" id="modalForm">
    <div class="modal-card">
        <form action="<?= base_url('karyawan/tambah_pengajuan') ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="tipe" id="formTipe">
            <div class="modal-header">
                <h3 style="margin: 0; font-size: 18px;" id="formTitle">Form Pengajuan</h3>
                <button type="button" onclick="closeModal('modalForm')" style="background: none; border: none; font-size: 20px; color: #999; cursor: pointer;">&times;</button>
            </div>
            <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                <div class="form-group" id="groupSubTipe">
                    <label id="labelSubTipe">Jenis</label>
                    <select name="jenis_sub_tipe" class="form-control" id="selectSubTipe"></select>
                </div>
                <div class="form-row" style="display: flex; gap: 10px;">
                    <div class="form-group" style="flex: 1;">
                        <label id="labelTanggalMulai">Tanggal</label>
                        <input type="date" name="tanggal_mulai" class="form-control" required>
                    </div>
                    <div class="form-group" style="flex: 1;" id="groupTanggalSelesai">
                        <label>Sampai Tanggal</label>
                        <input type="date" name="tanggal_selesai" class="form-control">
                    </div>
                </div>
                <div class="form-group" id="groupLokasi" style="display: none;">
                    <label>Lokasi / Tujuan</label>
                    <input type="text" name="lokasi" class="form-control" placeholder="Lokasi kegiatan">
                </div>
                <div class="form-group">
                    <label>Alasan / Keterangan</label>
                    <textarea name="alasan" class="form-control" rows="3" placeholder="Jelaskan keperluan Anda..." required></textarea>
                </div>
                <div class="form-group">
                    <label>Bukti Pendukung <small>(Opsional, PDF/Image)</small></label>
                    <input type="file" name="bukti" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                </div>
            </div>
            <div class="modal-footer" style="padding: 20px; border-top: 1px solid #eee; text-align: right;">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalForm')" style="padding: 10px 20px; margin-right: 10px;">Batal</button>
                <button type="submit" class="btn btn-primary" style="padding: 10px 25px; background: #2e7d32; color: #fff; border: none; border-radius: 8px;">Kirim Pengajuan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function switchSubTab(st) {
        document.querySelectorAll('.sub-tab').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.sub-content').forEach(c => c.style.display = 'none');
        
        document.getElementById('sub' + st.charAt(0).toUpperCase() + st.slice(1)).classList.add('active');
        document.getElementById('content' + st.charAt(0).toUpperCase() + st.slice(1)).style.display = 'block';
    }

    function filterByTipe(tipe) {
        document.querySelectorAll('.status-tabs .nav-pill').forEach(b => {
            b.classList.remove('active');
        });
        
        const btnId = 'mainTab' + (tipe === 'all' ? 'All' : (tipe === 'Cuti' ? 'Cuti' : 'Dinas Luar' ? 'Dinas' : ''));
        const activeBtn = document.getElementById(btnId);
        if (activeBtn) activeBtn.classList.add('active');
        
        document.querySelectorAll('.pengajuan-item').forEach(item => {
            if (tipe === 'all' || item.getAttribute('data-tipe') === tipe) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
        
        const currentActiveSub = document.querySelector('.sub-tab.active').id;
        if (currentActiveSub === 'subResume') {
            switchSubTab('menunggu');
        }
    }

    function openModalSelection() {
        document.getElementById('modalSelection').classList.add('show');
    }

    function closeModal(id) {
        document.getElementById(id).classList.remove('show');
    }

    function openForm(tipe) {
        closeModal('modalSelection');
        document.getElementById('formTipe').value = tipe;
        document.getElementById('formTitle').textContent = 'Form ' + tipe;
        
        const select = document.getElementById('selectSubTipe');
        select.innerHTML = '';
        
        // Logic for fields based on type
        if (tipe === 'Cuti') {
            document.getElementById('labelSubTipe').textContent = 'Jenis Cuti';
            const options = ['TAHUNAN', 'BESAR', 'SAKIT', 'MELAHIRKAN', 'ALASAN PENTING', 'BERSAMA', 'DILUAR TANGGUNGAN NEGARA'];
            options.forEach(o => select.innerHTML += `<option value="${o}">${o}</option>`);
            document.getElementById('groupTanggalSelesai').style.display = 'block';
            document.getElementById('labelTanggalMulai').textContent = 'Tanggal Mulai';
            document.getElementById('groupLokasi').style.display = 'none';
        } else if (tipe === 'Dinas Luar') {
            document.getElementById('labelSubTipe').textContent = 'Kategori Dinas';
            const options = ['Dinas Luar Kota', 'Dinas Dalam Kota', 'Pelatihan / Seminar', 'WFH'];
            options.forEach(o => select.innerHTML += `<option value="${o}">${o}</option>`);
            document.getElementById('groupTanggalSelesai').style.display = 'block';
            document.getElementById('labelTanggalMulai').textContent = 'Tanggal Mulai';
            document.getElementById('groupLokasi').style.display = 'block';
        } else {
            document.getElementById('labelSubTipe').textContent = 'Jenis Koreksi';
            const options = ['Lupa Presensi Masuk', 'Lupa Presensi Pulang', 'Gangguan Jaringan', 'Sistem Bermasalah'];
            options.forEach(o => select.innerHTML += `<option value="${o}">${o}</option>`);
            document.getElementById('groupTanggalSelesai').style.display = 'none';
            document.getElementById('labelTanggalMulai').textContent = 'Tanggal Presensi';
            document.getElementById('groupLokasi').style.display = 'none';
        }
        
        document.getElementById('modalForm').classList.add('show');
    }

    // Default cleanup
    document.querySelectorAll('.status-tabs .nav-pill').forEach(b => {
        if (!b.classList.contains('active')) b.style.background = '#eee';
        else b.style.background = '#2e7d32', b.style.color = '#fff';
    });
</script>
