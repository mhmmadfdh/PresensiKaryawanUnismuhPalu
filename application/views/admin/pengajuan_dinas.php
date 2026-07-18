<!-- Admin: Pengajuan Dinas Luar -->
<div class="pengajuan-admin-page">
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-briefcase"></i> Daftar Pengajuan Dinas Luar</h3>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Unit Kerja</th>
                        <th>Tipe Dinas</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Lokasi</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pengajuan_dinas)): ?>
                    <tr><td colspan="10" style="text-align:center; color:#94a3b8; padding:40px;">Belum ada pengajuan dinas luar.</td></tr>
                    <?php else: ?>
                    <?php $no = 1; foreach ($pengajuan_dinas as $d): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><strong><?= htmlspecialchars($d->nama) ?></strong></td>
                        <td><?= htmlspecialchars($d->unit_kerja ?: '-') ?></td>
                        <td><?= htmlspecialchars($d->tipe_dinas) ?></td>
                        <td><?= date('d/m/Y', strtotime($d->tanggal_mulai)) ?> - <?= date('d/m/Y', strtotime($d->tanggal_selesai)) ?></td>
                        <td>
                            <?php if ($d->jam_mulai && $d->jam_selesai): ?>
                            <?= date('H:i', strtotime($d->jam_mulai)) ?> - <?= date('H:i', strtotime($d->jam_selesai)) ?>
                            <?php else: ?>
                            -
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($d->latitude && $d->longitude): ?>
                            <a href="https://www.google.com/maps?q=<?= $d->latitude ?>,<?= $d->longitude ?>" target="_blank" style="color:#1e88e5; font-size:12px;">
                                <i class="fas fa-map-marker-alt"></i> Lihat Peta
                            </a>
                            <?php else: ?>
                            -
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($d->keterangan ?: '-') ?></td>
                        <td>
                            <span class="status-badge-<?= strtolower(str_replace(' ', '', $d->status)) ?>">
                                <?= $d->status ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($d->status === 'Menunggu'): ?>
                            <div style="display:flex; gap:6px;">
                                <a href="<?= base_url('admin/approve_dinas/' . $d->id) ?>" class="btn-approve" onclick="return confirm('Setujui pengajuan dinas ini?')">
                                    <i class="fas fa-check"></i> Setujui
                                </a>
                                <a href="<?= base_url('admin/reject_dinas/' . $d->id) ?>" class="btn-reject" onclick="return confirm('Tolak pengajuan dinas ini?')">
                                    <i class="fas fa-times"></i> Tolak
                                </a>
                            </div>
                            <?php else: ?>
                            <span style="color:#94a3b8; font-size:12px;">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
