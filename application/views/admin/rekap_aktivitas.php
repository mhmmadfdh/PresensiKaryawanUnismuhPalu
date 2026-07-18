<div class="admin-rekap-page">
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <h2 style="font-size: 24px; font-weight: 800; color: #1e293b; margin: 0;">
            <i class="fas fa-clipboard-list" style="color: var(--primary); margin-right: 8px;"></i> Rekap Aktivitas Harian
        </h2>
    </div>
        
    <form method="GET" action="<?= base_url('admin/rekap_aktivitas') ?>" class="rekap-filter" style="width: 100%; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; background: #fff; padding: 20px; border-radius: 16px; box-shadow: var(--shadow-md); border: 1px solid #e2f0fb; margin-bottom: 24px; align-items: flex-end;">
        <div class="filter-field">
            <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 6px;"><i class="fas fa-calendar-alt" style="color: var(--primary);"></i> Dari Tanggal</label>
            <input type="date" name="dari" class="form-control" value="<?= $dari ?>">
        </div>
        <div class="filter-field">
            <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 6px;"><i class="fas fa-calendar-alt" style="color: var(--primary);"></i> Sampai Tanggal</label>
            <input type="date" name="sampai" class="form-control" value="<?= $sampai ?>">
        </div>
        
        <?php if ($this->session->userdata('role') === 'admin'): ?>
        <div class="filter-field">
            <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 6px;"><i class="fas fa-building" style="color: var(--primary);"></i> Unit Kerja</label>
            <select name="unit_kerja" class="form-control" onchange="this.form.submit()">
                <option value="">-- Semua Unit Kerja --</option>
                <?php foreach ($list_unit as $u): ?>
                    <option value="<?= $u->nama_unit ?>" <?= ($filter_unit == $u->nama_unit) ? 'selected' : '' ?>><?= $u->nama_unit ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php endif; ?>
        
        <div class="filter-field">
            <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 6px;"><i class="fas fa-users" style="color: var(--primary);"></i> Karyawan</label>
            <select name="karyawan" class="form-control">
                <option value="">-- Semua Karyawan --</option>
                <?php foreach ($list_karyawan as $k): ?>
                    <option value="<?= $k->id ?>" <?= ($karyawan_id == $k->id) ? 'selected' : '' ?>><?= $k->nama ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="filter-buttons" style="display: flex; gap: 8px;">
            <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center; height: 46px;"><i class="fas fa-filter"></i> Filter</button>
            <a href="<?= base_url('admin/export_pdf_aktivitas?dari='.$dari.'&sampai='.$sampai.'&karyawan='.$karyawan_id.'&unit_kerja='.urlencode($filter_unit ?? '')) ?>" target="_blank" class="btn btn-danger" style="flex: 1; justify-content: center; height: 46px; background: #ef4444; color: white; display: inline-flex; align-items: center;">
                <i class="fas fa-file-pdf"></i> Export
            </a>
        </div>
    </form>

    <div class="table-card" style="background: #fff; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); overflow: hidden;">
        <form action="<?= base_url('admin/hapus_selected_aktivitas') ?>" method="POST" id="formHapus">
            <div style="padding: 16px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center;">
                <span style="font-size: 14px; font-weight: 600; color: #475569;">Total: <?= count($rekap) ?> data aktivitas</span>
                <button type="button" class="btn btn-danger btn-sm" onclick="confirmHapus()" style="border-radius: 6px;">
                    <i class="fas fa-trash-alt"></i> Hapus Terpilih
                </button>
            </div>
            
            <div class="table-responsive">
                <table class="table" style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f8fafc; text-align: left; font-size: 13px; color: #475569;">
                            <th style="padding: 12px 16px; width: 40px; text-align: center;">
                                <input type="checkbox" id="checkAll" style="cursor: pointer;">
                            </th>
                            <th style="padding: 12px 16px;">KARYAWAN</th>
                            <th style="padding: 12px 16px;">TANGGAL</th>
                            <th style="padding: 12px 16px;">WAKTU</th>
                            <th style="padding: 12px 16px;">DESKRIPSI AKTIVITAS</th>
                            <th style="padding: 12px 16px;">BUKTI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rekap)): ?>
                            <tr>
                                <td colspan="6" class="text-center" style="padding: 30px; color: #94a3b8;">
                                    <i class="fas fa-inbox" style="font-size: 32px; margin-bottom: 10px; display: block;"></i>
                                    Data aktivitas tidak ditemukan untuk periode ini.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($rekap as $r): ?>
                                <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.2s;">
                                    <td style="padding: 12px 16px; text-align: center;">
                                        <input type="checkbox" name="ids[]" value="<?= $r->id ?>" class="checkItem" style="cursor: pointer;">
                                    </td>
                                    <td style="padding: 12px 16px;">
                                        <div style="font-weight: 700; color: #1e293b; font-size: 14px;"><?= htmlspecialchars($r->nama) ?></div>
                                        <div style="font-size: 12px; color: #64748b;"><?= htmlspecialchars($r->unit_kerja) ?></div>
                                        <div style="font-size: 11px; color: #94a3b8; font-family: monospace;"><?= htmlspecialchars($r->nik) ?></div>
                                    </td>
                                    <td style="padding: 12px 16px;">
                                        <span style="display: inline-block; background: #e0f2fe; color: #0284c7; font-size: 12px; font-weight: 600; padding: 4px 10px; border-radius: 20px;">
                                            <?= date('d M Y', strtotime($r->tanggal)) ?>
                                        </span>
                                    </td>
                                    <td style="padding: 12px 16px;">
                                        <div style="font-size: 13px; font-weight: 600; color: #334155;">
                                            <?= date('H:i', strtotime($r->jam_mulai)) ?> - <?= date('H:i', strtotime($r->jam_selesai)) ?>
                                        </div>
                                    </td>
                                    <td style="padding: 12px 16px; max-width: 300px;">
                                        <p style="margin: 0; font-size: 13px; color: #475569; line-height: 1.5;">
                                            <?= nl2br(htmlspecialchars($r->deskripsi)) ?>
                                        </p>
                                    </td>
                                    <td style="padding: 12px 16px;">
                                        <?php if ($r->bukti_foto): ?>
                                            <a href="<?= base_url('uploads/aktivitas/'.$r->bukti_foto) ?>" target="_blank" class="btn btn-sm" style="background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; font-size: 12px;">
                                                <i class="fas fa-image"></i> Lihat
                                            </a>
                                        <?php else: ?>
                                            <span style="color: #cbd5e1; font-size: 12px; font-style: italic;">Tidak ada</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </form>
    </div>
</div>

<script>
// Checkbox All handler
document.getElementById('checkAll').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.checkItem');
    checkboxes.forEach(cb => cb.checked = this.checked);
});

// Row Highlight on hover
const rows = document.querySelectorAll('tbody tr');
rows.forEach(row => {
    row.addEventListener('mouseenter', () => row.style.background = '#f8fafc');
    row.addEventListener('mouseleave', () => row.style.background = 'transparent');
});

// Confirm Bulk Delete
function confirmHapus() {
    const checked = document.querySelectorAll('.checkItem:checked');
    if (checked.length === 0) {
        showPopup('error', 'Pilih minimal satu data untuk dihapus.');
        return;
    }
    
    showConfirm('Konfirmasi Hapus', 'Yakin ingin menghapus ' + checked.length + ' data aktivitas terpilih?', 'Ya, Hapus', function() {
        document.getElementById('formHapus').submit();
    });
}
</script>
