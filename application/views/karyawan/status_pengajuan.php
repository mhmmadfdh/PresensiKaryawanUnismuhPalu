<!-- Status Pengajuan Karyawan -->
<style>
.status-sub-tabs {
    display: flex;
    overflow-x: auto;
    border-bottom: 1px solid #eee;
    background: #fff;
    white-space: nowrap;
}
.status-sub-tabs::-webkit-scrollbar {
    display: none;
}
.sub-tab {
    background: none;
    border: none;
    padding: 15px 20px;
    font-weight: 600;
    color: #999;
    border-bottom: 3px solid transparent;
    cursor: pointer;
    font-size: 13px;
    text-transform: uppercase;
}
.sub-tab.active {
    color: #2e7d32;
    border-bottom-color: #2e7d32;
}
.resume-empty-state {
    text-align: center;
    padding: 60px 20px;
}
.resume-empty-state i {
    font-size: 80px;
    color: #cbd5e1;
    margin-bottom: 20px;
}
.resume-empty-state p {
    color: #64748b;
    font-size: 16px;
    font-weight: 500;
}
.fab-container {
    position: fixed;
    bottom: 90px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 999;
}
.fab-button {
    background: #2e7d32;
    color: white;
    border: none;
    border-radius: 50%;
    width: 65px;
    height: 65px;
    font-size: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 15px rgba(46, 125, 50, 0.4);
    cursor: pointer;
    text-decoration: none;
    transition: transform 0.2s;
}
.fab-button:hover {
    transform: translateX(-50%) scale(1.05);
    color: white;
}
</style>
<div class="status-pengajuan-page">
    <div class="page-header-card" style="display:flex; align-items:center; gap: 15px; margin-bottom: 16px;">
        <a href="<?= base_url('karyawan') ?>" class="btn-back"><i class="fas fa-arrow-left"></i></a>
        <h2 style="margin: 0; font-size: 18px; font-weight: 700; color: #0f172a;">Status Pengajuan</h2>
    </div>

    <!-- Tab Navigation -->
    <div class="status-tabs">
        <button class="status-tab active" onclick="switchTab('cuti')" id="tabCuti">
            <i class="fas fa-calendar-check"></i> Cuti
        </button>
        <button class="status-tab" onclick="switchTab('dinas')" id="tabDinas">
            <i class="fas fa-briefcase"></i> Dinas Luar
        </button>
    </div>

    <!-- ============ CUTI SECTION ============ -->
    <div class="status-content" id="contentCuti">
        <!-- Sub Tabs -->
        <div class="status-sub-tabs">
            <button class="sub-tab active" onclick="switchSubTab('cuti', 'resume')" id="subCutiResume">RESUME</button>
            <button class="sub-tab" onclick="switchSubTab('cuti', 'menunggu')" id="subCutiMenunggu">
                MENUNGGU(<?= $cuti_counts['menunggu'] ?>)
            </button>
            <button class="sub-tab" onclick="switchSubTab('cuti', 'disetujui')" id="subCutiDisetujui">
                DISETUJUI(<?= $cuti_counts['disetujui'] ?>)
            </button>
            <button class="sub-tab" onclick="switchSubTab('cuti', 'ditolak')" id="subCutiDitolak">
                DITOLAK(<?= $cuti_counts['ditolak'] ?>)
            </button>
        </div>

        <!-- Resume Cuti -->
        <div class="sub-content active" id="cutiResume">
            <div class="resume-list" style="padding-top: 15px;">
                <?php if (empty($cuti_resume)): ?>
                <div class="resume-empty-state">
                    <i class="fas fa-folder-open"></i>
                    <p>It's empty in here.</p>
                </div>
                <?php else: ?>
                <?php 
                $cuti_icons = [
                    'TAHUNAN' => 'fas fa-plane',
                    'BESAR' => 'fas fa-suitcase',
                    'SAKIT' => 'fas fa-medkit',
                    'MELAHIRKAN' => 'fas fa-baby',
                    'ALASAN PENTING' => 'fas fa-exclamation-circle'
                ];
                foreach ($cuti_resume as $cr): ?>
                <div class="resume-item">
                    <div class="resume-item-icon">
                        <i class="<?= $cuti_icons[$cr->jenis_cuti] ?? 'fas fa-file' ?>"></i>
                    </div>
                    <div class="resume-item-info">
                        <h4><?= htmlspecialchars($cr->jenis_cuti) ?></h4>
                        <p>Jumlah Cuti: <strong><?= $cr->jumlah ?></strong></p>
                    </div>
                    <span class="resume-item-count <?= $cr->jumlah > 0 ? 'has-count' : '' ?>"><?= $cr->jumlah ?></span>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="sub-content" id="cutiMenunggu">
            <?php if (empty($cuti_menunggu)): ?>
            <div class="resume-empty-state">
                <i class="fas fa-folder-open"></i>
                <p>It's empty in here.</p>
            </div>
            <?php else: ?>
            <?php foreach ($cuti_menunggu as $c): ?>
            <div class="riwayat-item">
                <div class="riwayat-item-header">
                    <span class="riwayat-jenis"><?= htmlspecialchars($c->jenis_cuti) ?></span>
                    <span class="riwayat-status status-menunggu">Menunggu</span>
                </div>
                <div class="riwayat-item-body">
                    <p><i class="fas fa-calendar"></i> <?= date('d M Y', strtotime($c->tanggal_mulai)) ?> - <?= date('d M Y', strtotime($c->tanggal_selesai)) ?></p>
                    <?php if ($c->keterangan): ?>
                    <p class="riwayat-keterangan"><i class="fas fa-comment"></i> <?= htmlspecialchars($c->keterangan) ?></p>
                    <?php endif; ?>
                    <p class="riwayat-date"><i class="fas fa-clock"></i> <?= date('d M Y H:i', strtotime($c->created_at)) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="sub-content" id="cutiDisetujui">
            <?php if (empty($cuti_disetujui)): ?>
            <div class="resume-empty-state">
                <i class="fas fa-folder-open"></i>
                <p>It's empty in here.</p>
            </div>
            <?php else: ?>
            <?php foreach ($cuti_disetujui as $c): ?>
            <div class="riwayat-item">
                <div class="riwayat-item-header">
                    <span class="riwayat-jenis"><?= htmlspecialchars($c->jenis_cuti) ?></span>
                    <span class="riwayat-status status-disetujui">Disetujui</span>
                </div>
                <div class="riwayat-item-body">
                    <p><i class="fas fa-calendar"></i> <?= date('d M Y', strtotime($c->tanggal_mulai)) ?> - <?= date('d M Y', strtotime($c->tanggal_selesai)) ?></p>
                    <?php if ($c->keterangan): ?>
                    <p class="riwayat-keterangan"><i class="fas fa-comment"></i> <?= htmlspecialchars($c->keterangan) ?></p>
                    <?php endif; ?>
                    <p class="riwayat-date"><i class="fas fa-clock"></i> <?= date('d M Y H:i', strtotime($c->created_at)) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="sub-content" id="cutiDitolak">
            <?php if (empty($cuti_ditolak)): ?>
            <div class="resume-empty-state">
                <i class="fas fa-folder-open"></i>
                <p>It's empty in here.</p>
            </div>
            <?php else: ?>
            <?php foreach ($cuti_ditolak as $c): ?>
            <div class="riwayat-item">
                <div class="riwayat-item-header">
                    <span class="riwayat-jenis"><?= htmlspecialchars($c->jenis_cuti) ?></span>
                    <span class="riwayat-status status-ditolak">Ditolak</span>
                </div>
                <div class="riwayat-item-body">
                    <p><i class="fas fa-calendar"></i> <?= date('d M Y', strtotime($c->tanggal_mulai)) ?> - <?= date('d M Y', strtotime($c->tanggal_selesai)) ?></p>
                    <?php if ($c->keterangan): ?>
                    <p class="riwayat-keterangan"><i class="fas fa-comment"></i> <?= htmlspecialchars($c->keterangan) ?></p>
                    <?php endif; ?>
                    <p class="riwayat-date"><i class="fas fa-clock"></i> <?= date('d M Y H:i', strtotime($c->created_at)) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- ============ DINAS SECTION ============ -->
    <div class="status-content" id="contentDinas" style="display: none;">
        <div class="status-sub-tabs">
            <button class="sub-tab active" onclick="switchSubTab('dinas', 'resume')" id="subDinasResume">RESUME</button>
            <button class="sub-tab" onclick="switchSubTab('dinas', 'menunggu')" id="subDinasMenunggu">
                MENUNGGU(<?= $dinas_counts['menunggu'] ?>)
            </button>
            <button class="sub-tab" onclick="switchSubTab('dinas', 'disetujui')" id="subDinasDisetujui">
                DISETUJUI(<?= $dinas_counts['disetujui'] ?>)
            </button>
            <button class="sub-tab" onclick="switchSubTab('dinas', 'ditolak')" id="subDinasDitolak">
                DITOLAK(<?= $dinas_counts['ditolak'] ?>)
            </button>
        </div>

        <!-- Resume Dinas -->
        <div class="sub-content active" id="dinasResume">
            <div class="resume-list" style="padding-top: 15px;">
                <?php if (empty($dinas_resume)): ?>
                <div class="resume-empty-state">
                    <i class="fas fa-folder-open"></i>
                    <p>It's empty in here.</p>
                </div>
                <?php else: ?>
                <?php 
                $dinas_icons = [
                    'Dinas Luar Full' => 'fas fa-plane-departure',
                    'Dinas Luar Setengah Hari' => 'fas fa-building',
                    'Dinas luar full' => 'fas fa-plane-departure',
                    'Dinas luar masuk kerja' => 'fas fa-door-open',
                    'Masuk kerja dinas luar' => 'fas fa-door-closed',
                    'WFH' => 'fas fa-home'
                ];
                foreach ($dinas_resume as $dr): ?>
                <div class="resume-item">
                    <div class="resume-item-icon">
                        <i class="<?= $dinas_icons[$dr->tipe_dinas] ?? 'fas fa-briefcase' ?>"></i>
                    </div>
                    <div class="resume-item-info">
                        <h4><?= htmlspecialchars($dr->tipe_dinas) ?></h4>
                        <p>Jumlah Dinas: <strong><?= $dr->jumlah ?></strong></p>
                    </div>
                    <span class="resume-item-count <?= $dr->jumlah > 0 ? 'has-count' : '' ?>"><?= $dr->jumlah ?></span>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="sub-content" id="dinasMenunggu">
            <?php if (empty($dinas_menunggu)): ?>
            <div class="resume-empty-state">
                <i class="fas fa-folder-open"></i>
                <p>It's empty in here.</p>
            </div>
            <?php else: ?>
            <?php foreach ($dinas_menunggu as $d): ?>
            <div class="riwayat-item">
                <div class="riwayat-item-header">
                    <span class="riwayat-jenis"><?= htmlspecialchars($d->tipe_dinas) ?></span>
                    <span class="riwayat-status status-menunggu">Menunggu</span>
                </div>
                <div class="riwayat-item-body">
                    <p><i class="fas fa-calendar"></i> <?= date('d M Y', strtotime($d->tanggal_mulai)) ?> - <?= date('d M Y', strtotime($d->tanggal_selesai)) ?></p>
                    <?php if ($d->jam_mulai && $d->jam_selesai): ?>
                    <p><i class="fas fa-clock"></i> <?= date('H:i', strtotime($d->jam_mulai)) ?> - <?= date('H:i', strtotime($d->jam_selesai)) ?></p>
                    <?php endif; ?>
                    <?php if ($d->latitude && $d->longitude): ?>
                    <p><i class="fas fa-map-marker-alt"></i> <?= $d->latitude ?>, <?= $d->longitude ?></p>
                    <?php endif; ?>
                    <?php if ($d->keterangan): ?>
                    <p class="riwayat-keterangan"><i class="fas fa-comment"></i> <?= htmlspecialchars($d->keterangan) ?></p>
                    <?php endif; ?>
                    <p class="riwayat-date"><i class="fas fa-clock"></i> <?= date('d M Y H:i', strtotime($d->created_at)) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="sub-content" id="dinasDisetujui">
            <?php if (empty($dinas_disetujui)): ?>
            <div class="resume-empty-state">
                <i class="fas fa-folder-open"></i>
                <p>It's empty in here.</p>
            </div>
            <?php else: ?>
            <?php foreach ($dinas_disetujui as $d): ?>
            <div class="riwayat-item">
                <div class="riwayat-item-header">
                    <span class="riwayat-jenis"><?= htmlspecialchars($d->tipe_dinas) ?></span>
                    <span class="riwayat-status status-disetujui">Disetujui</span>
                </div>
                <div class="riwayat-item-body">
                    <p><i class="fas fa-calendar"></i> <?= date('d M Y', strtotime($d->tanggal_mulai)) ?> - <?= date('d M Y', strtotime($d->tanggal_selesai)) ?></p>
                    <?php if ($d->keterangan): ?>
                    <p class="riwayat-keterangan"><i class="fas fa-comment"></i> <?= htmlspecialchars($d->keterangan) ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="sub-content" id="dinasDitolak">
            <?php if (empty($dinas_ditolak)): ?>
            <div class="resume-empty-state">
                <i class="fas fa-folder-open"></i>
                <p>It's empty in here.</p>
            </div>
            <?php else: ?>
            <?php foreach ($dinas_ditolak as $d): ?>
            <div class="riwayat-item">
                <div class="riwayat-item-header">
                    <span class="riwayat-jenis"><?= htmlspecialchars($d->tipe_dinas) ?></span>
                    <span class="riwayat-status status-ditolak">Ditolak</span>
                </div>
                <div class="riwayat-item-body">
                    <p><i class="fas fa-calendar"></i> <?= date('d M Y', strtotime($d->tanggal_mulai)) ?> - <?= date('d M Y', strtotime($d->tanggal_selesai)) ?></p>
                    <?php if ($d->keterangan): ?>
                    <p class="riwayat-keterangan"><i class="fas fa-comment"></i> <?= htmlspecialchars($d->keterangan) ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Floating Action Button -->
    <div class="fab-container">
        <!-- Default goes to cuti, we can make it dynamic based on the active main tab if needed, but for simplicity we can link to a general request page or cuti -->
        <a href="<?= base_url('karyawan/cuti') ?>" class="fab-button" id="fabLink">
            <i class="fas fa-plus"></i>
        </a>
    </div>
