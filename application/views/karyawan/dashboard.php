<div class="dashboard-karyawan">

    <!-- Top Section: Greeting & Clock -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px; margin-bottom: 8px;">
        
        <!-- Greeting -->
        <div class="greeting-card" style="height: 100%; display: flex; flex-direction: column; justify-content: center; position: relative; overflow: hidden; border-radius: var(--radius-lg); padding: 28px 24px;">
            <div style="position: relative; z-index: 2;">
                <h2 style="font-size: 24px; font-weight: 800; margin-bottom: 8px; letter-spacing: -0.5px;">Halo, <?= $user->nama ?>! 👋</h2>
                <p class="jabatan-text" style="font-size: 14px; opacity: 0.95; margin: 0; padding: 4px 12px; background: rgba(255,255,255,0.2); display: inline-block; border-radius: 20px; font-weight: 600;"><?= $user->jabatan ?: 'Karyawan' ?></p>
            </div>
            <div style="position: absolute; right: -10px; bottom: -20px; font-size: 120px; opacity: 0.15; z-index: 1;">
                <i class="fas fa-user-circle"></i>
            </div>
        </div>

        <?php 
            $sekarang = date('H:i');
            $is_dzuhur_time = ($sekarang >= $jam_shalat['dzuhur']['mulai'] && $sekarang <= $jam_shalat['dzuhur']['selesai']);
            $is_ashar_time  = ($sekarang >= $jam_shalat['ashar']['mulai'] && $sekarang <= $jam_shalat['ashar']['selesai']);
        ?>

        <!-- Clock -->
        <div class="clock-card" style="height: 100%; display: flex; flex-direction: column; justify-content: center; align-items: center; border: 1px solid rgba(226, 232, 240, 0.8); border-radius: var(--radius-lg); background: rgba(255, 255, 255, 0.9); padding: 24px;">
            <div class="date-display" style="font-size: 14px; font-weight: 700; color: var(--primary); background: var(--primary-bg); padding: 6px 16px; border-radius: 20px;">
                <i class="fas fa-calendar-alt" style="margin-right: 6px;"></i>
                <span><?= date('l, d F Y') ?></span>
            </div>
            <div class="clock-display" id="liveClock" style="font-size: 42px; margin: 12px 0; letter-spacing: 1px;"><?= date('H:i:s') ?></div>
            <p class="clock-label" style="font-weight: 600; color: var(--text-secondary); margin: 0;">Waktu Server (WITA)</p>
        </div>

    </div>

    <!-- Banner Styles -->
    <style>
    .status-banner {
        display: flex;
        align-items: center;
        gap: 24px;
        padding: 24px 28px;
        border-radius: 16px;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.4);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        background: linear-gradient(135deg, #ffffff, #f8fafc);
    }
    
    .status-banner::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 6px;
    }

    .status-cuti::before {
        background: #3b82f6; /* Blue for Cuti */
    }

    .status-dinas-luar::before {
        background: #8b5cf6; /* Purple for Dinas Luar */
    }

    .status-libur::before {
        background: #f97316; /* Orange for Holiday */
    }

    .status-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 64px;
        height: 64px;
        border-radius: 50%;
        font-size: 28px;
        flex-shrink: 0;
    }

    .status-cuti .status-icon {
        background: #eff6ff;
        color: #3b82f6;
        box-shadow: 0 0 0 8px rgba(59, 130, 246, 0.1);
    }

    .status-dinas-luar .status-icon {
        background: #f5f3ff;
        color: #8b5cf6;
        box-shadow: 0 0 0 8px rgba(139, 92, 246, 0.1);
    }

    .status-libur .status-icon {
        background: #fff7ed;
        color: #f97316;
        box-shadow: 0 0 0 8px rgba(249, 115, 22, 0.1);
    }

    .status-content {
        flex-grow: 1;
    }

    .status-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 8px;
    }

    .status-header h3 {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        letter-spacing: -0.01em;
    }

    .status-badge {
        font-size: 12px;
        font-weight: 600;
        padding: 4px 12px;
        border-radius: 20px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-cuti .status-badge {
        background: #eff6ff;
        color: #2563eb;
        border: 1px solid #bfdbfe;
    }

    .status-dinas-luar .status-badge {
        background: #f5f3ff;
        color: #7c3aed;
        border: 1px solid #ddd6fe;
    }

    .status-libur .status-badge {
        background: #fff7ed;
        color: #ea580c;
        border: 1px solid #ffedd5;
    }

    .status-content p {
        margin: 0;
        color: #64748b;
        font-size: 15px;
        line-height: 1.5;
    }

    @media (max-width: 576px) {
        .status-banner {
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
            padding: 20px;
        }
        .status-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }
    }
    </style>

    <!-- Holiday Banner or Attendance Buttons -->
    <?php if (!empty($hari_libur)): ?>
        <div class="status-banner status-libur">
            <div class="status-icon">
                <i class="fas fa-calendar-times"></i>
            </div>
            <div class="status-content">
                <div class="status-header">
                    <h3>Presensi Tidak Tersedia</h3>
                    <span class="status-badge">Libur</span>
                </div>
                <p>Hari ini adalah <strong><?= htmlspecialchars($hari_libur) ?></strong>.</p>
                <p>Presensi tidak dapat dilakukan pada hari libur dan akhir pekan.</p>
            </div>
        </div>
    <?php else: ?>
    
    <?php if ($presensi && in_array(strtoupper($presensi->status), ['CUTI', 'DINAS LUAR'])): ?>
        <!-- Display ONLY Banner when on Leave/Duty -->
        <div class="status-banner status-<?= strtolower(str_replace(' ', '-', $presensi->status)) ?>">
            <div class="status-icon">
                <i class="fas <?= strtoupper($presensi->status) === 'CUTI' ? 'fa-plane-departure' : 'fa-briefcase' ?>"></i>
            </div>
            <div class="status-content">
                <div class="status-header">
                    <h3>Status Kehadiran</h3>
                    <span class="status-badge"><?= htmlspecialchars($presensi->status) ?></span>
                </div>
                <p>Pengajuan Anda telah disetujui. Anda tidak perlu melakukan presensi hadir hari ini.</p>
            </div>
        </div>
    <?php else: ?>
    <!-- Attendance Buttons -->
    <div class="attendance-actions" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px;">
        <!-- 1. MASUK -->
        <?php if (!$presensi): ?>
            <button type="button" class="btn-attendance btn-masuk" onclick="bukaModal('masuk')">
                <i class="fas fa-sign-in-alt"></i>
                <div>
                    <span class="btn-attendance-label">Absen Masuk</span>
                    <span class="btn-attendance-time">Foto selfie + GPS diperlukan</span>
                </div>
            </button>
        <?php else: ?>
            <div class="btn-attendance btn-masuk completed">
                <i class="fas fa-check-circle"></i>
                <div>
                    <span class="btn-attendance-label">Sudah Absen Masuk</span>
                    <span class="btn-attendance-time">
                        <i class="fas fa-clock"></i> <?= date('H:i', strtotime($presensi->jam_masuk)) ?> WITA
                        <?php if ($presensi->status === 'Terlambat'): ?>
                            <span class="badge badge-danger">Terlambat</span>
                        <?php else: ?>
                            <span class="badge badge-success">Tepat Waktu</span>
                        <?php endif; ?>
                        <?php if ($presensi->jarak_masuk !== null): ?>
                            &bull; <i class="fas fa-map-marker-alt"></i> <?= $presensi->jarak_masuk ?>m
                        <?php endif; ?>
                    </span>
                </div>
                <?php if ($presensi->foto_masuk): ?>
                <img src="<?= base_url('uploads/selfie/' . $presensi->foto_masuk) ?>" class="selfie-thumb" title="Foto Masuk">
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- 2. SHALAT DZUHUR -->
        <?php if (!empty($fitur_shalat_aktif)): ?>
            <?php if (isset($shalat_hari_ini['dzuhur'])): ?>
                <div class="btn-attendance btn-dzuhur completed">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <span class="btn-attendance-label">Shalat Dzuhur</span>
                        <span class="btn-attendance-time">
                            <?php if ($shalat_hari_ini['dzuhur']->status === 'Shalat'): ?>
                                ✅ Sudah Shalat (<?= date('H:i', strtotime($shalat_hari_ini['dzuhur']->jam_absen)) ?>)
                            <?php else: ?>
                                ⚠️ Tidak Shalat
                            <?php endif; ?>
                        </span>
                    </div>
                </div>
            <?php else: ?>
                <button type="button" class="btn-attendance btn-dzuhur <?= !$is_dzuhur_time ? 'disabled' : '' ?>" 
                    <?= $is_dzuhur_time ? 'onclick="bukaModalShalat(\'dzuhur\')"' : 'title="Belum saatnya Shalat Dzuhur"' ?>>
                    <i class="fas fa-mosque"></i>
                    <div>
                        <span class="btn-attendance-label">Absen Shalat Dzuhur</span>
                        <span class="btn-attendance-time"><?= $jam_shalat['dzuhur']['mulai'] ?> - <?= $jam_shalat['dzuhur']['selesai'] ?> WITA</span>
                    </div>
                </button>
            <?php endif; ?>
        <?php endif; ?>

        <!-- 3. SHALAT ASHAR -->
        <?php if (!empty($fitur_shalat_aktif)): ?>
            <?php if (isset($shalat_hari_ini['ashar'])): ?>
                <div class="btn-attendance btn-ashar completed">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <span class="btn-attendance-label">Shalat Ashar</span>
                        <span class="btn-attendance-time">
                            <?php if ($shalat_hari_ini['ashar']->status === 'Shalat'): ?>
                                ✅ Sudah Shalat (<?= date('H:i', strtotime($shalat_hari_ini['ashar']->jam_absen)) ?>)
                            <?php else: ?>
                                ⚠️ Tidak Shalat
                            <?php endif; ?>
                        </span>
                    </div>
                </div>
            <?php else: ?>
                <button type="button" class="btn-attendance btn-ashar <?= !$is_ashar_time ? 'disabled' : '' ?>" 
                    <?= $is_ashar_time ? 'onclick="bukaModalShalat(\'ashar\')"' : 'title="Belum saatnya Shalat Ashar"' ?>>
                    <i class="fas fa-mosque"></i>
                    <div>
                        <span class="btn-attendance-label">Absen Shalat Ashar</span>
                        <span class="btn-attendance-time"><?= $jam_shalat['ashar']['mulai'] ?> - <?= $jam_shalat['ashar']['selesai'] ?> WITA</span>
                    </div>
                </button>
            <?php endif; ?>
        <?php endif; ?>

        <!-- 4. PULANG -->
        <?php if (!$presensi): ?>
            <!-- Belum masuk, pulang disabled -->
            <div class="btn-attendance btn-pulang disabled">
                <i class="fas fa-sign-out-alt"></i>
                <div>
                    <span class="btn-attendance-label">Absen Pulang</span>
                    <span class="btn-attendance-time">Absen masuk terlebih dahulu</span>
                </div>
            </div>
        <?php elseif (!$presensi->jam_pulang): ?>
            <!-- Sudah masuk, belum pulang -->
            <button type="button" class="btn-attendance btn-pulang" onclick="bukaModal('pulang')">
                <i class="fas fa-sign-out-alt"></i>
                <div>
                    <span class="btn-attendance-label">Absen Pulang</span>
                    <span class="btn-attendance-time">Foto selfie + GPS diperlukan</span>
                </div>
            </button>
        <?php else: ?>
            <!-- Sudah pulang -->
            <div class="btn-attendance btn-pulang completed">
                <i class="fas fa-check-circle"></i>
                <div>
                    <span class="btn-attendance-label">Sudah Absen Pulang</span>
                    <span class="btn-attendance-time">
                        <i class="fas fa-clock"></i> <?= date('H:i', strtotime($presensi->jam_pulang)) ?> WITA
                        <?php if ($presensi->jarak_pulang !== null): ?>
                            &bull; <i class="fas fa-map-marker-alt"></i> <?= $presensi->jarak_pulang ?>m
                        <?php endif; ?>
                        <?php if (!empty($presensi->status_pulang)): ?>
                            <?php if ($presensi->status_pulang === 'Pulang Cepat'): ?>
                                <span class="badge badge-warning">Pulang Cepat</span>
                            <?php elseif ($presensi->status_pulang === 'Jam Kerja Tidak Terpenuhi'): ?>
                                <span class="badge badge-danger">Jam Kerja Tidak Terpenuhi</span>
                            <?php elseif ($presensi->status_pulang === 'Jam Kerja Efektif'): ?>
                                <span class="badge badge-success" style="background-color: #059669;">Jam Kerja Efektif</span>
                            <?php elseif ($presensi->status_pulang === 'Jam Kerja Terpenuhi'): ?>
                                <span class="badge badge-success" style="background-color: #047857;">Jam Kerja Terpenuhi</span>
                            <?php elseif ($presensi->status_pulang === 'Lembur'): ?>
                                <span class="badge badge-info">Lembur</span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </span>
                </div>
                <?php if ($presensi->foto_pulang): ?>
                <img src="<?= base_url('uploads/selfie/' . $presensi->foto_pulang) ?>" class="selfie-thumb">
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- 5. AKTIVITAS HARIAN -->
        <?php if ($is_allowed_to_add_aktivitas): ?>
        <button type="button" class="btn-attendance btn-aktivitas" onclick="window.location.href='<?= base_url('karyawan/aktivitas') ?>'">
            <i class="fas fa-tasks"></i>
            <div>
                <span class="btn-attendance-label">Aktivitas Harian</span>
                <span class="btn-attendance-time"><?= $aktivitas_cooldown_message ?></span>
            </div>
        </button>
        <?php else: ?>
        <button type="button" class="btn-attendance btn-aktivitas" style="opacity: 0.6; cursor: not-allowed; background: #cbd5e1; box-shadow: none;" onclick="alert('<?= addslashes($aktivitas_cooldown_message) ?>')">
            <i class="fas fa-lock" style="color: #64748b;"></i>
            <div>
                <span class="btn-attendance-label" style="color: #475569;">Aktivitas Terkunci</span>
                <span class="btn-attendance-time" style="color: #64748b;font-weight:bold;"><i class="fas fa-info-circle"></i> <?= $aktivitas_cooldown_message ?></span>
            </div>
        </button>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- Styles for unified buttons -->
    <style>
    .btn-dzuhur {
        background: linear-gradient(135deg, #43a047, #2e7d32);
        color: white;
        box-shadow: 0 4px 15px rgba(46,125,50,0.3);
    }
    .btn-dzuhur:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(46, 125, 50, 0.35);
    }
    .btn-ashar {
        background: linear-gradient(135deg, #ff8f00, #ef6c00);
        color: white;
        box-shadow: 0 4px 15px rgba(239,108,0,0.3);
    }
    .btn-ashar:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(239, 108, 0, 0.35);
    }
    .btn-aktivitas {
        background: linear-gradient(135deg, #a78bfa, #8b5cf6);
        color: white;
        box-shadow: 0 4px 15px rgba(139, 92, 246, 0.3);
    }
    .btn-aktivitas:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(139, 92, 246, 0.35);
    }
    .btn-attendance.completed.btn-dzuhur,
    .btn-attendance.completed.btn-ashar {
        background: #fff;
        color: var(--text);
        border: 2px solid var(--border);
        box-shadow: none;
    }
    .btn-attendance.completed.btn-dzuhur i,
    .btn-attendance.completed.btn-ashar i {
        color: var(--success);
    }
    .btn-attendance.disabled {
        opacity: 0.6;
        filter: grayscale(0.5);
    }
    </style>
    <?php endif; ?>

    <!-- ============ MENU PENGAJUAN & SHIFT ============ -->
    <h3 style="font-size: 16px; font-weight: 700; color: var(--text); margin: 16px 0 12px; display: flex; align-items: center; gap: 8px;"><i class="fas fa-th-large" style="color: var(--primary);"></i> Menu Layanan & Pengajuan</h3>
    <div class="menu-pengajuan-grid">
        <a href="<?= base_url('karyawan/form_cuti') ?>" class="menu-pengajuan-box menu-cuti">
            <div class="menu-pengajuan-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="menu-pengajuan-info">
                <h4>Pengajuan Cuti</h4>
                <p>Ajukan cuti tahunan, sakit, dll</p>
            </div>
            <?php if (!empty($cuti_pending)): ?>
            <span class="menu-pengajuan-badge"><?= $cuti_pending ?></span>
            <?php endif; ?>
            <i class="fas fa-chevron-right menu-pengajuan-arrow"></i>
        </a>
        <a href="<?= base_url('karyawan/form_dinas') ?>" class="menu-pengajuan-box menu-dinas">
            <div class="menu-pengajuan-icon">
                <i class="fas fa-briefcase"></i>
            </div>
            <div class="menu-pengajuan-info">
                <h4>Dinas Luar</h4>
                <p>Ajukan dinas luar + lokasi</p>
            </div>
            <?php if (!empty($dinas_pending)): ?>
            <span class="menu-pengajuan-badge"><?= $dinas_pending ?></span>
            <?php endif; ?>
            <i class="fas fa-chevron-right menu-pengajuan-arrow"></i>
        </a>
        <a href="<?= base_url('karyawan/riwayat') ?>" class="menu-pengajuan-box menu-bulanan">
            <div class="menu-pengajuan-icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div class="menu-pengajuan-info">
                <h4>Rekap Bulanan</h4>
                <p>Riwayat kehadiran bulanan</p>
            </div>
            <i class="fas fa-chevron-right menu-pengajuan-arrow"></i>
        </a>
        <a href="<?= base_url('karyawan/rekap_tahunan') ?>" class="menu-pengajuan-box menu-tahunan">
            <div class="menu-pengajuan-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="menu-pengajuan-info">
                <h4>Rekap Tahunan</h4>
                <p>Akumulasi kehadiran tahunan</p>
            </div>
            <i class="fas fa-chevron-right menu-pengajuan-arrow"></i>
        </a>
        <a href="<?= base_url('karyawan/status_pengajuan') ?>" class="menu-pengajuan-box menu-status">
            <div class="menu-pengajuan-icon">
                <i class="fas fa-clipboard-list"></i>
            </div>
            <div class="menu-pengajuan-info">
                <h4>Status Pengajuan</h4>
                <p>Persetujuan cuti dan dinas</p>
            </div>
            <i class="fas fa-chevron-right menu-pengajuan-arrow"></i>
        </a>
        <a href="<?= base_url('karyawan/jadwal_shift') ?>" class="menu-pengajuan-box menu-shift">
            <div class="menu-pengajuan-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="menu-pengajuan-info">
                <h4>Jadwal Shift</h4>
                <p>Lihat jadwal kerja shift Anda</p>
            </div>
            <i class="fas fa-chevron-right menu-pengajuan-arrow"></i>
        </a>
        <a href="<?= base_url('karyawan/riwayat_shalat') ?>" class="menu-pengajuan-box menu-shalat">
            <div class="menu-pengajuan-icon">
                <i class="fas fa-hand-holding-heart"></i>
            </div>
            <div class="menu-pengajuan-info">
                <h4>Riwayat Shalat</h4>
                <p>Lihat rekapitulasi harian</p>
            </div>
            <i class="fas fa-chevron-right menu-pengajuan-arrow"></i>
        </a>
    </div>


