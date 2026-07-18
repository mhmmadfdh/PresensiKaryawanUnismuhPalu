<?php
$nama_bulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
$nama_hari = ['Min','Sen','Sel','Rab','Kam','Jum','Sab'];

// Hitung data kalender
$jumlah_hari = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
$hari_pertama = date('w', strtotime("$tahun-$bulan-01")); // 0=Minggu
$today = date('Y-m-d');

// Navigasi bulan
$prev_bulan = $bulan - 1;
$prev_tahun = $tahun;
if ($prev_bulan < 1) { $prev_bulan = 12; $prev_tahun--; }
$next_bulan = $bulan + 1;
$next_tahun = $tahun;
if ($next_bulan > 12) { $next_bulan = 1; $next_tahun++; }
?>

<div class="kalender-page">
    <?php if ($this->session->flashdata('info')): ?>
        <div class="alert-info-box" style="background-color: #eff6ff; border: 1px solid #bfdbfe; color: #1e3a8a; padding: 14px 20px; border-radius: 10px; margin-bottom: 20px; font-weight: 500; display: flex; align-items: center; gap: 10px; font-size: 14px; box-shadow: 0 2px 5px rgba(59, 130, 246, 0.05);">
            <i class="fas fa-info-circle" style="color: #3b82f6; font-size: 16px;"></i>
            <span><?= $this->session->flashdata('info') ?></span>
        </div>
    <?php endif; ?>

    <?php if (isset($is_proyeksi_tahun_depan) && $is_proyeksi_tahun_depan): ?>
        <div class="alert-warning-box" style="background-color: #fffbeb; border: 1px solid #fef3c7; color: #78350f; padding: 14px 20px; border-radius: 10px; margin-bottom: 20px; font-weight: 500; display: flex; align-items: center; gap: 10px; font-size: 14px; box-shadow: 0 2px 5px rgba(245, 158, 11, 0.05);">
            <i class="fas fa-exclamation-triangle" style="color: #d97706; font-size: 16px;"></i>
            <span><strong>Info Tahun <?= $tahun ?>:</strong> Hari libur nasional untuk tahun <?= $tahun ?> belum dirilis secara resmi oleh pemerintah. Sistem telah mengimpor 5 hari libur nasional standar (Tahun Baru, Kemerdekaan, Natal, dll) secara otomatis. Anda dapat menambahkan hari libur keagamaan lainnya yang bergerak (seperti Idul Fitri) secara manual melalui form di bawah.</span>
        </div>
    <?php endif; ?>

    <!-- Kalender Card -->
    <div class="chart-card" style="margin-bottom: 24px;">
        <div class="chart-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
            <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                <h3 style="margin: 0;"><i class="fas fa-calendar-alt"></i> Kalender <?= $nama_bulan[$bulan] ?> <?= $tahun ?></h3>
                
                <!-- Pengaturan Libur Mingguan -->
                <button type="button" class="btn btn-sm btn-info" style="padding: 6px 12px; font-size: 13px;" onclick="document.getElementById('modalLiburMingguan').style.display='flex'">
                    <i class="fas fa-cog"></i> Pengaturan Libur Mingguan
                </button>

                <!-- Tombol Sinkronisasi Manual Libur Nasional -->
                <form method="POST" action="<?= base_url('admin/sync_libur_nasional') ?>" style="display: inline-block; margin: 0;">
                    <input type="hidden" name="tahun" value="<?= $tahun ?>">
                    <button type="submit" class="btn btn-sm btn-success" style="padding: 6px 12px; font-size: 13px; background-color: #10b981; border-color: #10b981; color: white;" title="Sinkronkan ulang libur nasional dari API online / database">
                        <i class="fas fa-sync-alt"></i> Sync Libur Nasional (<?= $jumlah_libur_nasional ?> Terdaftar)
                    </button>
                </form>
            </div>
            <div style="display: flex; gap: 8px; align-items: center;">
                <a href="<?= base_url('admin/kalender?bulan=' . $prev_bulan . '&tahun=' . $prev_tahun) ?>" class="btn btn-secondary btn-sm" style="padding: 6px 12px;">
                    <i class="fas fa-chevron-left"></i>
                </a>
                <form method="GET" action="<?= base_url('admin/kalender') ?>" style="display:flex;gap:6px;">
                    <select name="bulan" class="form-control" onchange="this.form.submit()" style="padding: 4px 8px; min-width: 130px;">
                        <?php for ($b = 1; $b <= 12; $b++): ?>
                            <option value="<?= $b ?>" <?= ($bulan == $b) ? 'selected' : '' ?>><?= $nama_bulan[$b] ?></option>
                        <?php endfor; ?>
                    </select>
                    <select name="tahun" class="form-control" onchange="this.form.submit()" style="padding: 4px 8px; min-width: 90px;">
                        <?php for ($t = date('Y') + 1; $t >= date('Y') - 3; $t--): ?>
                            <option value="<?= $t ?>" <?= ($tahun == $t) ? 'selected' : '' ?>><?= $t ?></option>
                        <?php endfor; ?>
                    </select>
                </form>
                <a href="<?= base_url('admin/kalender?bulan=' . $next_bulan . '&tahun=' . $next_tahun) ?>" class="btn btn-secondary btn-sm" style="padding: 6px 12px;">
                    <i class="fas fa-chevron-right"></i>
                </a>
            </div>
        </div>

        <!-- Mini Calendar Grid -->
        <div class="kalender-grid" style="margin-top: 16px;">
            <table class="kalender-table">
                <thead>
                    <tr>
                        <?php foreach ($nama_hari as $idx => $nh): ?>
                            <?php $is_weekend_day = in_array((string)$idx, $hari_libur_mingguan); ?>
                            <th class="<?= $is_weekend_day ? 'hari-weekend' : '' ?>"><?= $nh ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $tanggal_counter = 1;
                    $rows = ceil(($jumlah_hari + $hari_pertama) / 7);
                    for ($row = 0; $row < $rows; $row++):
                    ?>
                    <tr>
                        <?php for ($col = 0; $col < 7; $col++):
                            $cell_index = $row * 7 + $col;
                            if ($cell_index < $hari_pertama || $tanggal_counter > $jumlah_hari):
                        ?>
                            <td class="kalender-cell empty"></td>
                        <?php else:
                            $tgl_str = sprintf('%04d-%02d-%02d', $tahun, $bulan, $tanggal_counter);
                            
                            // Cek status akhir pekan dari form
                            $is_weekend = in_array((string)$col, $hari_libur_mingguan);
                            
                            $is_libur = isset($libur_map[$tanggal_counter]);
                            $is_today = ($tgl_str === $today);
                            
                            $cell_class = 'kalender-cell';
                            if ($is_today) $cell_class .= ' today';
                            if ($is_libur) $cell_class .= ' libur';
                            elseif ($is_weekend) $cell_class .= ' weekend';

                            $tooltip = '';
                            if ($is_libur) $tooltip = htmlspecialchars($libur_map[$tanggal_counter]->keterangan);
                            elseif ($is_weekend) $tooltip = 'Hari Libur Rutin';
                        ?>
                            <td class="<?= $cell_class ?>" <?= $tooltip ? 'title="' . $tooltip . '"' : '' ?>>
                                <span class="kalender-tanggal"><?= $tanggal_counter ?></span>
                                <?php if ($is_libur): ?>
                                    <span class="kalender-dot libur-dot"></span>
                                <?php endif; ?>
                            </td>
                        <?php
                            $tanggal_counter++;
                            endif;
                        endfor; ?>
                    </tr>
                    <?php endfor; ?>
                </tbody>
            </table>

            <!-- Legend -->
            <div class="kalender-legend">
                <span class="legend-item"><span class="legend-dot today-dot"></span> Hari Ini</span>
                <span class="legend-item"><span class="legend-dot libur-legend-dot"></span> Hari Libur / Tanggal Merah</span>
                <span class="legend-item"><span class="legend-dot weekend-legend-dot"></span> Sabtu / Minggu</span>
            </div>
        </div>
    </div>

    <!-- Two Column Layout -->
    <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 24px;">
        <!-- Form Tambah Hari Libur -->
        <div class="chart-card">
            <div class="chart-header">
                <h3 style="margin:0;"><i class="fas fa-plus-circle"></i> Tambah Hari Libur</h3>
            </div>
            <div style="padding: 20px;">
                <form method="POST" action="<?= base_url('admin/tambah_hari_libur') ?>">
                    <div style="margin-bottom: 14px;">
                        <label style="font-weight: 600; font-size: 13px; display: block; margin-bottom: 6px;">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" required style="width: 100%; padding: 8px 12px;">
                    </div>
                    <div style="margin-bottom: 14px;">
                        <label style="font-weight: 600; font-size: 13px; display: block; margin-bottom: 6px;">Keterangan</label>
                        <input type="text" name="keterangan" class="form-control" required placeholder="Contoh: Hari Raya Idul Fitri" style="width: 100%; padding: 8px 12px;">
                    </div>
                    <div style="margin-bottom: 18px;">
                        <label style="font-weight: 600; font-size: 13px; display: block; margin-bottom: 6px;">Tipe</label>
                        <select name="tipe" class="form-control" style="width: 100%; padding: 8px 12px;">
                            <option value="nasional">Nasional / Tanggal Merah</option>
                            <option value="custom">Custom (Libur Internal)</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 10px;">
                        <i class="fas fa-save"></i> Simpan Hari Libur
                    </button>
                </form>
            </div>
        </div>

        <!-- Daftar Hari Libur Bulan Ini -->
        <div class="chart-card">
            <div class="chart-header">
                <h3 style="margin:0;"><i class="fas fa-list"></i> Hari Libur — <?= $nama_bulan[$bulan] ?> <?= $tahun ?></h3>
            </div>
            <div style="padding: 20px;">
                <?php if (empty($libur_list)): ?>
                    <div style="text-align: center; padding: 30px 0; color: #999;">
                        <i class="fas fa-calendar-check" style="font-size: 36px; margin-bottom: 10px; display: block; opacity: 0.3;"></i>
                        <p>Tidak ada hari libur terdaftar di bulan ini.</p>
                    </div>
                <?php else: ?>
                    <div class="libur-list">
                        <?php foreach ($libur_list as $lib): ?>
                            <div class="libur-item">
                                <div class="libur-info">
                                    <span class="libur-badge <?= $lib->tipe === 'nasional' ? 'badge-nasional' : 'badge-custom' ?>">
                                        <?= $lib->tipe === 'nasional' ? 'Nasional' : 'Custom' ?>
                                    </span>
                                    <div>
                                        <strong><?= date('d', strtotime($lib->tanggal)) ?> <?= $nama_bulan[$bulan] ?></strong>
                                        <span class="libur-ket"><?= htmlspecialchars($lib->keterangan) ?></span>
                                    </div>
                                </div>
                                <button onclick="showConfirm('Hapus hari libur ini?', function(){ window.location.href='<?= base_url('admin/hapus_hari_libur/' . $lib->id) ?>'; })" class="btn btn-sm btn-danger" title="Hapus" style="padding: 4px 10px;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Pengaturan Libur Mingguan -->
