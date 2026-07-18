<!-- Form Pengajuan Dinas Luar -->
<div class="form-pengajuan-page">
    <!-- Header dengan tombol back -->
    <div class="form-page-header">
        <a href="<?= base_url('karyawan') ?>" class="btn-back">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h2>FORM PENGAJUAN DINAS</h2>
    </div>

    <form method="POST" action="<?= base_url('karyawan/simpan_dinas') ?>" class="form-pengajuan" id="formDinas" enctype="multipart/form-data">
        <input type="hidden" name="latitude" id="dinasLat">
        <input type="hidden" name="longitude" id="dinasLng">

        <!-- 1. Skema Dinas Luar -->
        <div class="form-section">
            <label class="form-section-title">1. Skema Dinas Luar</label>
            <div class="form-field">
                <label class="form-sublabel">Pilih Tipe Dinas Luar</label>
                <select name="tipe_dinas" id="tipeDinas" required class="form-select">
                    <option value="Dinas luar full">Dinas luar full</option>
                    <option value="Dinas luar masuk kerja">Dinas luar masuk kerja</option>
                    <option value="Masuk kerja dinas luar">Masuk kerja dinas luar</option>
                    <option value="WFH">WFH</option>
                </select>
            </div>
        </div>

        <!-- 2. Pilih Lokasi -->
        <div class="form-section">
            <label class="form-section-title">2. Pilih Lokasi Yang Dituju</label>
            <div class="lokasi-dinas-box" id="lokasiDinasBox">
                <button type="button" class="btn-buka-peta" onclick="deteksiLokasiDinas()">
                    <i class="fas fa-map-marked-alt"></i> Klik disini untuk mendeteksi lokasi
                </button>
                <div class="lokasi-dinas-loading" id="lokasiDinasLoading" style="display:none">
                    <i class="fas fa-spinner fa-spin"></i>
                    <span>Mendapatkan lokasi...</span>
                </div>
                <div class="koordinat-display" id="koordinatDisplay">
                    <span>Koordinat : [ <span id="dinasKoordLat">-</span> , <span id="dinasKoordLng">-</span> ]</span>
                </div>
                <div class="lokasi-dinas-result" id="lokasiDinasResult" style="display:none">
                    <div class="lokasi-dinas-ok" id="lokasiDinasOk" style="display:none">
                        <i class="fas fa-check-circle" style="color: #43a047;"></i>
                        <span>Lokasi Berhasil Terdeteksi!</span>
                    </div>
                    <div class="lokasi-dinas-err" id="lokasiDinasErr" style="display:none">
                        <i class="fas fa-exclamation-triangle" style="color: #e53935;"></i>
                        <span id="lokasiDinasErrMsg">Gagal mendeteksi lokasi</span>
                    </div>
                </div>
            </div>
            <p class="form-note-sm">
                <i class="fas fa-info-circle"></i>
                Pastikan lokasi titik koordinat yang dipilih sudah benar. Untuk WFH, lokasi akan disesuaikan dengan alamat rumah pegawai.
            </p>
        </div>

        <!-- 3. Tanggal Mulai dan Selesai -->
        <div class="form-section">
            <label class="form-section-title">3. Tanggal mulai dan selesai Dinas Luar</label>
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

        <!-- 4. Jam Mulai dan Selesai -->
        <div class="form-section">
            <label class="form-section-title">4. Jam mulai dan selesai Dinas Luar</label>
            <div class="form-row">
                <div class="form-field">
                    <label class="form-sublabel">Pilih Jam Mulai <i class="fas fa-clock" style="color: #e53935;"></i></label>
                    <input type="time" name="jam_mulai" class="form-input" value="07:30">
                </div>
                <div class="form-field">
                    <label class="form-sublabel">Pilih Jam Selesai <i class="fas fa-clock" style="color: #1565c0;"></i></label>
                    <input type="time" name="jam_selesai" class="form-input" value="16:00">
                </div>
            </div>
        </div>

        <!-- 5. Keterangan -->
        <div class="form-section">
            <label class="form-section-title">5. Keterangan / Alasan / Uraian</label>
            <div class="form-field">
                <textarea name="keterangan" rows="4" class="form-textarea" placeholder="Ketik disini.."></textarea>
            </div>
        </div>

        <!-- 6. Bukti Pendukung -->
        <div class="form-section">
            <label class="form-section-title">6. Bukti Pendukung <small style="color:#666; font-weight:normal;">(Dokumen/Foto, Opsional)</small></label>
            <div class="form-field">
                <input type="file" name="bukti" class="form-control" accept=".jpg,.jpeg,.png,.pdf" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
            </div>
        </div>

        <button type="submit" class="btn-submit-form">
            <i class="fas fa-paper-plane"></i> SIMPAN PENGAJUAN
        </button>
    </form>

    <!-- Riwayat Pengajuan Dinas -->
    <?php if (!empty($riwayat_dinas)): ?>
    <div class="riwayat-section">
        <h3><i class="fas fa-history"></i> Riwayat Pengajuan Dinas Luar</h3>
        <div class="riwayat-list">
            <?php foreach ($riwayat_dinas as $d): ?>
            <div class="riwayat-item">
                <div class="riwayat-item-header">
                    <span class="riwayat-jenis"><?= htmlspecialchars($d->tipe_dinas) ?></span>
                    <span class="riwayat-status status-<?= strtolower(str_replace(' ', '', $d->status)) ?>">
                        <?= $d->status ?>
                    </span>
                </div>
                <div class="riwayat-item-body">
                    <p><i class="fas fa-calendar"></i> <?= date('d M Y', strtotime($d->tanggal_mulai)) ?> - <?= date('d M Y', strtotime($d->tanggal_selesai)) ?></p>
                    <?php if ($d->jam_mulai && $d->jam_selesai): ?>
                    <p><i class="fas fa-clock"></i> <?= date('H:i', strtotime($d->jam_mulai)) ?> - <?= date('H:i', strtotime($d->jam_selesai)) ?></p>
                    <?php endif; ?>
                    <?php if ($d->latitude && $d->longitude): ?>
                    <p>
                        <i class="fas fa-map-marker-alt"></i> 
                        <a href="https://www.google.com/maps/search/?api=1&query=<?= $d->latitude ?>,<?= $d->longitude ?>" target="_blank" style="color: #1e88e5; text-decoration: none; font-weight: 600;">
                            Buka Lokasi (<?= $d->latitude ?>, <?= $d->longitude ?>)
                        </a>
                    </p>
                    <?php endif; ?>
                    <?php if ($d->keterangan): ?>
                    <p class="riwayat-keterangan"><i class="fas fa-comment"></i> <?= htmlspecialchars($d->keterangan) ?></p>
                    <?php endif; ?>
                    <?php if (isset($d->bukti) && $d->bukti): ?>
                    <p style="margin-top: 8px;">
                        <a href="<?= base_url('uploads/pengajuan/' . $d->bukti) ?>" target="_blank" style="color: #2e7d32; text-decoration: none; font-size: 13px; font-weight: 600;">
                            <i class="fas fa-file-alt"></i> Lihat Bukti Terlampir
                        </a>
                    </p>
                    <?php endif; ?>
                    <p class="riwayat-date"><i class="fas fa-clock"></i> Diajukan: <?= date('d M Y H:i', strtotime($d->created_at)) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
