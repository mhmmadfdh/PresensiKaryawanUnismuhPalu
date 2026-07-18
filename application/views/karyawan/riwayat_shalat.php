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

.filter-select:focus {
    border-color: var(--primary-color);
    background: var(--primary-light);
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

.shalat-list {
    padding: 16px;
}

.shalat-card {
    background: #fff;
    border-radius: var(--border-radius);
    padding: 16px;
    margin-bottom: 16px;
    border: 1px solid #f1f5f9;
    box-shadow: var(--card-shadow);
    position: relative;
    overflow: hidden;
}

.shalat-card::before {
    content: '';
    position: absolute;
    left: 0; top: 0; bottom: 0;
    width: 4px;
    background: var(--primary-color);
    opacity: 0.3;
}

.shalat-card.tidak-shalat::before {
    background: #ef4444;
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 12px;
}

.card-date {
    font-size: 11px;
    font-weight: 800;
    color: var(--secondary-color);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.badge-status {
    padding: 4px 10px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
}

.badge-success { background: #dcfce7; color: #166534; }
.badge-danger { background: #fee2e2; color: #991b1b; }

.card-body-shalat {
    display: flex;
    align-items: center;
    gap: 15px;
}

.shalat-type-icon {
    width: 48px;
    height: 48px;
    background: var(--primary-light);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary-color);
    font-size: 20px;
}

.tidak-shalat .shalat-type-icon {
    background: #fee2e2;
    color: #ef4444;
}

.shalat-info h4 {
    margin: 0;
    font-size: 15px;
    font-weight: 700;
    color: #1e293b;
}

.shalat-info p {
    margin: 4px 0 0 0;
    font-size: 13px;
    color: #64748b;
}

.card-footer-shalat {
    margin-top: 12px;
    padding-top: 12px;
    border-top: 1px dashed #e2e8f0;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    color: #94a3b8;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #94a3b8;
}

.empty-state i {
    font-size: 48px;
    margin-bottom: 16px;
    opacity: 0.3;
}

@media (max-width: 380px) {
    .filter-grid {
        grid-template-columns: 1fr 1fr;
    }
    .btn-filter {
        grid-column: span 2;
        width: 100%;
    }
}
</style>

<div class="riwayat-page">
    <div class="sticky-header">
        <div class="header-top" style="display: flex; align-items: center; gap: 15px;">
            <a href="<?= base_url('karyawan') ?>" class="btn-back"><i class="fas fa-arrow-left"></i></a>
            <h3 style="margin: 0; font-size: 18px; font-weight: 700; color: #0f172a;">Riwayat Shalat</h3>
        </div>
        
        <form action="<?= base_url('karyawan/riwayat_shalat') ?>" method="get">
            <div class="filter-grid">
                <select name="bulan" class="filter-select">
                    <?php
                    $months = [
                        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', 
                        '04' => 'April', '05' => 'Mei', '06' => 'Juni',
                        '07' => 'Juli', '08' => 'Agustus', '09' => 'September', 
                        '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                    ];
                    foreach ($months as $m => $name): ?>
                        <option value="<?= $m ?>" <?= $bulan_filter == $m ? 'selected' : '' ?>><?= $name ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="tahun" class="filter-select">
                    <?php for($i = date('Y'); $i >= 2023; $i--): ?>
                        <option value="<?= $i ?>" <?= $tahun_filter == $i ? 'selected' : '' ?>><?= $i ?></option>
                    <?php endfor; ?>
                </select>
                <button type="submit" class="btn-filter">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </form>
    </div>

    <div class="shalat-list">
        <?php if (empty($riwayat)): ?>
            <div class="empty-state">
                <i class="fas fa-mosque"></i>
                <p>Belum ada data riwayat shalat untuk periode ini.</p>
            </div>
        <?php else: ?>
            <?php foreach ($riwayat as $r): 
                $is_shalat = ($r->status === 'Shalat');
            ?>
                <div class="shalat-card <?= $is_shalat ? '' : 'tidak-shalat' ?>">
                    <div class="card-header">
                        <span class="card-date"><?= date('l, d M Y', strtotime($r->tanggal)) ?></span>
                        <span class="badge-status <?= $is_shalat ? 'badge-success' : 'badge-danger' ?>">
                            <?= $is_shalat ? 'Shalat' : 'Tidak Shalat' ?>
                        </span>
                    </div>
                    
                    <div class="card-body-shalat">
                        <div class="shalat-type-icon">
                            <i class="fas fa-mosque"></i>
                        </div>
                        <div class="shalat-info">
                            <h4><?= ucfirst($r->jenis_shalat) ?></h4>
                            <p><?= $r->jam_absen ? '<i class="far fa-clock"></i> Pukul ' . date('H:i', strtotime($r->jam_absen)) : '<i class="fas fa-info-circle"></i> Tanpa Jam Absen' ?></p>
                        </div>
                    </div>

                    <?php if ($is_shalat): ?>
                        <?php if ($r->lokasi_shalat): ?>
                        <div class="card-footer-shalat">
                            <i class="fas fa-map-marker-alt"></i>
                            <span><?= $r->lokasi_shalat ?></span>
                        </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="card-footer-shalat" style="color: #ef4444; border-top-color: #fee2e2;">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>Alasan: <?= $r->alasan ?: '-' ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