</div>


<!-- ============ MODAL SHALAT ============ -->
<?php if (!empty($fitur_shalat_aktif)): ?>
<div class="modal-overlay" id="modalShalat">
    <div class="modal-box">
        <div class="modal-header">
            <h3 id="modalShalatTitle"><i class="fas fa-mosque"></i> Absen Shalat</h3>
            <button class="modal-close" onclick="tutupModalShalat()"><i class="fas fa-times"></i></button>
        </div>
        <?= form_open('karyawan/absen_shalat', ['id' => 'formShalat']) ?>
            <input type="hidden" name="jenis_shalat" id="inputJenisShalat">
            <input type="hidden" name="latitude" id="inputLatShalat">
            <input type="hidden" name="longitude" id="inputLngShalat">

            <div class="modal-body">
                <!-- Status Shalat Radio -->
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #334155;">Status Shalat</label>
                    <div class="shalat-radio-group" id="shalatRadioGroup">
                        <label id="labelShalat" class="active-shalat" onclick="pilihStatusShalat('Shalat')">
                            <input type="radio" name="status_shalat" value="Shalat" checked>
                            <span>🕌 Shalat</span>
                        </label>
                        <label id="labelTidak" onclick="pilihStatusShalat('Tidak Shalat')">
                            <input type="radio" name="status_shalat" value="Tidak Shalat">
                            <span>❌ Tidak Shalat</span>
                        </label>
                    </div>
                </div>

                <!-- GPS Detection -->
                <div class="step" id="stepLokasiShalat">
                    <p class="step-label"><i class="fas fa-map-marker-alt"></i> Deteksi Lokasi GPS</p>
                    <div class="lokasi-box" id="lokasiBoxShalat">
                        <div class="lokasi-loading" id="lokasiLoadingShalat">
                            <i class="fas fa-spinner fa-spin"></i>
                            <span>Mendapatkan lokasi...</span>
                        </div>
                        <div class="lokasi-result" id="lokasiResultShalat" style="display:none">
                            <div class="lokasi-ok" id="lokasiOkShalat" style="display:none">
                                <i class="fas fa-check-circle"></i>
                                <div>
                                    <strong>Lokasi Terdeteksi!</strong>
                                    <p id="lokasiTextShalat">-</p>
                                </div>
                            </div>
                            <div class="lokasi-err" id="lokasiErrShalat" style="display:none">
                                <i class="fas fa-exclamation-triangle"></i>
                                <div>
                                    <strong id="lokasiErrMsgShalat">Lokasi tidak valid</strong>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-info btn-sm" onclick="ambilLokasiShalat()" id="btnLokasiShalat">
                            <i class="fas fa-location-arrow"></i> Deteksi Lokasi
                        </button>
                    </div>
                </div>

                <!-- Lokasi Shalat (keterangan) -->
                <div id="divLokasiShalat" style="margin-top: 16px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #334155;">
                        <i class="fas fa-map-pin"></i> Keterangan Lokasi Shalat
                    </label>
                    <input type="text" name="lokasi_shalat" id="inputLokasiShalat" class="form-control"
                           placeholder="Contoh: Mushola kantor, Masjid Al-Ikhlas, Rumah, dll."
                           style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-family: inherit;">
                </div>

                <!-- Alasan (visible jika Tidak Shalat) -->
                <div id="divAlasanShalat" style="margin-top: 16px; display: none;">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #c62828;">
                        <i class="fas fa-exclamation-circle"></i> Alasan Tidak Shalat <span style="color: red;">*</span>
                    </label>
                    <textarea name="alasan_shalat" id="inputAlasanShalat" class="form-control" rows="3"
                              placeholder="Tuliskan alasan kenapa tidak bisa shalat..."
                              style="width: 100%; padding: 12px; border: 1px solid #ef9a9a; border-radius: 8px; font-family: inherit; resize: none;"></textarea>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="tutupModalShalat()">Batal</button>
                <button type="submit" class="btn btn-primary" id="btnSubmitShalat" style="background: #2e7d32;">
                    <i class="fas fa-check"></i> Kirim Absen Shalat
                </button>
            </div>
        <?= form_close() ?>
    </div>
