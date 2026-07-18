<!-- Assign Shift - Modern Layout -->
<style>
    .assign-shift-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        align-items: start;
    }
    .shift-form-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.07);
        overflow: hidden;
    }
    .shift-form-card .card-header {
        background: linear-gradient(135deg, #1565C0, #1E88E5);
        color: #fff;
        padding: 18px 24px;
        font-size: 16px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .shift-form-card .card-header i {
        font-size: 18px;
        opacity: 0.85;
    }
    .shift-form-card .card-body {
        padding: 24px;
    }

    /* Day Picker Grid */
    .day-picker-label {
        font-weight: 600;
        color: #333;
        margin-bottom: 12px;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .day-picker-label .required { color: #e53935; }
    .day-picker-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 8px;
    }
    .day-picker-grid input[type="checkbox"] {
        display: none;
    }
    .day-picker-grid label {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 12px 6px;
        border-radius: 10px;
        border: 2px solid #e0e0e0;
        cursor: pointer;
        transition: all 0.2s ease;
        background: #fafafa;
        text-align: center;
        user-select: none;
    }
    .day-picker-grid label .day-short {
        font-size: 11px;
        font-weight: 600;
        color: #999;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .day-picker-grid label .day-num {
        font-size: 18px;
        font-weight: 700;
        color: #555;
        margin-top: 2px;
    }
    .day-picker-grid label:hover {
        border-color: #90CAF9;
        background: #E3F2FD;
    }
    .day-picker-grid input[type="checkbox"]:checked + label {
        background: linear-gradient(135deg, #1565C0, #1E88E5);
        border-color: #1565C0;
        box-shadow: 0 3px 10px rgba(21,101,192,0.3);
        transform: translateY(-2px);
    }
    .day-picker-grid input[type="checkbox"]:checked + label .day-short,
    .day-picker-grid input[type="checkbox"]:checked + label .day-num {
        color: #fff;
    }

    /* Weekend styling */
    .day-picker-grid .day-weekend {
        border-color: #FFCDD2;
        background: #FFF5F5;
    }
    .day-picker-grid .day-weekend .day-short { color: #E53935; }
    .day-picker-grid .day-weekend .day-num { color: #C62828; }
    .day-picker-grid input[type="checkbox"]:checked + label.day-weekend {
        background: linear-gradient(135deg, #C62828, #E53935);
        border-color: #C62828;
        box-shadow: 0 3px 10px rgba(198,40,40,0.3);
    }

    /* Select All / Weekday shortcuts */
    .day-shortcuts {
        display: flex;
        gap: 8px;
        margin-bottom: 12px;
    }
    .day-shortcut-btn {
        padding: 5px 14px;
        border-radius: 20px;
        border: 1px solid #e0e0e0;
        background: #fff;
        font-size: 12px;
        font-weight: 500;
        color: #666;
        cursor: pointer;
        transition: all 0.2s;
    }
    .day-shortcut-btn:hover {
        background: #E3F2FD;
        border-color: #90CAF9;
        color: #1565C0;
    }

    /* Form actions */
    .shift-form-actions {
        display: flex;
        gap: 12px;
        justify-content: flex-end;
        margin-top: 24px;
        padding-top: 20px;
        border-top: 1px solid #f0f0f0;
    }

    /* Jadwal Table Card */
    .jadwal-table-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.07);
        overflow: hidden;
    }
    .jadwal-table-card .card-header {
        background: linear-gradient(135deg, #2E7D32, #43A047);
        color: #fff;
        padding: 18px 24px;
        font-size: 16px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .jadwal-badge {
        background: rgba(255,255,255,0.2);
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
    }
    .jadwal-table-card table {
        margin: 0;
    }
    .jadwal-table-card table thead th {
        background: #f8f9fa;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #777;
        font-weight: 600;
        padding: 12px 16px;
        border-bottom: 2px solid #e9ecef;
    }
    .jadwal-table-card table tbody td {
        padding: 14px 16px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f0f0;
    }
    .jadwal-table-card table tbody tr:last-child td {
        border-bottom: none;
    }
    .jadwal-table-card table tbody tr:hover {
        background: #f8fafe;
    }
    .jadwal-karyawan-name {
        font-weight: 600;
        color: #333;
        font-size: 14px;
    }
    .jadwal-karyawan-unit {
        font-size: 12px;
        color: #999;
    }
    .hari-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 12px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
    }
    .hari-badge.weekday {
        background: #E3F2FD;
        color: #1565C0;
    }
    .hari-badge.weekend {
        background: #FFEBEE;
        color: #C62828;
    }
    .shift-name-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 14px;
        border-radius: 8px;
        background: linear-gradient(135deg, #E8EAF6, #C5CAE9);
        color: #283593;
        font-weight: 600;
        font-size: 13px;
    }
    .jam-kerja-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 12px;
        border-radius: 8px;
        background: #F3E5F5;
        color: #6A1B9A;
        font-weight: 500;
        font-size: 13px;
    }
    .jadwal-empty {
        text-align: center;
        padding: 40px 20px !important;
        color: #999;
    }
    .jadwal-empty i {
        font-size: 36px;
        color: #ddd;
        display: block;
        margin-bottom: 10px;
    }

    @media (max-width: 1200px) {
        .assign-shift-container {
            grid-template-columns: 1fr;
        }
    }
    @media (max-width: 500px) {
        .day-picker-grid {
            grid-template-columns: repeat(4, 1fr);
        }
    }
</style>

<div class="assign-shift-container">
    <!-- Form Card -->
    <div class="shift-form-card">
        <div class="card-header">
            <i class="fas fa-calendar-plus"></i>
            Tetapkan Jadwal Shift
        </div>
        <div class="card-body">
            <?php if (validation_errors()): ?>
                <div class="alert alert-danger">
                    <?= validation_errors() ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= base_url('admin/assign_shift') ?>">
                <div class="form-group">
                    <label for="user_id"><i class="fas fa-user"></i> Karyawan <span class="required">*</span></label>
                    <select id="user_id" name="user_id" class="form-control select2" required>
                        <option value="">-- Pilih Karyawan --</option>
                        <?php foreach ($list_karyawan as $k): ?>
                            <option value="<?= $k->id ?>" <?= set_select('user_id', $k->id) ?>><?= $k->nama ?> (<?= $k->user ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="shift_id"><i class="fas fa-clock"></i> Shift <span class="required">*</span></label>
                    <select id="shift_id" name="shift_id" class="form-control" required>
                        <option value="">-- Pilih Shift --</option>
                        <?php foreach ($list_shift as $s): ?>
                            <option value="<?= $s->id ?>" <?= set_select('shift_id', $s->id) ?>><?= $s->nama_shift ?> (<?= date('H:i', strtotime($s->jam_masuk)) ?> - <?= date('H:i', strtotime($s->jam_pulang)) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group" style="margin-top: 20px;">
                    <div class="day-picker-label">
                        <i class="fas fa-calendar-week"></i> Pilih Hari Berlaku <span class="required">*</span>
                    </div>

                    <div class="day-shortcuts">
                        <button type="button" class="day-shortcut-btn" onclick="selectWeekdays()">Senin - Jumat</button>
                        <button type="button" class="day-shortcut-btn" onclick="selectAll()">Semua Hari</button>
                        <button type="button" class="day-shortcut-btn" onclick="clearAll()">Reset</button>
                    </div>

                    <div class="day-picker-grid">
                        <?php 
                        $days = [
                            1 => ['short' => 'Sen', 'num' => 'S', 'weekend' => false],
                            2 => ['short' => 'Sel', 'num' => 'S', 'weekend' => false],
                            3 => ['short' => 'Rab', 'num' => 'R', 'weekend' => false],
                            4 => ['short' => 'Kam', 'num' => 'K', 'weekend' => false],
                            5 => ['short' => 'Jum', 'num' => 'J', 'weekend' => false],
                            6 => ['short' => 'Sab', 'num' => 'S', 'weekend' => true],
                            7 => ['short' => 'Min', 'num' => 'M', 'weekend' => true],
                        ];
                        foreach($days as $val => $day): 
                        ?>
                        <input type="checkbox" name="hari[]" id="hari_<?= $val ?>" value="<?= $val ?>" class="day-checkbox">
                        <label for="hari_<?= $val ?>" class="<?= $day['weekend'] ? 'day-weekend' : '' ?>">
                            <span class="day-short"><?= $day['short'] ?></span>
                            <span class="day-num"><?= $day['num'] ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="shift-form-actions">
                    <a href="<?= base_url('admin/shift') ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Terapkan Shift
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Jadwal Table -->
    <div class="jadwal-table-card">
        <div class="card-header">
            <span><i class="fas fa-calendar-alt"></i> Jadwal Shift Pegawai</span>
            <span class="jadwal-badge"><?= count($list_jadwal) ?> jadwal</span>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width:40px">No</th>
                        <th>Karyawan</th>
                        <th>Hari</th>
                        <th>Shift</th>
                        <th>Jam Kerja</th>
                        <th style="width:90px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($list_jadwal)): ?>
                    <tr>
                        <td colspan="6" class="jadwal-empty">
                            <i class="fas fa-calendar-times"></i>
                            Belum ada jadwal shift yang diterapkan.
                        </td>
                    </tr>
                    <?php else: ?>
                        <?php 
                        $no=1; 
                        $day_names = [1=>'Senin', 2=>'Selasa', 3=>'Rabu', 4=>'Kamis', 5=>'Jumat', 6=>'Sabtu', 7=>'Minggu'];
                        foreach($list_jadwal as $j): 
                            $is_weekend = in_array($j->hari, [6, 7]);
                        ?>
                        <tr>
                            <td style="color:#999; font-weight:600;"><?= $no++ ?></td>
                            <td>
                                <div class="jadwal-karyawan-name"><?= htmlspecialchars($j->nama) ?></div>
                                <div class="jadwal-karyawan-unit"><?= htmlspecialchars($j->unit_kerja ?: '-') ?></div>
                            </td>
                            <td>
                                <span class="hari-badge <?= $is_weekend ? 'weekend' : 'weekday' ?>">
                                    <i class="fas fa-<?= $is_weekend ? 'sun' : 'briefcase' ?>"></i>
                                    <?= isset($day_names[$j->hari]) ? $day_names[$j->hari] : '-' ?>
                                </span>
                            </td>
                            <td>
                                <span class="shift-name-badge">
                                    <i class="fas fa-tag"></i>
                                    <?= htmlspecialchars($j->nama_shift) ?>
                                </span>
                            </td>
                            <td>
                                <span class="jam-kerja-badge">
                                    <i class="fas fa-clock"></i>
                                    <?= date('H:i', strtotime($j->jam_masuk)) ?> - <?= date('H:i', strtotime($j->jam_pulang)) ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= base_url('admin/edit_jadwal_shift/' . $j->id) ?>" class="btn btn-warning btn-xs" title="Edit" style="margin-right:4px;">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="javascript:void(0)" class="btn btn-danger btn-xs" title="Hapus"
                                   onclick="showConfirm('Yakin ingin menghapus jadwal ini?', ()=>{window.location='<?= base_url('admin/hapus_jadwal_shift/' . $j->id) ?>'})">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function selectWeekdays() {
    document.querySelectorAll('.day-checkbox').forEach(function(cb) {
        cb.checked = (parseInt(cb.value) <= 5);
    });
}
function selectAll() {
    document.querySelectorAll('.day-checkbox').forEach(function(cb) {
        cb.checked = true;
    });
}
function clearAll() {
    document.querySelectorAll('.day-checkbox').forEach(function(cb) {
        cb.checked = false;
    });
}
</script>
