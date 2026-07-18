<!-- Form Pengajuan Cuti -->
<div class="form-pengajuan-page">
    <!-- Header dengan tombol back -->
    <div class="form-page-header">
        <a href="<?= base_url('karyawan') ?>" class="btn-back">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h2>FORM PENGAJUAN CUTI</h2>
    </div>

    <form method="POST" action="<?= base_url('karyawan/simpan_cuti') ?>" class="form-pengajuan" enctype="multipart/form-data">
        <!-- 1. Jenis Cuti -->
        <div class="form-section">
            <label class="form-section-title">1. Pilih Jenis Cuti</label>
            <div class="form-field">
                <select name="jenis_cuti" id="jenisCuti" required class="form-select">
                    <option value="">Pilih Jenis Cuti</option>
                    <option value="TAHUNAN">TAHUNAN</option>
                    <option value="SAKIT">SAKIT</option>
                    <option value="MELAHIRKAN">MELAHIRKAN</option>
                    <option value="ALASAN PENTING">ALASAN PENTING</option>
                </select>
            </div>
        </div>

        <!-- 2. Tanggal Mulai dan Selesai -->
        <div class="form-section">
            <label class="form-section-title">2. Tanggal Mulai dan Selesai Cuti</label>
            <div class="form-row">
                <div class="form-field">
                    <label class="form-sublabel">Pilih tanggal mulai</label>
                    <input type="date" name="tanggal_mulai" required class="form-input" value="<?= date('Y-m-d') ?>">
                </div>
                <div class="form-field">
                    <label class="form-sublabel">Pilih tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" required class="form-input" value="<?= date('Y-m-d') ?>">
                </div>
            </div>
        </div>

        <!-- 3. Keterangan -->
        <div class="form-section">
            <label class="form-section-title">3. Keterangan / Alasan / Uraian</label>
            <div class="form-field">
                <textarea name="keterangan" rows="4" class="form-textarea" placeholder="Ketik disini.."></textarea>
            </div>
        </div>

        <!-- 4. Bukti Pendukung -->
        <div class="form-section">
            <label class="form-section-title">4. Bukti Pendukung <small style="color:#666; font-weight:normal;">(Dokumen/Foto, Opsional)</small></label>
            <div class="form-field">
                <input type="file" name="bukti" class="form-control" accept=".jpg,.jpeg,.png,.pdf" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
            </div>
        </div>

        <div class="form-note">
            <i class="fas fa-info-circle"></i>
            Pastikan berkoordinasi dengan atasan langsung agar proses persetujuan dapat segera dilaksanakan.
        </div>

        <button type="submit" class="btn-submit-form">
            <i class="fas fa-paper-plane"></i> SIMPAN PENGAJUAN
        </button>
    </form>

    <!-- Riwayat Pengajuan Cuti -->
    <?php if (!empty($riwayat_cuti)): ?>
    <div class="riwayat-section">
        <h3><i class="fas fa-history"></i> Riwayat Pengajuan Cuti</h3>
        <div class="riwayat-list">
            <?php foreach ($riwayat_cuti as $c): ?>
            <div class="riwayat-item">
                <div class="riwayat-item-header">
                    <span class="riwayat-jenis"><?= htmlspecialchars($c->jenis_cuti) ?></span>
                    <span class="riwayat-status status-<?= strtolower(str_replace(' ', '', $c->status)) ?>">
                        <?= $c->status ?>
                    </span>
                </div>
                <div class="riwayat-item-body">
                    <p><i class="fas fa-calendar"></i> <?= date('d M Y', strtotime($c->tanggal_mulai)) ?> - <?= date('d M Y', strtotime($c->tanggal_selesai)) ?></p>
                    <?php if ($c->keterangan): ?>
                    <p class="riwayat-keterangan"><i class="fas fa-comment"></i> <?= htmlspecialchars($c->keterangan) ?></p>
                    <?php endif; ?>
                    <?php if (isset($c->bukti) && $c->bukti): ?>
                    <p style="margin-top: 8px;">
                        <a href="<?= base_url('uploads/pengajuan/' . $c->bukti) ?>" target="_blank" style="color: #2e7d32; text-decoration: none; font-size: 13px; font-weight: 600;">
                            <i class="fas fa-file-alt"></i> Lihat Bukti Terlampir
                        </a>
                    </p>
                    <?php endif; ?>
                    <p class="riwayat-date"><i class="fas fa-clock"></i> Diajukan: <?= date('d M Y H:i', strtotime($c->created_at)) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>
