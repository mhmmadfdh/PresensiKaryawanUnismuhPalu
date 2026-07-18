<!-- Manajemen Backup -->
<style>
    .backup-container {
        animation: fadeUp 0.5s ease-out;
    }
    .modern-card {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        border: none;
        overflow: hidden;
        margin-bottom: 24px;
        transition: transform 0.3s ease;
    }
    .modern-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.08);
    }
    .card-gradient-primary {
        background: linear-gradient(135deg, #1E88E5 0%, #1565C0 100%);
        color: white;
    }
    .card-gradient-success {
        background: linear-gradient(135deg, #2E7D32 0%, #1B5E20 100%);
        color: white;
    }
    .modern-card-header {
        padding: 20px 24px;
        display: flex;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid rgba(0,0,0,0.05);
    }
    .modern-card-header.dark-header {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }
    .modern-card-header i {
        font-size: 20px;
    }
    .modern-card-header h6 {
        margin: 0;
        font-size: 1.1rem;
        font-weight: 700;
        letter-spacing: 0.5px;
    }
    .modern-btn {
        border-radius: 12px;
        padding: 14px;
        font-weight: 600;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        border: none;
    }
    .modern-btn-primary {
        background: linear-gradient(135deg, #1E88E5 0%, #1565C0 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(30,136,229,0.3);
    }
    .modern-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(30,136,229,0.4);
        color: white;
    }
    .custom-select {
        border-radius: 10px;
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
        height: auto;
        font-weight: 500;
        color: #334155;
        transition: all 0.3s ease;
    }
    .custom-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59,130,246,0.1);
    }
    .backup-list-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        border-bottom: 1px solid #f1f5f9;
        transition: background 0.3s ease;
    }
    .backup-list-item:hover {
        background: #f8fafc;
    }
    .backup-list-item:last-child {
        border-bottom: none;
    }
    .backup-icon-wrapper {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .icon-full { background: #dcfce7; color: #16a34a; }
    .icon-db { background: #e0f2fe; color: #0284c7; }
    
    .backup-info {
        flex: 1;
        margin: 0 16px;
    }
    .backup-name {
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 4px;
        font-size: 1rem;
    }
    .backup-meta {
        display: flex;
        align-items: center;
        gap: 16px;
        font-size: 0.85rem;
        color: #64748b;
    }
    .backup-meta span {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .backup-actions {
        display: flex;
        gap: 8px;
    }
    .action-btn {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        transition: all 0.3s ease;
        color: white;
    }
    .btn-download { background: #3b82f6; box-shadow: 0 4px 10px rgba(59,130,246,0.2); }
    .btn-download:hover { background: #2563eb; transform: translateY(-2px); box-shadow: 0 6px 15px rgba(59,130,246,0.3); color: white;}
    .btn-delete { background: #ef4444; box-shadow: 0 4px 10px rgba(239,68,68,0.2); }
    .btn-delete:hover { background: #dc2626; transform: translateY(-2px); box-shadow: 0 6px 15px rgba(239,68,68,0.3); color: white;}
    
    .loader-container {
        display: none;
        text-align: center;
        padding: 30px 20px;
    }
    .loader-spinner {
        width: 50px;
        height: 50px;
        border: 4px solid #e2e8f0;
        border-top: 4px solid #3b82f6;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin: 0 auto 16px;
    }
    @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="row backup-container">
    <div class="col-lg-4">
        <!-- Manual Backup Card -->
        <div class="modern-card">
            <div class="modern-card-header dark-header">
                <i class="fas fa-cloud-upload-alt text-primary"></i>
                <h6 style="color: #0f172a;">Manual Backup</h6>
            </div>
            <div class="card-body" style="padding: 24px;">
                <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 24px;">Pilih jenis pencadangan data Anda. Proses <strong>Full Backup</strong> mungkin memerlukan waktu ekstra tergantung ukuran file foto di server.</p>
                
                <form action="<?= base_url('admin/lakukan_backup') ?>" method="POST" id="formBackup">
                    <div class="form-group" style="margin-bottom: 24px;">
                        <label style="font-weight: 600; color: #334155; margin-bottom: 8px; display: block;"><i class="fas fa-layer-group"></i> Jenis Backup</label>
                        <select name="tipe" class="form-control custom-select" required>
                            <option value="database">📦 Hanya Database (Proses Cepat)</option>
                            <option value="full">🚀 Full System + Database (Lengkap)</option>
                        </select>
                    </div>
                    
                    <button type="button" class="btn modern-btn modern-btn-primary btn-block" onclick="showConfirm('Apakah Anda yakin ingin melakukan backup sekarang? Jangan tutup halaman selama proses berlangsung.', function() { document.getElementById('formBackup').style.display='none'; document.getElementById('loader').style.display='block'; document.getElementById('formBackup').submit(); })">
                        <i class="fas fa-download"></i> Mulai Backup Sekarang
                    </button>
                </form>
                
                <div id="loader" class="loader-container">
                    <div class="loader-spinner"></div>
                    <h6 style="font-weight: 700; color: #0f172a;">Sedang Memproses...</h6>
                    <p style="color: #64748b; font-size: 0.85rem; margin: 0;">Sistem sedang mengemas data Anda.<br>Harap jangan menutup halaman ini.</p>
                </div>
            </div>
        </div>

        <!-- Info Auto Backup -->
        <div class="modern-card card-gradient-primary">
            <div class="card-body" style="padding: 24px;">
                <div style="display: flex; gap: 16px; align-items: flex-start;">
                    <div style="font-size: 32px; background: rgba(255,255,255,0.2); width: 60px; height: 60px; border-radius: 16px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="fas fa-sync-alt fa-spin-hover"></i>
                    </div>
                    <div>
                        <h6 style="font-size: 1.1rem; font-weight: 700; margin-bottom: 8px;">Auto-Backup Aktif</h6>
                        <p style="font-size: 0.85rem; opacity: 0.9; margin-bottom: 12px; line-height: 1.5;">Sistem secara diam-diam mencadangkan database di latar belakang sesuai jadwal.</p>
                        <a href="<?= base_url('admin/pengaturan') ?>" class="btn btn-sm" style="background: white; color: #1E88E5; font-weight: 700; border-radius: 8px;">Ubah Jadwal</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <!-- Riwayat Backup -->
        <div class="modern-card">
            <div class="modern-card-header dark-header" style="justify-content: space-between;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <i class="fas fa-history text-primary"></i>
                    <h6 style="color: #0f172a;">Riwayat File Backup</h6>
                </div>
                <span style="background: #e2e8f0; color: #475569; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 700;">Total: <?= count($backups) ?> File</span>
            </div>
            
            <div class="card-body" style="padding: 0;">
                <?php if (empty($backups)): ?>
                    <div style="padding: 60px 20px; text-align: center;">
                        <img src="https://cdn-icons-png.flaticon.com/512/7486/7486747.png" alt="Empty" style="width: 120px; opacity: 0.5; margin-bottom: 20px;">
                        <h6 style="font-weight: 700; color: #475569;">Belum Ada Riwayat Backup</h6>
                        <p style="color: #94a3b8; font-size: 0.9rem;">Lakukan backup pertama Anda menggunakan panel di sebelah kiri.</p>
                    </div>
                <?php else: ?>
                    <div style="max-height: 600px; overflow-y: auto;">
                        <?php foreach ($backups as $b): ?>
                            <div class="backup-list-item">
                                <?php if ($b['type'] === 'Full System'): ?>
                                    <div class="backup-icon-wrapper icon-full"><i class="fas fa-box-open"></i></div>
                                <?php else: ?>
                                    <div class="backup-icon-wrapper icon-db"><i class="fas fa-database"></i></div>
                                <?php endif; ?>
                                
                                <div class="backup-info">
                                    <div class="backup-name"><?= htmlspecialchars($b['name']) ?></div>
                                    <div class="backup-meta">
                                        <span><i class="far fa-calendar-alt"></i> <?= date('d M Y, H:i', strtotime($b['date'])) ?></span>
                                        <span><i class="fas fa-hdd"></i> <?= $b['size'] ?></span>
                                        <?php if ($b['type'] === 'Full System'): ?>
                                            <span style="color: #16a34a; font-weight: 600;"><i class="fas fa-check-circle"></i> Full Backup</span>
                                        <?php else: ?>
                                            <span style="color: #0284c7; font-weight: 600;"><i class="fas fa-check-circle"></i> Database</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <div class="backup-actions">
                                    <a href="<?= base_url('admin/download_backup/' . urlencode($b['name'])) ?>" class="action-btn btn-download" title="Download ke Komputer">
                                        <i class="fas fa-cloud-download-alt"></i>
                                    </a>
                                    <button type="button" class="action-btn btn-delete" title="Hapus Permanen" onclick="showConfirm('Menghapus file backup tidak dapat dibatalkan. Yakin ingin menghapus?', function() { window.location.href='<?= base_url('admin/hapus_backup/' . urlencode($b['name'])) ?>'; })">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