</div>
<?php endif; ?>

<!-- ============ MODAL PRESENSI ============ -->
<div class="modal-overlay" id="modalPresensi">
    <div class="modal-box">
        <div class="modal-header">
            <h3 id="modalTitle"><i class="fas fa-camera"></i> Absen Masuk</h3>
            <button class="modal-close" onclick="tutupModal()"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">

            <!-- Step 1: Kamera -->
            <div class="step" id="stepKamera">
                <p class="step-label"><i class="fas fa-camera"></i> Ambil Foto Selfie</p>
                <div class="camera-wrap" style="position: relative;">
                    <video id="cameraPreview" autoplay playsinline></video>
                    <canvas id="cameraCanvas" style="display:none"></canvas>
                    <canvas id="faceOverlay" style="position:absolute; top:0; left:0; width:100%; height:100%; z-index:10; display:none; pointer-events:none;"></canvas>
                    <img id="fotoPreview" style="display:none" class="foto-preview-img">
                    <div class="camera-overlay" id="cameraOverlay">
                        <i class="fas fa-camera" style="font-size:40px;opacity:0.4"></i>
                        <p>Kamera belum aktif</p>
                    </div>
                </div>
                <div class="camera-controls">
                    <button type="button" class="btn btn-primary" id="btnCapture" onclick="ambilFoto()">
                        <i class="fas fa-camera"></i> Ambil Foto
                    </button>
                    <button type="button" class="btn btn-secondary" id="btnRetake" onclick="ulangiKamera()" style="display:none">
                        <i class="fas fa-redo"></i> Ulangi
                    </button>
                </div>
            </div>

            <!-- Step 2: Lokasi GPS -->
            <div class="step" id="stepLokasi">
                <p class="step-label"><i class="fas fa-map-marker-alt"></i> Deteksi Lokasi GPS</p>
                <div class="lokasi-box" id="lokasiBox">
                    <div class="lokasi-loading" id="lokasiLoading">
                        <i class="fas fa-spinner fa-spin"></i>
                        <span>Mendapatkan lokasi...</span>
                    </div>
                    <div class="lokasi-result" id="lokasiResult" style="display:none">
                        <div class="lokasi-ok" id="lokasiOk" style="display:none">
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <strong>Lokasi Terdeteksi!</strong>
                                <p id="lokasiText">-</p>
                                <small id="jarakText"></small>
                            </div>
                        </div>
                        <div class="lokasi-err" id="lokasiErr" style="display:none">
                            <i class="fas fa-exclamation-triangle"></i>
                            <div>
                                <strong id="lokasiErrMsg">Lokasi tidak valid</strong>
                                <p id="jarakErrText"></p>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-info btn-sm" onclick="ambilLokasi()" id="btnLokasi">
                        <i class="fas fa-location-arrow"></i> Deteksi Lokasi
                    </button>
                </div>
            </div>

        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="tutupModal()">Batal</button>
            <button type="button" class="btn btn-primary btn-lg" id="btnSubmitAbsen" disabled onclick="submitAbsen()">
                <i class="fas fa-check"></i> Simpan Presensi
            </button>
        </div>
    </div>
