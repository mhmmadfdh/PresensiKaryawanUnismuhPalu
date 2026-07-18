<!-- Manajemen Admin -->
<div class="karyawan-manage">
    <div class="page-toolbar">
        <a href="<?= base_url('admin/tambah_admin') ?>" class="btn btn-primary">
            <i class="fas fa-user-shield"></i> Tambah Admin Baru
        </a>
        <div class="search-box">
            <i class="fas fa-search search-icon"></i>
            <input type="text" id="searchAdmin" placeholder="Cari admin..." oninput="filterAdmin()">
        </div>
    </div>

    <div class="table-card">
        <?php if (empty($list_admin)): ?>
            <div class="empty-state">
                <i class="fas fa-user-shield"></i>
                <p>Belum ada data admin</p>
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
                            <th>Email</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($list_admin as $a): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><code><?= $a->user ?></code></td>
                            <td><strong><?= $a->nama ?></strong></td>
                            <td><?= $a->jabatan ?: '-' ?></td>
                            <td><?= $a->email ?: '-' ?></td>
                            <td>
                                <?php if ($a->status === 'aktif'): ?>
                                    <span class="badge badge-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="<?= base_url('admin/edit_admin/' . $a->id) ?>" class="btn-action btn-edit" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="javascript:void(0)" class="btn-action btn-reset" title="Reset Password"
                                       onclick="showConfirm('Reset password menjadi 123456?', ()=>{window.location='<?= base_url('admin/reset_password/' . $a->id) ?>'})">
                                        <i class="fas fa-key"></i>
                                    </a>
                                    <?php if ($a->id != $this->session->userdata('user_id')): ?>
                                    <a href="javascript:void(0)" class="btn-action btn-delete" title="Hapus"
                                       onclick="showConfirm('Yakin ingin menghapus admin ini?', ()=>{window.location='<?= base_url('admin/hapus_admin/' . $a->id) ?>'})">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="table-footer">
                <p>Total: <strong><?= count($list_admin) ?></strong> admin</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function filterAdmin() {
    const query = document.getElementById('searchAdmin').value.toLowerCase();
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
