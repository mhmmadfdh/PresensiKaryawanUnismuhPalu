<div class="form-pengajuan-page">
    <!-- Header dengan tombol back -->
    <div class="form-page-header">
        <a href="<?= base_url('karyawan') ?>" class="btn-back">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h2 style="color: #6d28d9;">INPUT LAPORAN HARIAN</h2>
    </div>

    <?php if ($is_allowed_to_add): ?>
    <form method="POST" action="<?= base_url('karyawan/simpan_aktivitas') ?>" class="form-pengajuan" enctype="multipart/form-data">
        
        <div class="form-note" style="background: #f5f3ff; border: 1px solid #ddd6fe; color: #6d28d9;">
            <i class="fas fa-info-circle" style="color: #8b5cf6;"></i>
            Catat aktivitas kegiatan harian Anda dengan detail dan akurat.
        </div>
        
        <!-- 1. Tanggal Aktivitas -->
        <div class="form-section">
            <label class="form-section-title" style="color: #6d28d9;"><span style="color:#8b5cf6; margin-right: 6px;">1.</span>Tanggal Aktivitas</label>
            <div class="form-field">
                <label class="form-sublabel">Pilih Tanggal <span class="required" style="color: red;">*</span></label>
                <?php
                    $min_date = date('Y-m-d', strtotime('-2 days'));
                    $max_date = date('Y-m-d');
                ?>
                <input type="date" name="tanggal" class="form-input" value="<?= $max_date ?>" min="<?= $min_date ?>" max="<?= $max_date ?>" required>
            </div>
        </div>

        <!-- 2. Detil Aktivitas -->
        <div class="form-section">
            <label class="form-section-title" style="color: #6d28d9;"><span style="color:#8b5cf6; margin-right: 6px;">2.</span>Detil Aktivitas</label>
            <div class="form-field">
                <label class="form-sublabel">Tuliskan aktivitas yang telah dilaksanakan <span class="required" style="color: red;">*</span></label>
                <textarea name="deskripsi" class="form-textarea" rows="5" placeholder="Contoh: Rapat, Mengajar, dll..." required></textarea>
            </div>
        </div>

        <!-- 3. Waktu Pelaksanaan -->
        <div class="form-section">
            <label class="form-section-title" style="color: #6d28d9;"><span style="color:#8b5cf6; margin-right: 6px;">3.</span>Waktu Pelaksanaan</label>
            <div class="form-row">
                <div class="form-field">
                    <label class="form-sublabel">Jam Mulai <span class="required" style="color: red;">*</span></label>
                    <input type="time" name="jam_mulai" class="form-input" required>
                </div>
                <div class="form-field">
                    <label class="form-sublabel">Jam Selesai <span class="required" style="color: red;">*</span></label>
                    <input type="time" name="jam_selesai" class="form-input" required>
                </div>
            </div>
        </div>

        <!-- 4. Bukti Pendukung -->
        <div class="form-section">
            <label class="form-section-title" style="color: #6d28d9;"><span style="color:#8b5cf6; margin-right: 6px;">4.</span>Bukti Aktivitas</label>
            <div class="form-field">
                <label class="form-sublabel">Silahkan Upload Bukti Foto <span class="required" style="color: red;">*</span></label>
                <div class="upload-box" style="margin-top: 5px;">
                    <input type="file" name="bukti_foto" id="buktiFoto" class="input-file-hidden" accept="image/*" required>
                    <label for="buktiFoto" class="upload-area" style="border: 2px dashed #c4b5fd; background: #faf5ff;">
                        <div class="upload-icon" style="background: #ede9fe; color: #8b5cf6;"><i class="fas fa-camera"></i></div>
                        <div class="upload-text" style="color: #6d28d9;">Klik untuk foto/pilih gambar</div>
                    </label>
                    <img id="previewFoto" style="display:none; max-width: 100%; margin-top: 12px; border-radius: 8px; border: 1px solid #e2e8f0;">
                </div>
            </div>
        </div>

        <button type="submit" class="btn-submit-form" style="background: linear-gradient(135deg, #a78bfa, #8b5cf6); box-shadow: 0 4px 15px rgba(139, 92, 246, 0.3);">
            <i class="fas fa-paper-plane"></i> SIMPAN LAPORAN
        </button>
    </form>
    <?php else: ?>
    <div style="background: #fff; padding: 24px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; margin-top: -20px; position: relative; z-index: 10; text-align: center;">
        <i class="fas fa-clock" style="font-size: 48px; color: #a8a29e; margin-bottom: 16px;"></i>
        <h3 style="color: #1e293b; margin-bottom: 8px;">Belum Waktunya Menginput</h3>
        <p style="color: #64748b; font-size: 15px; margin-bottom: 20px;"><?= $cooldown_message ?></p>
        <?php if (!empty($waktu_tunggu)): ?>
            <div style="display: inline-block; background: #f1f5f9; padding: 10px 20px; border-radius: 8px; color: #334155; font-weight: bold;">
                <i class="fas fa-hourglass-half" style="color: #64748b; margin-right: 8px;"></i> Bisa input setelah pukul <?= $waktu_tunggu ?> WITA
            </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- Riwayat Aktivitas Harian (Recent) -->
    <div style="margin-top: 30px;">
        <h3 style="font-size: 18px; font-weight: 700; color: #1e293b; margin-bottom: 16px;">
            <i class="fas fa-history" style="color: #64748b;"></i> Riwayat Aktivitas Terbaru
        </h3>
        
        <?php if (!empty($riwayat_aktivitas)): ?>
            <div style="display: flex; flex-direction: column; gap: 12px;">
                <?php foreach ($riwayat_aktivitas as $a): ?>
                    <div style="background: #fff; border-radius: 12px; padding: 16px; box-shadow: 0 2px 4px rgba(0,0,0,0.04); border: 1px solid #f1f5f9;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">
                            <div>
                                <span style="display: inline-block; background: #f3e8ff; color: #7e22ce; font-size: 12px; font-weight: 600; padding: 4px 10px; border-radius: 20px; margin-bottom: 6px;">
                                    <?= date('d M Y', strtotime($a->tanggal)) ?>
                                </span>
                                <div style="font-size: 13px; color: #64748b; font-weight: 500; margin-bottom: 8px;">
                                    <i class="far fa-clock"></i> <?= date('H:i', strtotime($a->jam_mulai)) ?> - <?= date('H:i', strtotime($a->jam_selesai)) ?> WITA
                                </div>
                            </div>
                            <!-- Aksi edit -->
                            <a href="<?= base_url('karyawan/edit_aktivitas/'.$a->id) ?>" class="btn-sm btn-warning" style="border-radius: 6px; padding: 4px 10px; color: #fff; background: linear-gradient(135deg, #f59e0b, #d97706); text-decoration: none; font-size: 13px;" title="Edit Aktivitas">
                                <i class="fas fa-pen"></i>
                            </a>
                        </div>
                        
                        <p style="font-size: 14px; color: #334155; line-height: 1.5; margin: 0 0 12px 0;">
                            <?= nl2br(htmlspecialchars($a->deskripsi)) ?>
                        </p>
                        
                        <?php if ($a->bukti_foto): ?>
                            <a href="<?= base_url('uploads/aktivitas/'.$a->bukti_foto) ?>" target="_blank" style="display: inline-block; padding: 6px 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; color: #475569; text-decoration: none; font-weight: 500;">
                                <i class="fas fa-image" style="color: #64748b;"></i> Lihat Bukti
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state" style="background: #fff; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.04);">
                <i class="fas fa-clipboard-list" style="font-size: 40px; color: #cbd5e1;"></i>
                <p>Belum ada aktivitas yang dicatat.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.input-file-hidden {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    border: 0;
}
.upload-area {
    display: flex;
    align-items: center;
    gap: 12px;
    background: #f8fafc;
    border: 2px dashed #cbd5e1;
    padding: 16px;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.2s;
}
.upload-area:hover {
    background: #f1f5f9;
    border-color: #94a3b8;
}
.upload-icon {
    width: 40px;
    height: 40px;
    background: #e2e8f0;
    color: #475569;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
}
.upload-text {
    font-size: 14px;
    font-weight: 500;
    color: #475569;
}
.text-warning { color: #f59e0b !important; }
.text-danger { color: #ef4444 !important; }
</style>

<script>
document.getElementById('buktiFoto').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        // Validation size (max 5MB)
        if (file.size > 5 * 1024 * 1024) {
            alert('Ukuran file maksimal 5MB');
            this.value = '';
            document.getElementById('previewFoto').style.display = 'none';
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.getElementById('previewFoto');
            img.src = e.target.result;
            img.style.display = 'block';
        }
        reader.readAsDataURL(file);
    } else {
        document.getElementById('previewFoto').style.display = 'none';
    }
});
</script>
