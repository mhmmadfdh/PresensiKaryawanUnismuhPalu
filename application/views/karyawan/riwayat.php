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

.riwayat-page {
    max-width: 600px;
    margin: 0 auto;
    background: #fff;
    min-height: 100vh;
}

.sticky-header {
    position: sticky;
    top: 0;
    z-index: 100;
    background: #fff;
    padding: 16px;
    border-bottom: 1px solid #f1f5f9;
}

.header-top {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 16px;
}

.header-top h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 800;
    color: #1e293b;
}

.filter-grid {
    display: grid;
    grid-template-columns: 1fr 1fr auto;
    gap: 8px;
    align-items: center;
}

.filter-select {
    width: 100%;
    padding: 10px 12px;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    font-size: 13px;
    font-weight: 600;
    color: #334155;
    outline: none;
    background: #f8fafc;
    transition: var(--transition);
}

.btn-filter {
    background: var(--primary-color);
    color: #fff;
    border: none;
    border-radius: 12px;
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 4px 10px rgba(46, 125, 50, 0.2);
}

.stats-container {
    padding: 16px;
    background: #f8fafc;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
}

.stat-card {
    background: #fff;
    padding: 16px;
    border-radius: 16px;
    border: 1px solid #f1f5f9;
    box-shadow: 0 2px 8px rgba(0,0,0,0.02);
}

.stat-header {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 8px;
}

.stat-icon {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
}

.stat-label {
    font-size: 11px;
    font-weight: 800;
    color: var(--secondary-color);
    text-transform: uppercase;
}

.stat-value {
    font-size: 20px;
    font-weight: 800;
    color: #1e293b;
}

.stat-value small {
    font-size: 11px;
    font-weight: 500;
    color: #94a3b8;
}

.list-section {
    padding: 16px;
}