function deteksiLokasiDinas() {
    document.getElementById('lokasiDinasLoading').style.display = 'flex';
    document.getElementById('lokasiDinasResult').style.display = 'none';

    if (!navigator.geolocation) {
        tampilLokasiDinasErr('Browser tidak mendukung GPS.');
        return;
    }

    navigator.geolocation.getCurrentPosition(
        function(pos) {
            var lat = pos.coords.latitude;
            var lng = pos.coords.longitude;
            document.getElementById('dinasLat').value = lat;
            document.getElementById('dinasLng').value = lng;
            document.getElementById('dinasKoordLat').textContent = lat.toFixed(6);
            document.getElementById('dinasKoordLng').textContent = lng.toFixed(6);
            document.getElementById('lokasiDinasLoading').style.display = 'none';
            document.getElementById('lokasiDinasResult').style.display = 'block';
            document.getElementById('lokasiDinasOk').style.display = 'flex';
            document.getElementById('lokasiDinasErr').style.display = 'none';
        },
        function(err) {
            var msg = 'Gagal mendapatkan lokasi.';
            if (err.code === 1) msg = 'Izin lokasi ditolak. Aktifkan GPS di browser.';
            if (err.code === 2) msg = 'Lokasi tidak tersedia. Periksa GPS Anda.';
            if (err.code === 3) msg = 'Waktu habis. Coba lagi.';
            tampilLokasiDinasErr(msg);
        },
        { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
    );
}

function tampilLokasiDinasErr(msg) {
    document.getElementById('lokasiDinasLoading').style.display = 'none';
    document.getElementById('lokasiDinasResult').style.display = 'block';
    document.getElementById('lokasiDinasOk').style.display = 'none';
    document.getElementById('lokasiDinasErr').style.display = 'flex';
    document.getElementById('lokasiDinasErrMsg').textContent = msg;
}
</script>
