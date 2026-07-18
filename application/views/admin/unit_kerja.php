<!-- Manajemen Unit Kerja -->
<div class="form-page">
    <div class="form-card">
        <div class="form-card-header">
            <h3><i class="fas fa-building"></i> Manajemen Unit Kerja</h3>
        </div>
        <div class="form-card-body">
            <!-- Form Tambah -->
            <form method="POST" action="<?= base_url('admin/tambah_unit_kerja') ?>" style="display: flex; gap: 12px; align-items: flex-end; flex-wrap: wrap; margin-bottom: 24px;">
                <div style="flex: 1; min-width: 200px;">
                    <label style="display: block; font-size: 12px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 6px;">Nama Unit Kerja Baru</label>
                    <input type="text" name="nama_unit" class="form-control" placeholder="Masukkan nama unit kerja" required>
                </div>
                <div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah</button>
                </div>
            </form>

            <!-- Tabel -->
            <div class="table-card" style="box-shadow: none; border: 1px solid #E2E8F0;">
                <?php if (empty($list_unit_kerja)): ?>
                    <div class="empty-state">
                        <i class="fas fa-building"></i>
                        <p>Belum ada data unit kerja</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Unit Kerja</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($list_unit_kerja as $uk): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <form method="POST" action="<?= base_url('admin/edit_unit_kerja/' . $uk->id) ?>" style="display: flex; gap: 8px; align-items: center;">
                                            <input type="text" name="nama_unit" class="form-control" value="<?= htmlspecialchars($uk->nama_unit) ?>" style="max-width: 300px;" required>
                                            <button type="submit" class="btn-action btn-approve" title="Simpan"><i class="fas fa-save"></i></button>
                                        </form>
                                    </td>
                                    <td>
                                        <a href="javascript:void(0)" class="btn-action btn-delete"
                                           onclick="showConfirm('Yakin hapus unit kerja ini?', ()=>{window.location='<?= base_url('admin/hapus_unit_kerja/' . $uk->id) ?>'})" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="table-footer">
                        <p>Total: <strong><?= count($list_unit_kerja) ?></strong> unit kerja</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
