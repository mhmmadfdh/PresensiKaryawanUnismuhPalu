<!-- Master Shift -->
<div class="karyawan-manage">
    <div class="page-toolbar">
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="<?= base_url('admin/assign_shift') ?>" class="btn btn-warning">
                <i class="fas fa-calendar-alt"></i> Kelola Jadwal Shift
            </a>
            <a href="<?= base_url('admin/tambah_shift') ?>" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Shift Baru
            </a>
        </div>
    </div>

    <div class="table-card">
        <?php if (empty($list_shift)): ?>
            <div class="empty-state">
                <i class="fas fa-clock"></i>
                <p>Belum ada data shift kerja</p>
                <a href="<?= base_url('admin/tambah_shift') ?>" class="btn btn-primary btn-sm mt-3">Tambah Shift</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Shift</th>
                            <th>Jam Masuk</th>
                            <th>Jam Pulang</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($list_shift as $s): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><strong><?= htmlspecialchars($s->nama_shift) ?></strong></td>
                            <td><span class="time-badge"><i class="fas fa-sign-in-alt"></i> <?= date('H:i', strtotime($s->jam_masuk)) ?></span></td>
                            <td><span class="time-badge"><i class="fas fa-sign-out-alt"></i> <?= date('H:i', strtotime($s->jam_pulang)) ?></span></td>
                            <td><?= htmlspecialchars($s->keterangan ?: '-') ?></td>
                            <td>
                                <div class="table-actions">
                                    <a href="<?= base_url('admin/edit_shift/' . $s->id) ?>" class="btn-action btn-edit" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="javascript:void(0)" class="btn-action btn-delete" title="Hapus"
                                       onclick="showConfirm('Yakin ingin menghapus shift ini?', ()=>{window.location='<?= base_url('admin/hapus_shift/' . $s->id) ?>'})">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
