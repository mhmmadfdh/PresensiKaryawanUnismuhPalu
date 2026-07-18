<!-- Rekapitulasi Tahunan -->
<style>
.rekap-card {
    background: #fff;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 20px;
    border: 1px solid #eee;
    box-shadow: 0 2px 10px rgba(0,0,0,0.02);
}
.rekap-item {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 15px 0;
    border-bottom: 1px solid #f0f0f0;
}
.rekap-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
}
.rekap-item-left h4 {
    margin: 0;
    font-size: 13px;
    color: #555;
    text-transform: uppercase;
    font-weight: 700;
}
.rekap-item-left p {
    margin: 5px 0 0;
    font-size: 13px;
    color: #888;
}
.rekap-item-right {
    font-size: 14px;
    font-weight: 600;
}
.text-red { color: #e57373; }
.text-purple { color: #ba68c8; }
.text-cyan { color: #4dd0e1; }

.cuti-card {
    background: #f9f9f9;
    border-radius: 12px;
    padding: 20px;
    border: 1px solid #eee;
}
.cuti-header {
    font-weight: 700;
    font-size: 14px;
    color: #444;
    margin-bottom: 15px;
    text-transform: uppercase;
}
.cuti-list {
    display: flex;
    flex-direction: column;
}
.cuti-item {
    display: flex;
    justify-content: space-between;
    padding: 15px 0;
    border-bottom: 1px solid #eee;
    font-size: 14px;
    color: #555;
}
.cuti-item:last-child {
    border-bottom: none;
}
.cuti-name {
    text-transform: uppercase;
}
.cuti-value {
    font-weight: 600;
}
</style>

<div class="rekap-tahunan-page">
    <div class="page-header-card" style="display:flex; align-items:center; justify-content: space-between; gap: 15px; margin-bottom: 20px;">
        <div style="display:flex; align-items:center; gap: 15px;">
            <a href="<?= base_url('karyawan') ?>" class="btn-back"><i class="fas fa-arrow-left"></i></a>
            <h2 style="margin: 0; font-size: 18px; font-weight: 700; color: #0f172a;">Rekapitulasi Tahunan</h2>
        </div>
        
        <form method="GET" action="<?= base_url('karyawan/rekap_tahunan') ?>" style="display:flex; gap:10px;">
            <select name="tahun" class="form-control" style="width: 120px;">
                <?php for ($y = date('Y'); $y >= date('Y') - 3; $y--): ?>
                    <option value="<?= $y ?>" <?= $tahun_filter == $y ? 'selected' : '' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i></button>
        </form>
    </div>

    <div class="rekap-card">
        <div class="rekap-item">
            <div class="rekap-item-left">
                <h4>HADIR</h4>
                <p>Total kehadiran kerja dalam setahun</p>
            </div>
            <div class="rekap-item-right" style="color: #2e7d32;">
                <?= $hadir_kali ?> Kali
            </div>
        </div>
        <div class="rekap-item">
            <div class="rekap-item-left">
                <h4>TANPA KETERANGAN (TK)</h4>
                <p>Alpa, terlambat dan tidak absensi pulang</p>
            </div>
            <div class="rekap-item-right text-red">
                <?= $tk_kali ?> Kali
            </div>
        </div>
        <div class="rekap-item">
            <div class="rekap-item-left">
                <h4>DINAS LUAR</h4>
                <p>Total tugas luar kantor</p>
            </div>
            <div class="rekap-item-right text-cyan">
                <?= $dinas_kali ?> Kali
            </div>
        </div>
    </div>

    <div class="cuti-card">
        <div class="cuti-header">
            CUTI TAHUN <?= htmlspecialchars($tahun_filter) ?>
        </div>
        <div class="cuti-list">
            <?php foreach ($cuti_quota as $jenis => $kuota): ?>
                <div class="cuti-item">
                    <span class="cuti-name"><?= $jenis ?></span>
                    <span class="cuti-value">
                        <?= isset($cuti_usage[$jenis]) ? $cuti_usage[$jenis] : 0 ?>
                    </span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>


