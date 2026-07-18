<div class="form-pengajuan-page">
    <!-- Header dengan tombol back -->
    <div class="form-page-header">
        <a href="<?= base_url('karyawan/aktivitas') ?>" class="btn-back">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h2 style="color: #6d28d9;">EDIT LAPORAN HARIAN</h2>
    </div>

    <form method="POST" action="<?= base_url('karyawan/update_aktivitas/'.$aktivitas->id) ?>" class="form-pengajuan" enctype="multipart/form-data">
        
        <div class="form-note" style="background: #fffbeb; border: 1px solid #fde68a; color: #92400e;">
            <i class="fas fa-edit" style="color: #f59e0b;"></i>
            Perbarui data aktivitas yang sudah tercatat. Foto bukti tidak wajib diganti jika tidak ada perubahan.
        </div>
        
        <!-- 1. Tanggal Aktivitas -->
        <div class="form-section">
            <label class="form-section-title" style="color: #6d28d9;"><span style="color:#8b5cf6; margin-right: 6px;">1.</span>Tanggal Aktivitas</label>
            <div class="form-field">
                <label class="form-sublabel">Pilih Tanggal <span class="required" style="color: red;">*</span></label>
                <input type="date" name="tanggal" class="form-input" value="<?= $aktivitas->tanggal ?>" required>
            </div>
        </div>

        <!-- 2. Detil Aktivitas -->
        <div class="form-section">
            <label class="form-section-title" style="color: #6d28d9;"><span style="color:#8b5cf6; margin-right: 6px;">2.</span>Detil Aktivitas</label>
            <div class="form-field">
                <label class="form-sublabel">Tuliskan aktivitas yang telah dilaksanakan <span class="required" style="color: red;">*</span></label>
                <textarea name="deskripsi" class="form-textarea" rows="5" placeholder="Contoh: Rapat, Mengajar, dll..." required><?= htmlspecialchars($aktivitas->deskripsi) ?></textarea>
            </div>
        </div>

        <!-- 3. Waktu Pelaksanaan -->
        <div class="form-section">
            <label class="form-section-title" style="color: #6d28d9;"><span style="color:#8b5cf6; margin-right: 6px;">3.</span>Waktu Pelaksanaan</label>
            <div class="form-row">
                <div class="form-field">
                    <label class="form-sublabel">Jam Mulai <span class="required" style="color: red;">*</span></label>
                    <input type="time" name="jam_mulai" class="form-input" value="<?= $aktivitas->jam_mulai ?>" required>
                </div>
                <div class="form-field">
                    <label class="form-sublabel">Jam Selesai <span class="required" style="color: red;">*</span></label>
                    <input type="time" name="jam_selesai" class="form-input" value="<?= $aktivitas->jam_selesai ?>" required>
                </div>
            </div>
        </div>

        <!-- 4. Bukti Pendukung -->
        <div class="form-section">
            <label class="form-section-title" style="color: #6d28d9;"><span style="color:#8b5cf6; margin-right: 6px;">4.</span>Bukti Aktivitas</label>
            
            <?php if (!empty($aktivitas->bukti_foto)): ?>
            <div style="margin-bottom: 12px;">
                <p style="font-size: 13px; color: #64748b; margin-bottom: 8px; font-weight: 600;">
                    <i class="fas fa-image"></i> Foto saat ini:
                </p>
                <img src="<?= base_url('uploads/aktivitas/'.$aktivitas->bukti_foto) ?>" 
                     style="max-width: 100%; max-height: 200px; border-radius: 10px; border: 2px solid #e2e8f0; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            </div>
            <?php endif; ?>

            <div class="form-field">
                <label class="form-sublabel">Ganti Foto <span style="color: #64748b; font-weight: 400;">(Opsional, kosongkan jika tidak ingin mengganti)</span></label>
                <div class="upload-box" style="margin-top: 5px;">
                    <input type="file" name="bukti_foto" id="buktiFotoEdit" class="input-file-hidden" accept="image/*">
                    <label for="buktiFotoEdit" class="upload-area" style="border: 2px dashed #fde68a; background: #fffbeb;">
                        <div class="upload-icon" style="background: #fef3c7; color: #f59e0b;"><i class="fas fa-camera"></i></div>
                        <div class="upload-text" style="color: #92400e;">Klik untuk mengganti foto bukti</div>
                    </label>
                    <img id="previewFotoEdit" style="display:none; max-width: 100%; margin-top: 12px; border-radius: 8px; border: 1px solid #e2e8f0;">
                </div>
            </div>
        </div>

        <button type="submit" class="btn-submit-form" style="background: linear-gradient(135deg, #f59e0b, #d97706); box-shadow: 0 4px 15px rgba(217, 119, 6, 0.3);">
            <i class="fas fa-save"></i> SIMPAN PERUBAHAN
        </button>
    </form>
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
</style>

<script>
document.getElementById('buktiFotoEdit').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        if (file.size > 5 * 1024 * 1024) {
            alert('Ukuran file maksimal 5MB');
            this.value = '';
            document.getElementById('previewFotoEdit').style.display = 'none';
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.getElementById('previewFotoEdit');
            img.src = e.target.result;
            img.style.display = 'block';
        }
        reader.readAsDataURL(file);
    } else {
        document.getElementById('previewFotoEdit').style.display = 'none';
    }
});
</script>