</div>

<!-- Hidden Form (CSRF token auto-generated by form_open) -->
<?= form_open('karyawan/absen_masuk', ['id' => 'formAbsen', 'style' => 'display:none']) ?>
    <input type="hidden" name="latitude"     id="inputLat">
    <input type="hidden" name="longitude"    id="inputLng">
    <input type="hidden" name="accuracy"     id="inputAccuracy">
    <input type="hidden" name="foto_selfie"  id="inputFoto">
<?= form_close() ?>

<script src="<?= base_url('assets/js/face-api.min.js') ?>"></script>
<script>
// === KONFIGURASI DARI SERVER ===
const WAJIB_SELFIE = <?= isset($wajib_selfie) ? $wajib_selfie : 1 ?>;
const WAJIB_LOKASI = <?= isset($wajib_lokasi) ? $wajib_lokasi : 1 ?>;

let jenisAbsen = 'masuk';   // 'masuk' atau 'pulang'
let stream     = null;
let fotoOk     = false;
let lokasiOk   = false;
let latSave    = null;
let lngSave    = null;
let faceDetectionInterval = null;
let modelsLoaded = false;
let faceInCenter = false;

function bukaModal(jenis) {
    jenisAbsen = jenis;
    document.getElementById('modalTitle').innerHTML =
        jenis === 'masuk'
        ? '<i class="fas fa-sign-in-alt"></i> Absen Masuk'
        : '<i class="fas fa-sign-out-alt"></i> Absen Pulang';
    document.getElementById('modalPresensi').classList.add('show');
    document.getElementById('btnSubmitAbsen').disabled = true;
    fotoOk   = !WAJIB_SELFIE;
    lokasiOk = !WAJIB_LOKASI;

    // Non-wajib: langsung enable tombol submit jika keduanya tidak wajib
    cekReady();

    // Mulai kamera jika wajib selfie
    if (WAJIB_SELFIE) {
        mulaiKamera();
    } else {
        document.getElementById('stepKamera').style.display = 'none';
    }

    // Langsung ambil lokasi
    if (WAJIB_LOKASI) {
        ambilLokasi();
    } else {
        document.getElementById('stepLokasi').style.display = 'none';
    }
}