<div class="modal" id="modalLiburMingguan" tabindex="-1" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1050; align-items: center; justify-content: center;">
    <div class="modal-dialog" style="background: #fff; border-radius: 12px; width: 100%; max-width: 400px; box-shadow: 0 10px 25px rgba(0,0,0,0.15); overflow: hidden;">
        <form method="POST" action="<?= base_url('admin/simpan_hari_libur_mingguan') ?>">
            <div class="modal-header" style="padding: 15px 20px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; background: #f8fafc;">
                <h5 style="margin: 0; font-weight: 600; font-size: 16px;"><i class="fas fa-cog text-primary"></i> Pengaturan Libur Rutin</h5>
                <button type="button" class="btn-close" onclick="document.getElementById('modalLiburMingguan').style.display='none'" style="background: none; border: none; font-size: 20px; cursor: pointer; color: #999;">&times;</button>
            </div>
            <div class="modal-body" style="padding: 20px;">
                <p style="font-size: 13px; color: #64748b; margin-top: 0; margin-bottom: 15px;">Pilih hari apa saja yang merupakan hari libur mingguan reguler.</p>
                <div class="checkbox-group" style="display: flex; flex-direction: column; gap: 10px;">
                    <?php 
                    $hari_full = [
                        1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 
                        4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 0 => 'Minggu'
                    ];
                    foreach($hari_full as $val => $text): 
                        $checked = in_array((string)$val, $hari_libur_mingguan) ? 'checked' : '';
                    ?>
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; padding: 8px 12px; border: 1px solid <?= $checked ? '#bfdbfe' : '#e2e8f0' ?>; background: <?= $checked ? '#eff6ff' : '#fff' ?>; border-radius: 8px; transition: 0.15s;">
                        <input type="checkbox" name="hari_libur[]" value="<?= $val ?>" <?= $checked ?> style="width: 16px; height: 16px; cursor: pointer; accent-color: #3b82f6;">
                        <span style="font-size: 14px; font-weight: 500; color: #334155;"><?= $text ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="modal-footer" style="padding: 15px 20px; border-top: 1px solid #eee; display: flex; justify-content: flex-end; gap: 10px; background: #f8fafc;">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('modalLiburMingguan').style.display='none'">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Pilihan</button>
            </div>
        </form>
    </div>
