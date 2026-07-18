<div class="riwayat-page">
    <div class="page-header-card" style="display: flex; align-items: center; gap: 15px;">
        <a href="<?= base_url('karyawan') ?>" class="btn-back">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div style="flex: 1;">
            <h2 style="margin: 0;"><i class="fas fa-calendar-alt"></i> Jadwal Shift Saya</h2>
            <p style="margin: 4px 0 0 0; font-size: 13px; color: var(--text-secondary);">Lihat jadwal kerja yang telah ditetapkan untuk Anda.</p>
        </div>
    </div>

    <!-- Weekly Schedule Note -->
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i> Jadwal shift Anda berlaku secara rutin mingguan berdasarkan hari yang tertera di bawah ini.
    </div>
    <!-- Table Jadwal -->
    <div class="table-card mt-3">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Hari</th>
                        <th>Shift</th>
                        <th>Jam Kerja</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($list_jadwal)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            <i class="fas fa-calendar-times mb-2" style="font-size: 24px; opacity:0.5;"></i><br>
                            Belum ada jadwal shift rutin yang ditetapkan untuk Anda.
                        </td>
                    </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($list_jadwal as $j): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <strong>
                                        <?php 
                                        $days = [1=>'Senin', 2=>'Selasa', 3=>'Rabu', 4=>'Kamis', 5=>'Jumat', 6=>'Sabtu', 7=>'Minggu'];
                                        echo isset($days[$j->hari]) ? $days[$j->hari] : '-';
                                        ?>
                                    </strong>
                                </td>
                                <td><span class="badge badge-info"><?= htmlspecialchars($j->nama_shift) ?></span></td>
                                <td><span class="time-badge"><i class="fas fa-clock"></i> <?= date('H:i', strtotime($j->jam_masuk)) ?> - <?= date('H:i', strtotime($j->jam_pulang)) ?></span></td>
                                <td><?= htmlspecialchars($j->keterangan ?: '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
