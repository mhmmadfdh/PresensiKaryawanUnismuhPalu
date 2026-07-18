<div class="admin-pengajuan-page">
    <!-- Panel Filter -->
    <div class="filter-card">
        <form method="GET" action="<?= base_url('admin/pengajuan') ?>" style="display: flex; gap: 16px; align-items: flex-end; flex-wrap: wrap;">
            <div style="flex: 1; min-width: 200px;">
                <label style="display: block; font-size: 12px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 6px;">Cari Nama Pegawai</label>
                <div class="search-box" style="max-width: none;">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" name="nama" list="pegawaiList" value="<?= isset($filter_nama) ? htmlspecialchars($filter_nama) : '' ?>" placeholder="Ketik nama..." autocomplete="off">
                    <datalist id="pegawaiList">
                        <?php foreach ($list_pegawai as $peg): ?>
                            <option value="<?= htmlspecialchars($peg->nama) ?>">
                        <?php endforeach; ?>
                    </datalist>
                </div>
            </div>
            <div style="flex: 0 0 160px;">
                <label style="display: block; font-size: 12px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 6px;">Dari Tanggal</label>
                <input type="date" name="dari" value="<?= isset($filter_dari) ? $filter_dari : '' ?>" class="form-control">
            </div>
            <div style="flex: 0 0 160px;">
                <label style="display: block; font-size: 12px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 6px;">Sampai Tanggal</label>
                <input type="date" name="sampai" value="<?= isset($filter_sampai) ? $filter_sampai : '' ?>" class="form-control">
            </div>
            <div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-filter"></i> Terapkan
                </button>
                <?php if (!empty($filter_nama) || !empty($filter_dari) || !empty($filter_sampai)): ?>
                    <a href="<?= base_url('admin/pengajuan') ?>" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Reset
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Filter Tabs -->
    <div class="pengajuan-tabs" style="display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap;">
        <button class="filter-tab active" onclick="filterPengajuan('all', this)">
            SEMUA (<?= count($list_pengajuan) ?>)
        </button>
        <button class="filter-tab tab-warning" onclick="filterPengajuan('Menunggu', this)">
            ⏳ MENUNGGU (<?= $count_menunggu ?>)
        </button>
        <button class="filter-tab tab-success" onclick="filterPengajuan('Disetujui', this)">
            ✅ DISETUJUI (<?= $count_disetujui ?>)
        </button>
        <button class="filter-tab tab-danger" onclick="filterPengajuan('Ditolak', this)">
            ❌ DITOLAK (<?= $count_ditolak ?>)
        </button>
    </div>

    <div class="table-card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Pegawai</th>
                        <th>Tipe</th>
                        <th>Tgl Pengajuan</th>
                        <th>Detail</th>
                        <th style="text-align: center;">Status</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($list_pengajuan)): ?>
                        <tr>
                            <td colspan="6" class="empty-state" style="padding: 40px;">Belum ada pengajuan masuk.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($list_pengajuan as $p): ?>
                            <tr class="pengajuan-row" data-status="<?= $p->status ?>">
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <div style="width: 32px; height: 32px; border-radius: 50%; background: #EFF6FF; color: #1E40AF; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px; flex-shrink: 0;">
                                            <?= substr($p->nama, 0, 1) ?>
                                        </div>
                                        <div>
                                            <div style="font-weight: 600; font-size: 13px; color: #1E293B;"><?= htmlspecialchars($p->nama) ?></div>
                                            <div style="font-size: 11px; color: #94A3B8;"><?= $p->unit_kerja ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php 
                                        $tipe_bg = $p->tipe === 'Cuti' ? '#FEF3C7' : '#DBEAFE';
                                        $tipe_color = $p->tipe === 'Cuti' ? '#D97706' : '#1D4ED8';
                                        $tipe_icon = $p->tipe === 'Cuti' ? 'fa-calendar-times' : 'fa-briefcase';
                                    ?>
                                    <span style="font-size: 11px; font-weight: 700; background: <?= $tipe_bg ?>; color: <?= $tipe_color ?>; padding: 4px 10px; border-radius: 6px; display: inline-block;">
                                        <i class="fas <?= $tipe_icon ?>"></i> <?= $p->tipe ?>
                                    </span>
                                    <div style="font-size: 11px; color: #64748B; margin-top: 4px;"><?= $p->jenis_sub_tipe ?></div>
                                </td>
                                <td>
                                    <div style="font-size: 13px; font-weight: 500; color: #334155;"><?= date('d/m/Y', strtotime($p->tanggal_mulai)) ?></div>
                                    <?php if ($p->tanggal_selesai): ?>
                                        <div style="font-size: 11px; color: #94A3B8;">s/d <?= date('d/m/Y', strtotime($p->tanggal_selesai)) ?></div>
                                    <?php endif; ?>
                                    <div style="font-size: 11px; color: #CBD5E1; margin-top: 2px;">
                                        <i class="fas fa-clock"></i> <?= date('d M Y, H:i', strtotime($p->created_at)) ?>
                                    </div>
                                </td>
                                <td style="max-width: 260px;">
                                    <?php if ($p->alasan): ?>
                                    <div style="font-size: 12px; color: #475569; margin-bottom: 6px; line-height: 1.5;" title="<?= htmlspecialchars($p->alasan) ?>">
                                        <i class="fas fa-comment-alt" style="color: #94A3B8; margin-right: 4px;"></i>
                                        <?= htmlspecialchars(mb_strimwidth($p->alasan, 0, 80, '...')) ?>
                                    </div>
                                    <?php endif; ?>

                                    <?php if ($p->lokasi): ?>
                                        <div style="margin-bottom: 6px; display: flex; gap: 6px; flex-wrap: wrap;">
                                            <a href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($p->lokasi) ?>" target="_blank" 
                                               style="display: inline-flex; align-items: center; gap: 4px; background: #DBEAFE; color: #1D4ED8; padding: 3px 8px; border-radius: 6px; font-size: 11px; text-decoration: none; font-weight: 600;">
                                                <i class="fas fa-map-marked-alt"></i> Peta
                                            </a>
                                            <button type="button" onclick="toggleMap(<?= htmlspecialchars(json_encode('map_' . $p->id), ENT_QUOTES, 'UTF-8') ?>)" 
                                               style="display: inline-flex; align-items: center; gap: 4px; background: #FEF3C7; color: #D97706; padding: 3px 8px; border-radius: 6px; font-size: 11px; font-weight: 600; border: none; cursor: pointer;">
                                                <i class="fas fa-map"></i> Embed
                                            </button>
                                        </div>
                                        <div id="map_<?= $p->id ?>" style="display: none; margin-top: 6px; border-radius: 10px; overflow: hidden; border: 1px solid #E2E8F0;">
                                            <iframe 
                                                width="100%" height="180" style="border:0; border-radius: 10px;"
                                                loading="lazy" allowfullscreen
                                                src="https://maps.google.com/maps?q=<?= urlencode($p->lokasi) ?>&z=15&output=embed">
                                            </iframe>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (isset($p->bukti) && $p->bukti): ?>
                                        <div>
                                            <a href="<?= base_url('uploads/pengajuan/' . $p->bukti) ?>" target="_blank" style="color: #1D4ED8; font-size: 11px; text-decoration: none; font-weight: 600;">
                                                <i class="fas fa-file-alt"></i> Lihat Bukti
                                            </a>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (isset($p->keterangan_admin) && $p->keterangan_admin): ?>
                                        <div style="background: #F8FAFC; padding: 8px 12px; border-radius: 8px; margin-top: 6px; font-size: 12px; border-left: 3px solid <?= $p->status === 'Ditolak' ? '#EF4444' : '#10B981' ?>;">
                                            <strong style="color: #475569;"><i class="fas fa-user-shield"></i> Admin:</strong>
                                            <span style="color: #334155;"><?= htmlspecialchars($p->keterangan_admin) ?></span>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align: center;">
                                    <?php 
                                        $status_style = 'background: #FEF3C7; color: #D97706;';
                                        $status_icon = '⏳';
                                        if ($p->status === 'Disetujui') { $status_style = 'background: #D1FAE5; color: #059669;'; $status_icon = '✅'; }
                                        if ($p->status === 'Ditolak') { $status_style = 'background: #FEE2E2; color: #DC2626;'; $status_icon = '❌'; }
                                    ?>
                                    <span style="font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 20px; <?= $status_style ?> display: inline-block;">
                                        <?= $status_icon ?> <?= strtoupper($p->status) ?>
                                    </span>
                                </td>
                                <td style="text-align: center;">
                                    <?php if ($p->status === 'Menunggu'): ?>
                                        <div class="table-actions" style="justify-content: center;">
                                            <button type="button" onclick="openProcessModal(<?= htmlspecialchars(json_encode($p->id), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($p->nama), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($p->tipe), ENT_QUOTES, 'UTF-8') ?>, 'Disetujui')" class="btn-action btn-approve" title="Setujui">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            <button type="button" onclick="openProcessModal(<?= htmlspecialchars(json_encode($p->id), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($p->nama), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($p->tipe), ENT_QUOTES, 'UTF-8') ?>, 'Ditolak')" class="btn-action btn-delete" title="Tolak">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    <?php else: ?>
                                        <span style="color: #94A3B8; font-size: 12px;"><i class="fas fa-check-double"></i> Selesai</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Process Modal -->
