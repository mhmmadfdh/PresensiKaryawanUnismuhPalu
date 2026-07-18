<!-- Manajemen Karyawan -->
<div class="karyawan-manage">
    <div class="page-toolbar">
        <a href="<?= base_url('admin/tambah_karyawan') ?>" class="btn btn-primary">
            <i class="fas fa-user-plus"></i> Tambah Karyawan
        </a>
        <div class="search-box">
            <i class="fas fa-search search-icon"></i>
            <input type="text" id="searchKaryawan" placeholder="Cari nama atau user...">
            <button type="button" id="clearSearch" class="clear-icon" onclick="document.getElementById('searchKaryawan').value=''; filterKaryawan();">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>

    <div class="table-card">
        <?php if (empty($karyawan)): ?>
            <div class="empty-state">
                <i class="fas fa-users-slash"></i>
                <p>Belum ada data karyawan</p>
                <a href="<?= base_url('admin/tambah_karyawan') ?>" class="btn btn-primary btn-sm">Tambah Sekarang</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>USER</th>
                            <th>Nama Lengkap</th>
                            <th>Jabatan</th>
                            <th>Unit Kerja</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($karyawan as $k): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><code><?= $k->user ?></code></td>
                            <td><strong><?= $k->nama ?></strong></td>
                            <td><?= $k->jabatan ?: '-' ?></td>
                            <td><?= $k->unit_kerja ?: '-' ?></td>
                            <td><?= $k->email ?: '-' ?></td>
                            <td>
                                <?php if ($k->status === 'aktif'): ?>
                                    <span class="badge badge-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="<?= base_url('admin/edit_karyawan/' . $k->id) ?>" class="btn-action btn-edit" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="javascript:void(0)" class="btn-action btn-reset" title="Reset Password"
                                       onclick="showConfirm('Reset password menjadi 123456?', ()=>{window.location='<?= base_url('admin/reset_password/' . $k->id) ?>'})">
                                        <i class="fas fa-key"></i>
                                    </a>
                                    <a href="javascript:void(0)" class="btn-action btn-delete" title="Hapus"
                                       onclick="showConfirm('Yakin ingin menghapus karyawan ini?', ()=>{window.location='<?= base_url('admin/hapus_karyawan/' . $k->id) ?>'})">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="table-footer">
                <p>Total: <strong><?= count($karyawan) ?></strong> karyawan</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.getElementById('searchKaryawan').addEventListener('input', filterKaryawan);
function filterKaryawan() {
    const query = document.getElementById('searchKaryawan').value.toLowerCase();
    const clearBtn = document.getElementById('clearSearch');
    clearBtn.style.display = query ? 'block' : 'none';

    const rows = document.querySelectorAll('.table tbody tr');
    let no = 1;
    rows.forEach(function(row) {
        const nama = row.cells[2] ? row.cells[2].textContent.toLowerCase() : '';
        const user = row.cells[1] ? row.cells[1].textContent.toLowerCase() : '';
        if (nama.indexOf(query) > -1 || user.indexOf(query) > -1) {
            row.style.display = '';
            row.cells[0].textContent = no++;
        } else {
            row.style.display = 'none';
        }
    });
}
</script>