function tutupModal() {
    document.getElementById('modalPresensi').classList.remove('show');
    hentikanKamera();
    // Reset
    fotoOk = lokasiOk = false;
    latSave = lngSave = null;
    document.getElementById('fotoPreview').style.display = 'none';
    document.getElementById('cameraPreview').style.display = 'block';
    const faceOverlay = document.getElementById('faceOverlay');
    if (faceOverlay) faceOverlay.style.display = 'none';
    document.getElementById('cameraOverlay').style.display = 'flex';
    document.getElementById('btnCapture').style.display = '';
    document.getElementById('btnCapture').disabled = true;
    document.getElementById('btnRetake').style.display  = 'none';
    document.getElementById('lokasiLoading').style.display = 'flex';
    document.getElementById('lokasiResult').style.display  = 'none';
    document.getElementById('stepKamera').style.display = '';
    document.getElementById('stepLokasi').style.display = '';
}

async function loadFaceModels() {
    if (modelsLoaded) return;
    document.getElementById('cameraOverlay').innerHTML = '<i class="fas fa-spinner fa-spin" style="font-size:36px;color:#3b82f6;"></i><p>Memuat AI Deteksi Wajah...</p>';
    document.getElementById('cameraOverlay').style.display = 'flex';
    try {
        await faceapi.nets.tinyFaceDetector.loadFromUri('<?= base_url("assets/models") ?>');
        modelsLoaded = true;
    } catch (e) {
        console.error("Gagal memuat model:", e);
        document.getElementById('cameraOverlay').innerHTML = '<i class="fas fa-exclamation-triangle" style="font-size:36px;color:#ef4444;"></i><p>Gagal memuat AI wajah.</p>';
    }
}