<div class="modal-overlay" id="modalProcess">
    <div class="modal-box" style="max-width: 450px;">
        <form action="<?= base_url('admin/proses_pengajuan') ?>" method="POST">
            <input type="hidden" name="id" id="processId">
            <div class="modal-header">
                <h3><i class="fas fa-gavel" style="color: var(--primary);"></i> Proses Pengajuan</h3>
                <button type="button" class="modal-close" onclick="closeProcessModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <p style="margin-bottom: 16px; font-size: 14px; color: #64748B;">
                    Pengajuan <strong id="processTipe" style="color: var(--primary);"></strong> dari <strong id="processNama" style="color: #1E293B;"></strong>
                </p>
                <div class="form-group">
                    <label><i class="fas fa-gavel"></i> Keputusan</label>
                    <select name="status" id="selectStatus" class="form-control" required onchange="updateModalStyle()">
                        <option value="Disetujui">✅ Setujui Pengajuan</option>
                        <option value="Ditolak">❌ Tolak Pengajuan</option>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label><i class="fas fa-comment-dots"></i> Keterangan <small style="color: #94A3B8;">(Wajib jika ditolak)</small></label>
                    <textarea name="keterangan_admin" rows="3" class="form-control" placeholder="Catatan untuk pegawai..." style="resize: vertical;"></textarea>
                </div>
            </div>
            <div style="padding: 16px 24px; border-top: 1px solid #E2E8F0; text-align: right; display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" onclick="closeProcessModal()" class="btn btn-secondary">Batal</button>
                <button type="submit" id="btnSubmitProcess" class="btn btn-success">
                    <i class="fas fa-check"></i> Setujui Pengajuan
                </button>
            </div>
        </form>
    </div>