</div>
<script>
// Close on click outside
document.addEventListener('DOMContentLoaded', function() {
    var modal = document.getElementById('modalLiburMingguan');
    
    // Close on click outside
    modal.addEventListener('click', function(e) {
        if(e.target === modal) {
            modal.style.display = 'none';
        }
    });
});
</script>

<style>
/* === KALENDER STYLES === */
.kalender-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 4px;
    table-layout: fixed;
}
.kalender-table th {
    text-align: center;
    padding: 10px 4px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    color: #64748b;
    letter-spacing: 0.5px;
}
.kalender-table th.hari-weekend {
    color: #e53e3e;
}
.kalender-cell {
    text-align: center;
    padding: 10px 4px;
    border-radius: 10px;
    cursor: default;
    position: relative;
    transition: all 0.15s;
    font-size: 14px;
    font-weight: 500;
}
.kalender-cell:hover:not(.empty) {
    background: #f0f4ff;
    transform: scale(1.05);
}
.kalender-cell.empty {
    background: transparent;
}
.kalender-cell.today {
    background: linear-gradient(135deg, #1E88E5, #1565C0);
    color: white;
    font-weight: 700;
    box-shadow: 0 3px 10px rgba(30,136,229,0.35);
}
.kalender-cell.today:hover {
    background: linear-gradient(135deg, #1E88E5, #1565C0);
}
.kalender-cell.libur {
    background: linear-gradient(135deg, #fee2e2, #fecaca);
    color: #b91c1c;
    font-weight: 700;
}
.kalender-cell.libur:hover {
    background: linear-gradient(135deg, #fecaca, #fca5a5);
}
.kalender-cell.weekend {
    color: #e53e3e;
    background: #fff5f5;
}
.kalender-dot {
    position: absolute;
    bottom: 4px;
    left: 50%;
    transform: translateX(-50%);
    width: 5px;
    height: 5px;
    border-radius: 50%;
}
.libur-dot {
    background: #dc2626;
}

/* Legend */
.kalender-legend {
    display: flex;
    gap: 20px;
    justify-content: center;
    margin-top: 16px;
    padding-top: 14px;
    border-top: 1px solid #f0f0f0;
}
.legend-item {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: #64748b;
}
.legend-dot {
    width: 12px;
    height: 12px;
    border-radius: 4px;
    display: inline-block;
}
.today-dot {
    background: linear-gradient(135deg, #1E88E5, #1565C0);
}
.libur-legend-dot {
    background: linear-gradient(135deg, #fee2e2, #fecaca);
    border: 1px solid #fca5a5;
}
.weekend-legend-dot {
    background: #fff5f5;
    border: 1px solid #fecaca;
}

/* Libur List */
.libur-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
    max-height: 340px;
    overflow-y: auto;
}
.libur-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 14px;
    background: #f8fafc;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
    transition: all 0.15s;
}
.libur-item:hover {
    background: #f1f5f9;
    border-color: #cbd5e1;
}
.libur-info {
    display: flex;
    align-items: center;
    gap: 12px;
}
.libur-badge {
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    padding: 3px 8px;
    border-radius: 6px;
    letter-spacing: 0.3px;
    white-space: nowrap;
}
.badge-nasional {
    background: #fee2e2;
    color: #b91c1c;
}
.badge-custom {
    background: #dbeafe;
    color: #1d4ed8;
}
.libur-ket {
    display: block;
    font-size: 13px;
    color: #64748b;
    margin-top: 2px;
}

/* Responsive */
@media (max-width: 768px) {
    .kalender-page > div[style*="grid-template-columns"] {
        grid-template-columns: 1fr !important;
    }
}
</style>