async function mulaiKamera() {
    try {
        await loadFaceModels();
        stream = await navigator.mediaDevices.getUserMedia({
            video: { facingMode: 'user', width: 400, height: 300 },
            audio: false
        });
        const video = document.getElementById('cameraPreview');
        video.srcObject = stream;
        document.getElementById('cameraOverlay').style.display = 'none';
        document.getElementById('btnCapture').disabled = true;

        video.addEventListener('play', () => {
            const canvas = document.getElementById('faceOverlay');
            if(!canvas) return;
            canvas.style.display = 'block';
            faceapi.matchDimensions(canvas, { width: video.videoWidth || 400, height: video.videoHeight || 300 });

            if(faceDetectionInterval) clearInterval(faceDetectionInterval);
            faceDetectionInterval = setInterval(async () => {
                if(video.paused || video.ended) return;
                
                const detections = await faceapi.detectAllFaces(video, new faceapi.TinyFaceDetectorOptions({ inputSize: 224, scoreThreshold: 0.5 }));
                const resizedDetections = faceapi.resizeResults(detections, { width: video.videoWidth || 400, height: video.videoHeight || 300 });
                
                const ctx = canvas.getContext('2d');
                ctx.clearRect(0, 0, canvas.width, canvas.height);

                const centerX = canvas.width / 2;
                const centerY = canvas.height / 2;
                const radiusX = 90;
                const radiusY = 120;
                
                ctx.beginPath();
                ctx.ellipse(centerX, centerY, radiusX, radiusY, 0, 0, 2 * Math.PI);
                ctx.lineWidth = 3;
                
                faceInCenter = false;
                
                if (resizedDetections.length === 1) {
                    const box = resizedDetections[0].box;
                    const faceCenterX = box.x + box.width / 2;
                    const faceCenterY = box.y + box.height / 2;
                    
                    if (Math.abs(faceCenterX - centerX) < 60 && Math.abs(faceCenterY - centerY) < 60 && box.width > 80) {
                        faceInCenter = true;
                    }
                }

                if (faceInCenter) {
                    ctx.strokeStyle = '#22c55e'; // Green
                    document.getElementById('btnCapture').disabled = false;
                } else {
                    ctx.strokeStyle = '#ef4444'; // Red
                    document.getElementById('btnCapture').disabled = true;
                    
                    ctx.fillStyle = '#ef4444';
                    ctx.font = 'bold 16px Inter, sans-serif';
                    ctx.textAlign = 'center';
                    if (resizedDetections.length === 0) {
                        ctx.fillText("Wajah tidak terdeteksi", centerX, centerY - radiusY - 15);
                    } else if (resizedDetections.length > 1) {
                        ctx.fillText("Hanya boleh 1 wajah", centerX, centerY - radiusY - 15);
                    } else {
                        ctx.fillText("Posisikan wajah di tengah oval", centerX, centerY - radiusY - 15);
                    }
                }
                ctx.stroke();

            }, 150);
        });

    } catch(e) {
        document.getElementById('cameraOverlay').innerHTML =
            '<i class="fas fa-video-slash" style="font-size:36px;opacity:0.5;color:#C62828"></i><p>Kamera tidak dapat diakses.<br>Izinkan akses kamera di browser.</p>';
        document.getElementById('cameraOverlay').style.display = 'flex';
    }
}

function hentikanKamera() {
    if (stream) { stream.getTracks().forEach(t => t.stop()); stream = null; }
    if (faceDetectionInterval) { clearInterval(faceDetectionInterval); faceDetectionInterval = null; }
    const canvas = document.getElementById('faceOverlay');
    if(canvas) {
        const ctx = canvas.getContext('2d');
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        canvas.style.display = 'none';
    }
}