.section-title {
    font-size: 12px;
    font-weight: 800;
    color: var(--secondary-color);
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.log-card {
    background: #fff;
    border-radius: 16px;
    padding: 16px;
    margin-bottom: 12px;
    border: 1px solid #f1f5f9;
    box-shadow: var(--card-shadow);
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.log-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.log-date {
    display: flex;
    flex-direction: column;
}

.date-text {
    font-size: 14px;
    font-weight: 800;
    color: #1e293b;
}

.day-text {
    font-size: 11px;
    color: var(--secondary-color);
    font-weight: 600;
}

.log-status-badges {
    display: flex;
    gap: 6px;
}

.badge-log {
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
}

.badge-hadir { background: #dcfce7; color: #166534; }
.badge-alpa { background: #fee2e2; color: #991b1b; }
.badge-libur { background: #f1f5f9; color: #64748b; }

.log-body {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

.info-item {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.info-label {
    font-size: 10px;
    color: var(--secondary-color);
    font-weight: 700;
    text-transform: uppercase;
}

.info-value {
    font-size: 13px;
    font-weight: 700;
    color: #334155;
}

.log-footer {
    padding-top: 12px;
    border-top: 1px solid #f1f5f9;
}

.infraction-list {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.infraction-tag {
    font-size: 10px;
    font-weight: 700;
    color: #ef4444;
    background: #fee2e2;
    padding: 2px 8px;
    border-radius: 4px;
    display: flex;
    align-items: center;
    gap: 4px;
}

.empty-logs {
    text-align: center;
    padding: 40px;
    color: #94a3b8;
}

/* Specific for Libur/Keterangan Lain */
.full-width-info {
    grid-column: span 2;
    background: #f8fafc;
    padding: 8px 12px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    color: var(--primary-color);
}
</style>

<div class="riwayat-page">
    <div class="sticky-header">
        <div class="header-top" style="display: flex; align-items: center; gap: 15px;">
            <a href="<?= base_url('karyawan') ?>" class="btn-back"><i class="fas fa-arrow-left"></i></a>
            <h3 style="margin: 0; font-size: 18px; font-weight: 700; color: #0f172a;">Ringkasan Bulanan</h3>
        </div>
        
        <form method="GET" action="<?= base_url('karyawan/riwayat') ?>">
            <div class="filter-grid">
                <select name="bulan" class="filter-select">
                    <?php
                    $nama_bulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                    for ($i = 1; $i <= 12; $i++): ?>
                        <option value="<?= $i ?>" <?= $bulan == $i ? 'selected' : '' ?>><?= $nama_bulan[$i] ?></option>
                    <?php endfor; ?>
                </select>
                <select name="tahun" class="filter-select">
                    <?php for ($y = date('Y'); $y >= date('Y') - 3; $y--): ?>
                        <option value="<?= $y ?>" <?= $tahun == $y ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
                <button type="submit" class="btn-filter">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- Statistik -->
    <?php if(isset($statistik)): ?>
    <div class="stats-container">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon" style="background: #f1f5f9; color: #64748b;"><i class="fas fa-bullseye"></i></div>
                    <span class="stat-label">Target</span>
                </div>
                <div class="stat-value"><?= $statistik['target'] ?><small> Hari</small></div>
            </div>
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon" style="background: #dcfce7; color: #166534;"><i class="fas fa-user-check"></i></div>
                    <span class="stat-label">Hadir</span>
                </div>
                <div class="stat-value" style="color: #16a34a;"><?= $statistik['hadir'] ?><small> Hari</small></div>
            </div>
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon" style="background: #fee2e2; color: #991b1b;"><i class="fas fa-user-times"></i></div>
                    <span class="stat-label">Alpa</span>
                </div>
                <div class="stat-value" style="color: #dc2626;"><?= $statistik['alpa'] ?><small> Hari</small></div>
            </div>
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon" style="background: #fff3e0; color: #ed6c02;"><i class="fas fa-calendar-day"></i></div>
                    <span class="stat-label">Cuti</span>
                </div>
                <div class="stat-value" style="color: #d97706;"><?= $statistik['cuti'] ?><small> Hari</small></div>
            </div>
            <div class="stat-card" style="grid-column: span 2; display: flex; align-items: center; justify-content: space-between;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div class="stat-icon" style="background: #e0f2fe; color: #0369a1;"><i class="fas fa-chart-line"></i></div>
                    <span class="stat-label">Produktivitas</span>
                </div>
                <div class="stat-value" style="color: #0284c7;"><?= $statistik['progress'] ?>%</div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="list-section">
        <div class="section-title">
            <i class="fas fa-history"></i>
            Log Kehadiran Harian
        </div>

        <?php if (!empty($laporan)): ?>
            <?php foreach ($laporan as $r): 
                $is_libur = $r->is_libur;
                $has_data = !empty($r->masuk) || !empty($r->pulang);
            ?>
            <div class="log-card">
                <div class="log-header">
                    <div class="log-date">
                        <span class="date-text"><?= date('d M Y', strtotime($r->tanggal)) ?></span>
                        <span class="day-text"><?= date('l', strtotime($r->tanggal)) ?></span>
                    </div>
                    <div class="log-status-badges">
                        <?php if ($is_libur): ?>
                            <span class="badge-log badge-libur">Libur</span>
                        <?php elseif ($r->alpa): ?>
                            <span class="badge-log badge-alpa">Alpa</span>
                        <?php elseif ($has_data): ?>
                            <span class="badge-log badge-hadir">Hadir</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="log-body">
                    <?php if ($is_libur && empty($r->keterangan_lain)): ?>
                        <div class="full-width-info">
                            <i class="fas fa-info-circle"></i> <?= htmlspecialchars($r->keterangan_libur) ?>
                        </div>
                    <?php elseif (!empty($r->keterangan_lain)): ?>
                        <div class="full-width-info" style="color: #166534; background: #dcfce7;">
                            <i class="fas fa-check-circle"></i> <?= htmlspecialchars($r->keterangan_lain) ?>
                        </div>
                    <?php else: ?>
                        <div class="info-item">
                            <span class="info-label">Masuk</span>
                            <span class="info-value"><?= $r->masuk ?: '--:--' ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Pulang</span>
                            <span class="info-value"><?= $r->pulang ?: '--:--' ?></span>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if ($r->alpa || $r->terlambat_menit > 0 || $r->tap): ?>
                <div class="log-footer">
                    <div class="infraction-list">
                        <?php if ($r->alpa): ?>
                            <span class="infraction-tag"><i class="fas fa-user-times"></i> Tanpa Keterangan</span>
                        <?php endif; ?>
                        <?php if ($r->terlambat_menit > 0): ?>
                            <span class="infraction-tag"><i class="fas fa-clock"></i> Terlambat <?= $r->terlambat_menit ?> menit</span>
                        <?php endif; ?>
                        <?php if ($r->tap): ?>
                            <span class="infraction-tag"><i class="fas fa-sign-out-alt"></i> Tanpa Absen Pulang</span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-logs">
                <i class="fas fa-folder-open" style="font-size: 40px; opacity: 0.3; margin-bottom: 12px; display: block;"></i>
                <p>Tidak ada data laporan untuk periode ini.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

