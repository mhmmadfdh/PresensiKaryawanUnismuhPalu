<!-- Admin: Pengajuan Cuti -->
<div class="pengajuan-admin-page">
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-calendar-check"></i> Daftar Pengajuan Cuti</h3>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Unit Kerja</th>
                        <th>Jenis Cuti</th>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pengajuan_cuti)): ?>
                    <tr><td colspan="8" style="text-align:center; color:#94a3b8; padding:40px;">Belum ada pengajuan cuti.</td></tr>
                    <?php else: ?>
                    <?php $no = 1; foreach ($pengajuan_cuti as $c): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><strong><?= htmlspecialchars($c->nama) ?></strong></td>
                        <td><?= htmlspecialchars($c->unit_kerja ?: '-') ?></td>
                        <td><?= htmlspecialchars($c->jenis_cuti) ?></td>
                        <td><?= date('d/m/Y', strtotime($c->tanggal_mulai)) ?> - <?= date('d/m/Y', strtotime($c->tanggal_selesai)) ?></td>
                        <td><?= htmlspecialchars($c->keterangan ?: '-') ?></td>
                        <td>
                            <span class="status-badge-<?= strtolower(str_replace(' ', '', $c->status)) ?>">
                                <?= $c->status ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($c->status === 'Menunggu'): ?>
                            <div style="display:flex; gap:6px;">
                                <a href="<?= base_url('admin/approve_cuti/' . $c->id) ?>" class="btn-approve" onclick="return confirm('Setujui pengajuan cuti ini?')">
                                    <i class="fas fa-check"></i> Setujui
                                </a>
                                <a href="<?= base_url('admin/reject_cuti/' . $c->id) ?>" class="btn-reject" onclick="return confirm('Tolak pengajuan cuti ini?')">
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