function ambilFoto() {
    const video  = document.getElementById('cameraPreview');
    const canvas = document.getElementById('cameraCanvas');
    const preview = document.getElementById('fotoPreview');
    canvas.width  = video.videoWidth  || 400;
    canvas.height = video.videoHeight || 300;
    const ctx = canvas.getContext('2d');
    
    // Balik secara horizontal agar hasil foto sama persis dengan preview kamera (mirror)
    ctx.translate(canvas.width, 0);
    ctx.scale(-1, 1);
    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
    
    // Kembalikan ke normal agar teks watermark tidak terbalik
    ctx.setTransform(1, 0, 0, 1, 0, 0);

    // === FORENSIC WATERMARK ===
    const now = new Date();
    const tgl = String(now.getDate()).padStart(2,'0') + '/' + String(now.getMonth()+1).padStart(2,'0') + '/' + now.getFullYear();
    const jam = String(now.getHours()).padStart(2,'0') + ':' + String(now.getMinutes()).padStart(2,'0') + ':' + String(now.getSeconds()).padStart(2,'0');
    const gpsInfo = (latSave && lngSave) ? latSave.toFixed(6) + ', ' + lngSave.toFixed(6) : 'GPS N/A';
    const lines = [
        tgl + ' ' + jam + ' WITA',
        'GPS: ' + gpsInfo
    ];

    // Semi-transparent dark bar at bottom
    const barH = 52;
    ctx.fillStyle = 'rgba(0, 0, 0, 0.55)';
    ctx.fillRect(0, canvas.height - barH, canvas.width, barH);

    // White text
    ctx.fillStyle = '#FFFFFF';
    ctx.font = 'bold 13px Inter, Arial, sans-serif';
    ctx.textBaseline = 'bottom';
    ctx.fillText(lines[0], 10, canvas.height - 28);
    ctx.font = '12px Inter, Arial, sans-serif';
    ctx.fillText(lines[1], 10, canvas.height - 10);

    // Lock icon top-right corner
    ctx.font = '10px Inter, Arial, sans-serif';
    ctx.fillStyle = 'rgba(255,255,255,0.6)';
    ctx.textAlign = 'right';
    ctx.fillText('🔒 Verified', canvas.width - 10, canvas.height - 12);
    ctx.textAlign = 'left';
    // === END WATERMARK ===

    const dataUrl = canvas.toDataURL('image/jpeg', 0.8);
    document.getElementById('inputFoto').value = dataUrl;
    preview.src = dataUrl;
    preview.style.display = 'block';
    video.style.display   = 'none';
    document.getElementById('btnCapture').style.display = 'none';
    document.getElementById('btnRetake').style.display  = '';
    hentikanKamera();
    const faceOverlay = document.getElementById('faceOverlay');
    if (faceOverlay) faceOverlay.style.display = 'none';
    fotoOk = true;
    cekReady();
}

function ulangiKamera() {
    const video = document.getElementById('cameraPreview');
    document.getElementById('fotoPreview').style.display = 'none';
    video.style.display = 'block';
    const faceOverlay = document.getElementById('faceOverlay');
    if (faceOverlay) faceOverlay.style.display = 'block';
    document.getElementById('btnCapture').style.display = '';
    document.getElementById('btnCapture').disabled = true;
    document.getElementById('btnRetake').style.display  = 'none';
    document.getElementById('inputFoto').value = '';
    fotoOk = false;
    cekReady();
    mulaiKamera();
}

const MAX_GPS_ACCURACY = 5000; // meter — tolak jika akurasi GPS lebih dari ini (diperlonggar)