</div>

<script>
function switchTab(type) {
    // Toggle main tabs
    document.getElementById('tabCuti').classList.toggle('active', type === 'cuti');
    document.getElementById('tabDinas').classList.toggle('active', type === 'dinas');
    document.getElementById('contentCuti').style.display = type === 'cuti' ? '' : 'none';
    document.getElementById('contentDinas').style.display = type === 'dinas' ? '' : 'none';
    
    var fabLink = document.getElementById('fabLink');
    if (fabLink) {
        fabLink.href = type === 'cuti' ? '<?= base_url('karyawan/cuti') ?>' : '<?= base_url('karyawan/dinas_luar') ?>';
    }
}

function switchSubTab(type, sub) {
    var prefix = type === 'cuti' ? 'Cuti' : 'Dinas';
    var subs = ['resume', 'menunggu', 'disetujui', 'ditolak'];
    subs.forEach(function(s) {
        var tabId = 'sub' + prefix + s.charAt(0).toUpperCase() + s.slice(1);
        var contentId = type + s.charAt(0).toUpperCase() + s.slice(1);
        var tab = document.getElementById(tabId);
        var content = document.getElementById(contentId);
        if (tab) tab.classList.toggle('active', s === sub);
        if (content) content.classList.toggle('active', s === sub);
    });
}
</script>
