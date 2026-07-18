<!-- Pengaturan Sistem -->
<div class="form-page" style="max-width: 100%;">
    <form method="POST" action="<?= base_url('admin/pengaturan') ?>">
        
        <div style="display: flex; flex-wrap: wrap; gap: 20px; align-items: flex-start;">
            
            <!-- KOLOM KIRI: PRESENSI & SISTEM -->
            <div style="flex: 1 1 550px;">
                <div class="form-card">
                    <div class="form-card-header">
                        <h3><i class="fas fa-cog"></i> Pengaturan Presensi & Sistem</h3>
                    </div>
                    <div class="form-card-body">
                        
                        <!-- Umum -->
                        <div class="settings-section">
                            <h4 class="section-title"><i class="fas fa-building"></i> Umum</h4>
                            <div class="form-group">
                                <label for="nama_perusahaan"><i class="fas fa-building"></i> Nama Perusahaan</label>
                                <input type="text" id="nama_perusahaan" name="nama_perusahaan" class="form-control"
                                       value="<?= htmlspecialchars($settings['nama_perusahaan']) ?>">
                            </div>
                        </div>

                        <!-- Waktu Presensi -->
                        <div class="settings-section">
                            <h4 class="section-title"><i class="fas fa-clock"></i> Waktu Presensi</h4>
                            <p class="section-desc">Karyawan yang absen melewati batas jam masuk akan dicatat <strong class="text-danger">Terlambat</strong>.</p>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="jam_masuk"><i class="fas fa-sign-in-alt"></i> Batas Jam Masuk <span class="required">*</span></label>
                                    <input type="time" id="jam_masuk" name="jam_masuk" class="form-control form-control-lg" value="<?= $settings['jam_masuk'] ?>" required>
                                    <small class="form-help">Absen setelah jam ini = <span class="text-danger">Terlambat</span></small>
                                </div>
                                <div class="form-group">
                                    <label for="jam_pulang"><i class="fas fa-sign-out-alt"></i> Jam Pulang Normal</label>
                                    <input type="time" id="jam_pulang" name="jam_pulang" class="form-control form-control-lg" value="<?= $settings['jam_pulang'] ?>">
                                    <small class="form-help">Referensi jam pulang normal</small>
                                </div>
                            </div>
                        </div>

                        <!-- Aktivitas Harian -->
                        <div class="settings-section">
                            <h4 class="section-title"><i class="fas fa-clipboard-list"></i> Laporan Aktivitas Harian</h4>
                            <p class="section-desc">Atur waktu jeda (cooldown) setelah absen masuk sebelum karyawan diizinkan menginput aktivitas pertama.</p>
                            <div class="form-group">
                                <label for="cooldown_jam_aktivitas"><i class="fas fa-hourglass-half"></i> Jeda Waktu Setelah Absen Masuk <span class="required">*</span></label>
                                <div class="input-group-suffix" style="display: flex; align-items: center; max-width: 200px;">
                                    <input type="number" step="0.5" id="cooldown_jam_aktivitas" name="cooldown_jam_aktivitas" class="form-control"
                                           value="<?= $settings['cooldown_jam_aktivitas'] ?>" min="0" max="24" required style="flex: 1;">
                                    <span class="suffix-label" style="margin-left: 10px; font-weight: 600; color: var(--text-secondary);">jam</span>
                                </div>
                                <small class="form-help">Berapa jam setelah absen masuk karyawan baru bisa menginput laporan aktivitas pertama (misal: 2, atau 0 untuk langsung bisa input tanpa jeda)</small>
                            </div>
                        </div>

                        <!-- Keamanan Presensi -->
                        <div class="settings-section">
                            <h4 class="section-title"><i class="fas fa-shield-alt"></i> Keamanan Presensi</h4>
                            <p class="section-desc">Aktifkan verifikasi selfie dan lokasi GPS agar presensi lebih aman.</p>
                            <div class="form-row">
                                <div class="form-group">
                                    <label><i class="fas fa-camera"></i> Wajib Selfie</label>
                                    <select name="wajib_selfie" class="form-control">
                                        <option value="1" <?= $settings['wajib_selfie'] == '1' ? 'selected' : '' ?>>✅ Aktif (Wajib Selfie)</option>
                                        <option value="0" <?= $settings['wajib_selfie'] == '0' ? 'selected' : '' ?>>❌ Nonaktif</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label><i class="fas fa-map-marker-alt"></i> Wajib Validasi Lokasi GPS</label>
                                    <select name="wajib_lokasi" class="form-control">
                                        <option value="1" <?= $settings['wajib_lokasi'] == '1' ? 'selected' : '' ?>>✅ Aktif (Wajib di Kantor)</option>
                                        <option value="0" <?= $settings['wajib_lokasi'] == '0' ? 'selected' : '' ?>>❌ Nonaktif</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Lokasi Kantor -->
                        <div class="settings-section">
                            <h4 class="section-title"><i class="fas fa-map-marker-alt"></i> Lokasi Kantor</h4>
                            <p class="section-desc">
                                Koordinat yang digunakan untuk memvalidasi lokasi karyawan saat presensi.
                                <a href="https://maps.google.com" target="_blank" class="map-link"><i class="fas fa-map"></i> Buka Google Maps</a>
                                → klik kanan pada kantor → salin koordinat.
                            </p>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="kantor_latitude"><i class="fas fa-map-pin"></i> Latitude Kantor</label>
                                    <input type="text" id="kantor_latitude" name="kantor_latitude" class="form-control"
                                           value="<?= $settings['kantor_latitude'] ?>" placeholder="Contoh: -6.200000">
                                    <small class="form-help">Angka negatif untuk lintang selatan</small>
                                </div>
                                <div class="form-group">
                                    <label for="kantor_longitude"><i class="fas fa-map-pin"></i> Longitude Kantor</label>
                                    <input type="text" id="kantor_longitude" name="kantor_longitude" class="form-control"
                                           value="<?= $settings['kantor_longitude'] ?>" placeholder="Contoh: 106.816666">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="radius_meter"><i class="fas fa-circle-notch"></i> Radius Toleransi</label>
                                    <div class="input-group-suffix">
                                        <input type="number" id="radius_meter" name="radius_meter" class="form-control"
                                               value="<?= $settings['radius_meter'] ?>" min="10" max="5000" placeholder="200">
                                        <span class="suffix-label">meter</span>
                                    </div>
                                    <small class="form-help">Karyawan harus berada dalam radius ini dari kantor (min. 10m)</small>
                                </div>
                                <div class="form-group">
                                    <!-- Map Preview Button -->
                                    <label>&nbsp;</label>
                                    <a href="https://www.google.com/maps?q=<?= $settings['kantor_latitude'] ?>,<?= $settings['kantor_longitude'] ?>"
                                       target="_blank" class="btn btn-info btn-block">
                                        <i class="fas fa-map-marked-alt"></i> Lihat di Google Maps
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Manajemen Data -->
                        <div class="settings-section" style="border-bottom: none; margin-bottom: 0; padding-bottom: 0;">
                            <h4 class="section-title"><i class="fas fa-database"></i> Manajemen Data</h4>
                            <p class="section-desc">Atur fitur pengelolaan dan penghapusan data untuk menghemat storage server.</p>
                            <div class="form-group">
                                <label><i class="fas fa-eraser"></i> Fitur Clear Foto Presensi</label>
                                <select name="fitur_clear_foto" class="form-control">
                                    <option value="1" <?= (isset($settings['fitur_clear_foto']) && $settings['fitur_clear_foto'] == '1') ? 'selected' : '' ?>>✅ Aktif (Ganti tombol "Hapus Semua" menjadi "Clear Foto")</option>
                                    <option value="0" <?= (!isset($settings['fitur_clear_foto']) || $settings['fitur_clear_foto'] == '0') ? 'selected' : '' ?>>❌ Nonaktif (Gunakan tombol "Hapus Semua Data" standar)</option>
                                </select>
                                <small class="form-text text-muted" style="margin-top: 8px;">
                                    Jika diaktifkan, tombol hapus semua data di menu Rekap Presensi akan diubah menjadi tombol untuk sekadar menghapus foto selfie absensi, tanpa menghapus data log jam presensi dan GPS-nya.
                                </small>
                            </div>
                            
                            <div class="form-group" style="margin-top: 15px;">
                                <label><i class="fas fa-history"></i> Interval Auto-Backup Database</label>
                                <select name="interval_backup" class="form-control">
                                    <option value="30" <?= (isset($settings['interval_backup']) && $settings['interval_backup'] == '30') ? 'selected' : '' ?>>1 Bulan (30 Hari)</option>
                                    <option value="90" <?= (isset($settings['interval_backup']) && $settings['interval_backup'] == '90') ? 'selected' : '' ?>>3 Bulan (90 Hari)</option>
                                    <option value="365" <?= (isset($settings['interval_backup']) && $settings['interval_backup'] == '365') ? 'selected' : '' ?>>1 Tahun (365 Hari)</option>
                                </select>
                                <small class="form-text text-muted" style="margin-top: 8px;">
                                    Pilih rentang waktu untuk menjalankan backup database secara otomatis di latar belakang.
                                </small>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>

            <!-- KOLOM KANAN: SHALAT & STATUS -->
            <div style="flex: 1 1 400px;">
                
                <!-- Pengaturan Shalat -->
                <div class="form-card" style="margin-bottom: 20px;">
                    <div class="form-card-header" style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                        <h3 style="color: #0f172a;"><i class="fas fa-mosque" style="color: #10b981;"></i> Pengaturan Absensi Shalat</h3>
                    </div>
                    <div class="form-card-body">
                        <p class="section-desc">Atur waktu absensi shalat dzuhur dan ashar. Tombol absen shalat hanya muncul di dashboard karyawan saat dalam rentang waktu yang ditentukan.</p>
                        
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label><i class="fas fa-toggle-on"></i> Fitur Absensi Shalat</label>
                            <select name="fitur_shalat_aktif" class="form-control">
                                <option value="1" <?= $settings['fitur_shalat_aktif'] == '1' ? 'selected' : '' ?>>✅ Aktif</option>
                                <option value="0" <?= $settings['fitur_shalat_aktif'] == '0' ? 'selected' : '' ?>>❌ Nonaktif</option>
                            </select>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="jam_mulai_dzuhur"><i class="fas fa-sun text-warning"></i> Dzuhur - Mulai</label>
                                <input type="time" id="jam_mulai_dzuhur" name="jam_mulai_dzuhur" class="form-control"
                                       value="<?= $settings['jam_mulai_dzuhur'] ?>">
                            </div>
                            <div class="form-group">
                                <label for="jam_selesai_dzuhur"><i class="fas fa-sun text-warning"></i> Selesai</label>
                                <input type="time" id="jam_selesai_dzuhur" name="jam_selesai_dzuhur" class="form-control"
                                       value="<?= $settings['jam_selesai_dzuhur'] ?>">
                            </div>
                        </div>
                        
                        <div class="form-row" style="margin-top: 10px;">
                            <div class="form-group">
                                <label for="jam_mulai_ashar"><i class="fas fa-cloud-sun text-warning"></i> Ashar - Mulai</label>
                                <input type="time" id="jam_mulai_ashar" name="jam_mulai_ashar" class="form-control"
                                       value="<?= $settings['jam_mulai_ashar'] ?>">
                            </div>
                            <div class="form-group">
                                <label for="jam_selesai_ashar"><i class="fas fa-cloud-sun text-warning"></i> Selesai</label>
                                <input type="time" id="jam_selesai_ashar" name="jam_selesai_ashar" class="form-control"
                                       value="<?= $settings['jam_selesai_ashar'] ?>">
                            </div>
                        </div>
                    </div>
                </div>



                <!-- Preview Aktif -->
                <div class="form-card">
                    <div class="form-card-header">
                        <h3><i class="fas fa-eye"></i> Status Pengaturan Aktif</h3>
                    </div>
                    <div class="form-card-body">
                        <div class="settings-preview">
                            <div class="preview-item">
                                <span class="preview-label">Batas Masuk</span>
                                <span class="preview-value preview-masuk"><?= $settings['jam_masuk'] ?> WITA</span>
                            </div>
                            <div class="preview-item">
                                <span class="preview-label">Jam Pulang</span>
                                <span class="preview-value preview-pulang"><?= $settings['jam_pulang'] ?> WITA</span>
                            </div>
                            <div class="preview-item">
                                <span class="preview-label">Selfie</span>
                                <span class="preview-value"><?= $settings['wajib_selfie'] == '1' ? '✅ Wajib' : '❌ Nonaktif' ?></span>
                            </div>
                            <div class="preview-item">
                                <span class="preview-label">Validasi GPS</span>
                                <span class="preview-value"><?= $settings['wajib_lokasi'] == '1' ? '✅ Wajib' : '❌ Nonaktif' ?></span>
                            </div>
                            <div class="preview-item">
                                <span class="preview-label">Radius Kantor</span>
                                <span class="preview-value"><?= $settings['radius_meter'] ?>m</span>
                            </div>
                            <div class="preview-item">
                                <span class="preview-label">Koordinat</span>
                                <span class="preview-value" style="font-size:12px"><?= $settings['kantor_latitude'] ?>, <?= $settings['kantor_longitude'] ?></span>
                            </div>
                            <div class="preview-item" style="border-top: 1px dashed #e2e8f0; margin-top: 5px; padding-top: 10px;">
                                <span class="preview-label">Fitur Shalat</span>
                                <span class="preview-value"><?= $settings['fitur_shalat_aktif'] == '1' ? '✅ Aktif' : '❌ Nonaktif' ?></span>
                            </div>
                            <?php if ($settings['fitur_shalat_aktif'] == '1'): ?>
                            <div class="preview-item">
                                <span class="preview-label">Dzuhur</span>
                                <span class="preview-value"><?= $settings['jam_mulai_dzuhur'] ?> - <?= $settings['jam_selesai_dzuhur'] ?></span>
                            </div>
                            <div class="preview-item">
                                <span class="preview-label">Ashar</span>
                                <span class="preview-value"><?= $settings['jam_mulai_ashar'] ?> - <?= $settings['jam_selesai_ashar'] ?></span>
                            </div>
                            <?php endif; ?>
                            <div class="preview-item" style="border-top: 1px dashed #e2e8f0; margin-top: 5px; padding-top: 10px;">
                                <span class="preview-label">Jeda Aktivitas</span>
                                <span class="preview-value"><?= $settings['cooldown_jam_aktivitas'] ?> Jam</span>
                            </div>
                            <div class="preview-item">
                                <span class="preview-label">Clear Foto</span>
                                <span class="preview-value"><?= (isset($settings['fitur_clear_foto']) && $settings['fitur_clear_foto'] == '1') ? '✅ Aktif' : '❌ Nonaktif' ?></span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Simpan Button -->
        <div class="form-card" style="position: sticky; bottom: 20px; z-index: 100; margin-top: 20px; box-shadow: 0 -4px 15px rgba(0,0,0,0.1); border: 1px solid #e2e8f0;">
            <div class="form-card-body" style="display: flex; justify-content: space-between; align-items: center; padding: 15px 24px;">
                <div class="settings-info" style="margin-bottom: 0; flex: 1; margin-right: 20px; font-size: 14px; background: #eff6ff; padding: 12px 15px; border-radius: 8px; border-left: 4px solid #3b82f6;">
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <i class="fas fa-info-circle" style="color: #3b82f6;"></i>
                        <span>Perubahan pengaturan ini akan langsung diterapkan untuk presensi berikutnya. Data presensi lama tidak akan berubah.</span>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-lg" style="min-width: 250px; padding: 12px 24px; box-shadow: 0 4px 6px rgba(59, 130, 246, 0.3);">
                    <i class="fas fa-save"></i> Simpan Pengaturan
                </button>
            </div>
        </div>

    </form>
</div>