function ambilLokasi() {
    document.getElementById('lokasiLoading').style.display = 'flex';
    document.getElementById('lokasiResult').style.display  = 'none';
    document.getElementById('btnLokasi').disabled = true;

    if (!navigator.geolocation) {
        tampilLokasiError('Browser tidak mendukung GPS.');
        return;
    }

    navigator.geolocation.getCurrentPosition(
        function(pos) {
            latSave = pos.coords.latitude;
            lngSave = pos.coords.longitude;
            const acc = Math.round(pos.coords.accuracy);

            // === VALIDASI AKURASI GPS ===
            if (acc > MAX_GPS_ACCURACY) {
                tampilLokasiError(
                    'Akurasi GPS terlalu rendah (±' + acc + 'm). '
                    + 'Pindah ke area terbuka atau nyalakan WiFi, lalu tekan "Deteksi Lokasi" lagi.'
                );
                return;
            }

            document.getElementById('lokasiLoading').style.display = 'none';
            document.getElementById('lokasiResult').style.display  = 'block';
            document.getElementById('lokasiOk').style.display      = 'flex';
            document.getElementById('lokasiErr').style.display     = 'none';
            document.getElementById('lokasiText').textContent      = `${latSave.toFixed(6)}, ${lngSave.toFixed(6)}`;
            document.getElementById('jarakText').textContent       = `Akurasi: ±${acc}m ✓`;
            document.getElementById('inputLat').value = latSave;
            document.getElementById('inputLng').value = lngSave;
            document.getElementById('inputAccuracy').value = acc;
            document.getElementById('btnLokasi').disabled = false;
            lokasiOk = true;
            cekReady();
        },
        function(err) {
            let msg = 'Gagal mendapatkan lokasi.';
            if (err.code === 1) msg = 'Izin lokasi ditolak. Aktifkan GPS di browser.';
            if (err.code === 2) msg = 'Lokasi tidak tersedia. Periksa GPS Anda.';
            if (err.code === 3) msg = 'Waktu habis. Coba lagi.';
            tampilLokasiError(msg);
        },
        { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
    );
}

function tampilLokasiError(msg) {
    document.getElementById('lokasiLoading').style.display = 'none';
    document.getElementById('lokasiResult').style.display  = 'block';
    document.getElementById('lokasiOk').style.display     = 'none';
    document.getElementById('lokasiErr').style.display    = 'flex';
    document.getElementById('lokasiErrMsg').textContent   = msg;
    document.getElementById('btnLokasi').disabled = false;
    lokasiOk = false;
    cekReady();
}

function cekReady() {
    const siap = (!WAJIB_SELFIE || fotoOk) && (!WAJIB_LOKASI || lokasiOk);
    document.getElementById('btnSubmitAbsen').disabled = !siap;
}

function submitAbsen() {
    const form   = document.getElementById('formAbsen');
    const action = jenisAbsen === 'masuk'
        ? '<?= base_url("karyawan/absen_masuk") ?>'
        : '<?= base_url("karyawan/absen_pulang") ?>';
    form.action = action;
    showConfirm('Konfirmasi ' + (jenisAbsen === 'masuk' ? 'Absen Masuk' : 'Absen Pulang') + ' sekarang?', function() {
        hentikanKamera();
        form.submit();
    });
}

// Tutup modal jika klik overlay
document.getElementById('modalPresensi').addEventListener('click', function(e) {
    if (e.target === this) tutupModal();
});

// ============ SHALAT FUNCTIONS ============
<?php if (!empty($fitur_shalat_aktif)): ?>
const JAM_SHALAT = <?= json_encode($jam_shalat) ?>;

function bukaModalShalat(jenis) {
    document.getElementById('inputJenisShalat').value = jenis;
    document.getElementById('modalShalatTitle').innerHTML =
        '<i class="fas fa-mosque"></i> Absen Shalat ' + jenis.charAt(0).toUpperCase() + jenis.slice(1);
    document.getElementById('modalShalat').classList.add('show');

    // Reset state
    pilihStatusShalat('Shalat');
    document.getElementById('inputLokasiShalat').value = '';
    document.getElementById('inputAlasanShalat').value = '';

    // Auto-detect GPS
    ambilLokasiShalat();
}

function tutupModalShalat() {
    document.getElementById('modalShalat').classList.remove('show');
}

function pilihStatusShalat(status) {
    const labelShalat = document.getElementById('labelShalat');
    const labelTidak  = document.getElementById('labelTidak');
    const divLokasi   = document.getElementById('divLokasiShalat');
    const divAlasan   = document.getElementById('divAlasanShalat');
    const stepGps     = document.getElementById('stepLokasiShalat');

    if (status === 'Shalat') {
        labelShalat.querySelector('input').checked = true;
        labelShalat.className = 'active-shalat';
        labelTidak.className = '';
        divLokasi.style.display = '';
        divAlasan.style.display = 'none';
        stepGps.style.display = '';
        document.getElementById('inputAlasanShalat').removeAttribute('required');
    } else {
        labelTidak.querySelector('input').checked = true;
        labelTidak.className = 'active-tidak';
        labelShalat.className = '';
        divLokasi.style.display = 'none';
        divAlasan.style.display = '';
        stepGps.style.display = 'none';
        document.getElementById('inputAlasanShalat').setAttribute('required', 'required');
    }
}

function ambilLokasiShalat() {
    document.getElementById('lokasiLoadingShalat').style.display = 'flex';
    document.getElementById('lokasiResultShalat').style.display  = 'none';
    document.getElementById('btnLokasiShalat').disabled = true;

    if (!navigator.geolocation) {
        tampilLokasiErrorShalat('Browser tidak mendukung GPS.');
        return;
    }

    navigator.geolocation.getCurrentPosition(
        function(pos) {
            const lat = pos.coords.latitude;
            const lng = pos.coords.longitude;
            document.getElementById('inputLatShalat').value = lat;
            document.getElementById('inputLngShalat').value = lng;
            document.getElementById('lokasiLoadingShalat').style.display = 'none';
            document.getElementById('lokasiResultShalat').style.display  = 'block';
            document.getElementById('lokasiOkShalat').style.display      = 'flex';
            document.getElementById('lokasiErrShalat').style.display     = 'none';
            document.getElementById('lokasiTextShalat').textContent      = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
            document.getElementById('btnLokasiShalat').disabled = false;
        },
        function(err) {
            let msg = 'Gagal mendapatkan lokasi.';
            if (err.code === 1) msg = 'Izin lokasi ditolak.';
            if (err.code === 2) msg = 'Lokasi tidak tersedia.';
            if (err.code === 3) msg = 'Waktu habis.';
            tampilLokasiErrorShalat(msg);
        },
        { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
    );
}

function tampilLokasiErrorShalat(msg) {
    document.getElementById('lokasiLoadingShalat').style.display = 'none';
    document.getElementById('lokasiResultShalat').style.display  = 'block';
    document.getElementById('lokasiOkShalat').style.display     = 'none';
    document.getElementById('lokasiErrShalat').style.display    = 'flex';
    document.getElementById('lokasiErrMsgShalat').textContent   = msg;
    document.getElementById('btnLokasiShalat').disabled = false;
}

// Cek jam shalat dan sembunyikan/munculkan tombol
function cekJamShalat() {
    const now = new Date();
    const hhmm = String(now.getHours()).padStart(2,'0') + ':' + String(now.getMinutes()).padStart(2,'0');

    ['dzuhur', 'ashar'].forEach(jenis => {
        const wrap = document.getElementById('btnWrap' + jenis.charAt(0).toUpperCase() + jenis.slice(1));
        if (!wrap) return;
        const mulai   = JAM_SHALAT[jenis].mulai;
        const selesai = JAM_SHALAT[jenis].selesai;
        const btn = wrap.querySelector('.btn-' + jenis);

        // Jika sudah completed, selalu tampilkan
        if (wrap.querySelector('.btn-shalat.completed')) {
            wrap.style.display = '';
            return;
        }

        if (btn) {
            if (hhmm >= mulai && hhmm <= selesai) {
                wrap.style.display = '';
            } else {
                wrap.style.display = 'none';
            }
        }
    });

    // Tampilkan/sembunyikan seluruh section
    const section = document.getElementById('shalatSection');
    if (section) {
        const allHidden = [...section.querySelectorAll('.shalat-btn-wrap')].every(w => w.style.display === 'none');
        section.style.display = allHidden ? 'none' : '';
    }
}

// Shalat modal overlay click
document.getElementById('modalShalat').addEventListener('click', function(e) {
    if (e.target === this) tutupModalShalat();
});

// Run on load + every minute
cekJamShalat();
setInterval(cekJamShalat, 30000);
<?php endif; ?>
</script>