</div>

<style>
.pengajuan-tabs .filter-tab {
    padding: 8px 18px;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    cursor: pointer;
    font-weight: 700;
    font-size: 12px;
    background: #FFFFFF;
    color: #64748B;
    transition: all 0.2s;
    text-transform: uppercase;
    letter-spacing: 0.03em;
}
.pengajuan-tabs .filter-tab:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}
.pengajuan-tabs .filter-tab.active {
    background: var(--primary);
    color: #FFFFFF;
    border-color: var(--primary);
    box-shadow: 0 4px 12px rgba(30, 64, 175, 0.25);
}
.pengajuan-tabs .filter-tab.tab-warning { border-color: #FCD34D; color: #D97706; }
.pengajuan-tabs .filter-tab.tab-success { border-color: #6EE7B7; color: #059669; }
.pengajuan-tabs .filter-tab.tab-danger { border-color: #FCA5A5; color: #DC2626; }
.pengajuan-row:hover { background: #F8FAFC; }
</style>

<script>
function openProcessModal(id, nama, tipe, status) {
    document.getElementById('processId').value = id;
    document.getElementById('processNama').textContent = nama;
    document.getElementById('processTipe').textContent = tipe;
    if (status) {
        document.getElementById('selectStatus').value = status;
    }
    document.getElementById('modalProcess').classList.add('show');
    updateModalStyle();
}

function closeProcessModal() {
    document.getElementById('modalProcess').classList.remove('show');
}

document.getElementById('modalProcess').addEventListener('click', function(e) {
    if (e.target === this) closeProcessModal();
});

function updateModalStyle() {
    var sel = document.getElementById('selectStatus');
    var btn = document.getElementById('btnSubmitProcess');
    if (sel.value === 'Ditolak') {
        btn.className = 'btn btn-danger';
        btn.innerHTML = '<i class="fas fa-times"></i> Tolak Pengajuan';
    } else {
        btn.className = 'btn btn-success';
        btn.innerHTML = '<i class="fas fa-check"></i> Setujui Pengajuan';
    }
}

function filterPengajuan(status, btn) {
    document.querySelectorAll('.filter-tab').forEach(function(b) {
        b.classList.remove('active');
    });
    btn.classList.add('active');

    document.querySelectorAll('.pengajuan-row').forEach(function(row) {
        if (status === 'all' || row.getAttribute('data-status') === status) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function toggleMap(mapId) {
    var el = document.getElementById(mapId);
    if (el.style.display === 'none') {
        el.style.display = 'block';
    } else {
        el.style.display = 'none';
    }
}
</script>
